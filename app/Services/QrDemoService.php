<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class QrDemoService
{
    /** Buat transaksi pending. Belum mengurangi stok. */
    public function create(array $rawCart, int $userId): array
    {
        $cart = [];
        foreach ($rawCart as $id => $qty) {
            if (!ctype_digit((string) $id) || !ctype_digit((string) $qty)) {
                throw ValidationException::withMessages(['cart' => 'Keranjang tidak valid.']);
            }
            $id = (int) $id;
            $qty = (int) $qty;
            if ($id < 1 || $qty < 1 || $qty > 10000 || count($cart) >= 100) {
                throw ValidationException::withMessages(['cart' => 'Isi keranjang tidak valid.']);
            }
            $cart[$id] = $qty;
        }
        if (!$cart) {
            throw ValidationException::withMessages(['cart' => 'Keranjang masih kosong.']);
        }
        ksort($cart, SORT_NUMERIC);

        return DB::transaction(function () use ($cart, $userId) {
            $products = DB::table('products')->whereIn('id', array_keys($cart))
                ->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $stocks = DB::table('product_stocks')->whereIn('product_id', array_keys($cart))
                ->orderBy('product_id')->lockForUpdate()->get()->keyBy('product_id');
            $lines = [];
            $total = 0;
            foreach ($cart as $id => $qty) {
                $p = $products->get($id);
                if (!$p || !(bool) $p->is_active) {
                    throw ValidationException::withMessages(['cart' => "Produk #{$id} tidak tersedia."]);
                }
                $available = (int) ($stocks->get($id)->quantity ?? 0);
                if ($available < $qty) {
                    throw ValidationException::withMessages(['cart' => "Stok {$p->product_name} tidak cukup ({$available})."]);
                }
                $rawPrice = (string) $p->price;
                if (!preg_match('/^\d+(?:\.0+)?$/', $rawPrice)) {
                    throw ValidationException::withMessages(['cart' => 'Harga produk harus rupiah bulat.']);
                }
                $price = (int) $rawPrice;
                if ($price < 0 || $price > 100000000 || $price * $qty > 999999999) {
                    throw ValidationException::withMessages(['cart' => 'Nilai transaksi terlalu besar.']);
                }
                $subtotal = $price * $qty;
                $total += $subtotal;
                if ($total > 999999999) {
                    throw ValidationException::withMessages(['cart' => 'Total transaksi terlalu besar.']);
                }
                $lines[] = ['product' => $p, 'qty' => $qty, 'price' => $price, 'subtotal' => $subtotal];
            }
            if ($total <= 0) {
                throw ValidationException::withMessages(['cart' => 'Total transaksi harus lebih dari nol.']);
            }
            $now = now();
            $token = bin2hex(random_bytes(32));
            $expiresAt = $now->copy()->addMinutes(10);
            $transactionId = DB::table('transactions')->insertGetId([
                'user_id' => $userId,
                'transaction_code' => 'TMP-'.bin2hex(random_bytes(10)),
                'transaction_date' => $now,
                'total_price' => $total,
                'status' => 'pending',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            DB::table('transactions')->where('id', $transactionId)->update([
                'transaction_code' => 'SBN-'.$now->format('Ymd').'-'.str_pad((string) $transactionId, 6, '0', STR_PAD_LEFT),
            ]);
            $hasProductName = Schema::hasColumn('transaction_details', 'product_name');
            foreach ($lines as $line) {
                $detail = [
                    'transaction_id' => $transactionId,
                    'product_id' => $line['product']->id,
                    'quantity' => $line['qty'],
                    'price' => $line['price'],
                    'subtotal' => $line['subtotal'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
                if ($hasProductName) $detail['product_name'] = $line['product']->product_name;
                DB::table('transaction_details')->insert($detail);
            }
            DB::table('payments')->insert([
                'transaction_id' => $transactionId,
                'payment_method' => 'qr_demo',
                'payment_status' => 'pending',
                'qr_token' => $token,
                'qr_expires_at' => $expiresAt,
                'amount_paid' => 0,
                'change_amount' => 0,
                // Menjaga kompatibilitas jika payment_date tidak nullable.
                'payment_date' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            return ['transaction_id' => $transactionId, 'token' => $token];
        }, 3);
    }

    /** Hanya dipanggil oleh POST konfirmasi demo. Idempotent untuk token yang sama. */
    public function confirm(string $token): string
    {
        return DB::transaction(function () use ($token) {
            $payment = DB::table('payments')->where('qr_token', $token)
                ->lockForUpdate()->first();
            if (!$payment || $payment->payment_method !== 'qr_demo') return 'invalid';
            $sale = DB::table('transactions')->where('id', $payment->transaction_id)
                ->lockForUpdate()->first();
            if (!$sale) return 'invalid';
            if ($payment->payment_status === 'paid' && $sale->status === 'completed') return 'paid';
            if ($payment->payment_status !== 'pending' || $sale->status !== 'pending') return 'invalid';
            $now = now();
            if (!$payment->qr_expires_at || $now->greaterThan($payment->qr_expires_at)) {
                DB::table('payments')->where('id', $payment->id)->update([
                    'payment_status' => 'expired', 'updated_at' => $now,
                ]);
                DB::table('transactions')->where('id', $sale->id)->update([
                    'status' => 'cancelled', 'updated_at' => $now,
                ]);
                return 'expired';
            }
            $items = DB::table('transaction_details')->where('transaction_id', $sale->id)
                ->orderBy('product_id')->get();
            if ($items->isEmpty()) return 'invalid';
            $productIds = $items->pluck('product_id')->all();
            $stocks = DB::table('product_stocks')->whereIn('product_id', $productIds)
                ->orderBy('product_id')->lockForUpdate()->get()->keyBy('product_id');
            // Validasi semua stok sebelum satu pun dikurangi.
            foreach ($items as $item) {
                $stock = $stocks->get($item->product_id);
                if (!$stock || (int) $stock->quantity < (int) $item->quantity) {
                    return 'out_of_stock';
                }
            }
            foreach ($items as $item) {
                $stock = $stocks->get($item->product_id);
                $before = (int) $stock->quantity;
                $qty = (int) $item->quantity;
                $after = $before - $qty;
                DB::table('product_stocks')->where('id', $stock->id)->update([
                    'quantity' => $after, 'updated_at' => $now,
                ]);
                DB::table('product_stock_movements')->insert([
                    'product_id' => $item->product_id,
                    'user_id' => $sale->user_id,
                    'transaction_id' => $sale->id,
                    'production_batch_id' => null,
                    'movement_type' => 'out',
                    'quantity' => $qty,
                    'stock_before' => $before,
                    'stock_after' => $after,
                    'description' => 'Penjualan QR Demo #'.$sale->id,
                    'created_at' => $now,
                ]);
            }
            DB::table('payments')->where('id', $payment->id)->update([
                'payment_status' => 'paid',
                'amount_paid' => (int) $sale->total_price,
                'change_amount' => 0,
                'payment_date' => $now,
                'updated_at' => $now,
            ]);
            DB::table('transactions')->where('id', $sale->id)->update([
                'status' => 'completed', 'updated_at' => $now,
            ]);
            return 'paid';
        }, 3);
    }
}
