<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class CashCheckoutService
{
    /**
     * Simpan transaksi Cash dan kurangi stok produk jadi secara atomik.
     * @param array<int|string, int|string> $rawCart
     */
    public function checkout(array $rawCart, int $amountPaid, int $userId): int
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
            throw ValidationException::withMessages(['cart' => 'Keranjang kosong.']);
        }
        ksort($cart, SORT_NUMERIC);

        return DB::transaction(function () use ($cart, $amountPaid, $userId) {
            $ids = array_keys($cart);
            // Lock produk dan stok dengan urutan yang stabil untuk mengurangi risiko deadlock.
            $products = DB::table('products')
                ->whereIn('id', $ids)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $stocks = DB::table('product_stocks')
                ->whereIn('product_id', $ids)->orderBy('product_id')->lockForUpdate()
                ->get()->keyBy('product_id');

            $lines = [];
            $total = 0;
            foreach ($cart as $id => $qty) {
                $product = $products->get($id);
                if (!$product || !(bool) $product->is_active) {
                    throw ValidationException::withMessages(['cart' => "Produk #{$id} tidak tersedia."]);
                }
                $stock = $stocks->get($id);
                $available = $stock ? (int) $stock->quantity : 0;
                if ($available < $qty) {
                    throw ValidationException::withMessages([
                        'cart' => "Stok {$product->product_name} tidak cukup. Tersedia {$available}.",
                    ]);
                }
                $priceValue = (string) $product->price;
                if (!preg_match('/^\d+(?:\.0+)?$/', $priceValue)) {
                    throw ValidationException::withMessages([
                        'cart' => "Harga {$product->product_name} bukan rupiah bulat.",
                    ]);
                }
                $price = (int) $priceValue;
                if ($price < 0 || $price > 100000000 || $qty * $price > 999999999) {
                    throw ValidationException::withMessages(['cart' => 'Nilai transaksi melewati batas.']);
                }
                $subtotal = $price * $qty;
                $total += $subtotal;
                if ($total > 999999999) {
                    throw ValidationException::withMessages(['cart' => 'Total transaksi terlalu besar.']);
                }
                $lines[] = compact('id', 'qty', 'price', 'subtotal', 'available', 'product', 'stock');
            }
            if ($total <= 0) {
                throw ValidationException::withMessages(['cart' => 'Total transaksi harus lebih dari nol.']);
            }
            if ($amountPaid < $total) {
                throw ValidationException::withMessages([
                    'amount_paid' => 'Uang diterima kurang dari total Rp '.number_format($total, 0, ',', '.').'.',
                ]);
            }

            $now = now();
            $saleId = DB::table('transactions')->insertGetId([
                'user_id' => $userId,
                'transaction_code' => 'TMP-'.bin2hex(random_bytes(10)),
                'transaction_date' => $now,
                'total_price' => $total,
                'status' => 'completed',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            DB::table('transactions')->where('id', $saleId)->update([
                'transaction_code' => 'SBN-'.$now->format('Ymd').'-'.str_pad((string) $saleId, 6, '0', STR_PAD_LEFT),
            ]);

            $detailHasName = Schema::hasColumn('transaction_details', 'product_name');
            foreach ($lines as $line) {
                $detail = [
                    'transaction_id' => $saleId,
                    'product_id' => $line['id'],
                    'quantity' => $line['qty'],
                    'price' => $line['price'],
                    'subtotal' => $line['subtotal'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
                if ($detailHasName) {
                    $detail['product_name'] = $line['product']->product_name;
                }
                DB::table('transaction_details')->insert($detail);

                $before = $line['available'];
                $after = $before - $line['qty'];
                DB::table('product_stocks')->where('id', $line['stock']->id)->update([
                    'quantity' => $after,
                    'updated_at' => $now,
                ]);
                DB::table('product_stock_movements')->insert([
                    'product_id' => $line['id'],
                    'user_id' => $userId,
                    'transaction_id' => $saleId,
                    'production_batch_id' => null,
                    'movement_type' => 'out',
                    'quantity' => $line['qty'],
                    'stock_before' => $before,
                    'stock_after' => $after,
                    'description' => 'Penjualan Cash #'.$saleId,
                    'created_at' => $now,
                ]);
            }
            $payment = [
                'transaction_id' => $saleId,
                'payment_method' => 'cash',
                'amount_paid' => $amountPaid,
                'change_amount' => $amountPaid - $total,
                'payment_date' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ];
            if (Schema::hasColumn('payments', 'payment_status')) {
                $payment['payment_status'] = 'paid';
            }
            DB::table('payments')->insert($payment);
            return $saleId;
        }, 3);
    }
}
