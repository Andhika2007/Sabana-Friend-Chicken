<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use RuntimeException;

/** Midtrans Snap SANDBOX ONLY. Keputusan pembayaran selalu di server. */
class MidtransSandboxService
{
    private function serverKey(): string
    {
        $key = (string) config('midtrans.server_key');
        if ($key === '') {
            throw new RuntimeException('MIDTRANS_SERVER_KEY Sandbox belum diatur dalam .env.');
        }
        return $key;
    }

    /**
     * @param array<int|string, int|string> $rawCart
     * @return int ID transaksi aplikasi
     */
    public function create(array $rawCart, int $userId): int
    {
        $this->serverKey();
        $cart = [];
        foreach ($rawCart as $id => $qty) {
            if (!ctype_digit((string) $id) || !ctype_digit((string) $qty)) {
                throw ValidationException::withMessages(['cart' => 'Data keranjang tidak valid.']);
            }
            $id = (int) $id;
            $qty = (int) $qty;
            if ($id < 1 || $qty < 1 || $qty > 10000 || count($cart) >= 100) {
                throw ValidationException::withMessages(['cart' => 'Jumlah produk tidak valid.']);
            }
            $cart[$id] = $qty;
        }
        if (!$cart) {
            throw ValidationException::withMessages(['cart' => 'Keranjang masih kosong.']);
        }
        ksort($cart, SORT_NUMERIC);

        // Langkah 1: simpan order pending dengan harga dan stok dari DB.
        // Stok belum dipotong; stok diperiksa ulang saat pembayaran dinyatakan berhasil.
        $created = DB::transaction(function () use ($cart, $userId) {
            $ids = array_keys($cart);
            $products = DB::table('products')->whereIn('id', $ids)
                ->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $stocks = DB::table('product_stocks')->whereIn('product_id', $ids)
                ->orderBy('product_id')->lockForUpdate()->get()->keyBy('product_id');
            $lines = [];
            $total = 0;
            foreach ($cart as $id => $qty) {
                $product = $products->get($id);
                if (!$product || !(bool) $product->is_active) {
                    throw ValidationException::withMessages(['cart' => "Produk #{$id} tidak aktif atau tidak tersedia."]);
                }
                if ((int) ($stocks->get($id)->quantity ?? 0) < $qty) {
                    throw ValidationException::withMessages(['cart' => "Stok {$product->product_name} tidak mencukupi."]);
                }
                $raw = (string) $product->price;
                if (!preg_match('/^\d+(?:\.0+)?$/', $raw)) {
                    throw ValidationException::withMessages(['cart' => 'Harga produk harus rupiah bulat.']);
                }
                $price = (int) $raw;
                if ($price < 0 || $price > 100000000 || $price * $qty > 999999999) {
                    throw ValidationException::withMessages(['cart' => 'Nilai transaksi terlalu besar.']);
                }
                $subtotal = $price * $qty;
                $total += $subtotal;
                if ($total > 999999999) {
                    throw ValidationException::withMessages(['cart' => 'Total transaksi terlalu besar.']);
                }
                $lines[] = ['id' => $id, 'name' => $product->product_name,
                    'qty' => $qty, 'price' => $price, 'subtotal' => $subtotal];
            }
            if ($total < 1) {
                throw ValidationException::withMessages(['cart' => 'Total pembayaran harus lebih dari nol.']);
            }
            $now = now();
            $saleId = DB::table('transactions')->insertGetId([
                'user_id' => $userId,
                'transaction_code' => 'TMP-'.bin2hex(random_bytes(10)),
                'transaction_date' => $now,
                'total_price' => $total,
                'status' => 'pending',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $orderId = 'SBN-'.$now->format('Ymd').'-'.str_pad((string) $saleId, 6, '0', STR_PAD_LEFT);
            DB::table('transactions')->where('id', $saleId)->update(['transaction_code' => $orderId]);
            $hasName = Schema::hasColumn('transaction_details', 'product_name');
            foreach ($lines as $line) {
                $detail = [
                    'transaction_id' => $saleId, 'product_id' => $line['id'],
                    'quantity' => $line['qty'], 'price' => $line['price'],
                    'subtotal' => $line['subtotal'], 'created_at' => $now, 'updated_at' => $now,
                ];
                if ($hasName) $detail['product_name'] = $line['name'];
                DB::table('transaction_details')->insert($detail);
            }
            DB::table('payments')->insert([
                'transaction_id' => $saleId,
                'payment_method' => 'midtrans',
                'payment_status' => 'pending',
                'midtrans_order_id' => $orderId,
                'amount_paid' => 0,
                'change_amount' => 0,
                'payment_date' => $now, // Kompatibel dengan kolom non-nullable lama.
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            return ['id' => $saleId, 'order_id' => $orderId, 'total' => $total, 'lines' => $lines];
        }, 3);

        // Langkah 2: meminta token Snap di LUAR transaksi DB (tidak menahan lock saat HTTP).
        try {
            $response = Http::withBasicAuth($this->serverKey(), '')
                ->acceptJson()->timeout(20)->post(config('midtrans.snap_url'), [
                    'transaction_details' => [
                        'order_id' => $created['order_id'],
                        'gross_amount' => $created['total'],
                    ],
                    'item_details' => array_map(static fn ($row) => [
                        'id' => (string) $row['id'],
                        'price' => $row['price'],
                        'quantity' => $row['qty'],
                        'name' => mb_substr($row['name'], 0, 50),
                    ], $created['lines']),
                ]);
                if (!$response->successful() || !is_string($response->json('token'))
                    || $response->json('token') === '') {

                    report(new RuntimeException(
                        'Midtrans HTTP '.$response->status().
                        ' - '.$response->body()
                    ));

                    throw new RuntimeException(
                        'Midtrans gagal membuat Snap token (HTTP '.$response->status().').'
                    );
                }
            DB::table('payments')->where('transaction_id', $created['id'])->update([
                'midtrans_snap_token' => $response->json('token'),
                'midtrans_redirect_url' => $response->json('redirect_url'),
                'updated_at' => now(),
            ]);
        } catch (\Throwable $e) {
            // Jangan mengosongkan cart jika token gagal. Catatan pending dibatalkan.
            DB::transaction(function () use ($created) {
                $payment = DB::table('payments')->where('transaction_id', $created['id'])
                    ->lockForUpdate()->first();
                if ($payment && $payment->payment_status === 'pending') {
                    DB::table('payments')->where('id', $payment->id)->update([
                        'payment_status' => 'expired', 'updated_at' => now(),
                    ]);
                    DB::table('transactions')->where('id', $created['id'])->where('status', 'pending')
                        ->update(['status' => 'cancelled', 'updated_at' => now()]);
                }
            });
            report($e);
            throw ValidationException::withMessages([
                'midtrans' => 'Gagal menghubungi Midtrans Sandbox. Periksa Server Key, koneksi internet, dan log Laravel.',
            ]);
        }
        return $created['id'];
    }

    /** Periksa status dari API Midtrans menggunakan Server Key (cocok untuk localhost). */
    public function sync(int $saleId): string
    {
        $payment = DB::table('payments')->where('transaction_id', $saleId)
            ->where('payment_method', 'midtrans')->first();
        if (!$payment || !$payment->midtrans_order_id) {
            throw ValidationException::withMessages(['midtrans' => 'Transaksi Midtrans tidak ditemukan.']);
        }
        $response = Http::withBasicAuth($this->serverKey(), '')->acceptJson()
            ->timeout(20)->get(config('midtrans.status_url').'/'.rawurlencode($payment->midtrans_order_id).'/status');
        if (!$response->successful() || !is_array($response->json())) {
            throw ValidationException::withMessages([
                'midtrans' => 'Status pembayaran belum tersedia di Midtrans. Silakan periksa lagi.',
            ]);
        }
        return $this->applyStatus($response->json(), false);
    }

    /** Validasi signature webhook sebelum satu pun data berubah. */
    public function handleNotification(array $body): string
    {
        foreach (['order_id', 'status_code', 'gross_amount', 'signature_key', 'transaction_status'] as $key) {
            if (!isset($body[$key]) || !is_string($body[$key])) {
                throw new \InvalidArgumentException('Notifikasi Midtrans tidak lengkap.');
            }
        }
        $signature = hash('sha512', $body['order_id'].$body['status_code']
            .$body['gross_amount'].$this->serverKey());
        if (!hash_equals($signature, $body['signature_key'])) {
            throw new \InvalidArgumentException('Signature Midtrans tidak valid.');
        }
        return $this->applyStatus($body, true);
    }

    /**
     * @param array<string,mixed> $body respons terverifikasi dari Midtrans
     */
    private function applyStatus(array $body, bool $fromWebhook): string
    {
        $orderId = (string) ($body['order_id'] ?? '');
        $status = (string) ($body['transaction_status'] ?? '');
        $fraud = (string) ($body['fraud_status'] ?? 'accept');
        $gross = (string) ($body['gross_amount'] ?? '');
        if ($orderId === '' || !preg_match('/^\d+(?:\.\d{1,2})?$/', $gross)) {
            throw new \InvalidArgumentException('Data Midtrans tidak sesuai.');
        }
        [$whole, $cents] = array_pad(explode('.', $gross, 2), 2, '');
        $amountCents = ((int) $whole * 100) + (int) str_pad($cents, 2, '0');

        return DB::transaction(function () use ($orderId, $status, $fraud, $amountCents, $body) {
            $payment = DB::table('payments')->where('midtrans_order_id', $orderId)
                ->where('payment_method', 'midtrans')->lockForUpdate()->first();
            if (!$payment) throw new \InvalidArgumentException('Order Midtrans tidak dikenal.');
            $sale = DB::table('transactions')->where('id', $payment->transaction_id)
                ->lockForUpdate()->first();
            if (!$sale || $sale->transaction_code !== $orderId
                || $amountCents !== (int) $sale->total_price * 100) {
                throw new \InvalidArgumentException('Nomor order atau jumlah pembayaran tidak cocok.');
            }
            if ($payment->payment_status === 'paid' && $sale->status === 'completed') {
                return 'paid'; // Idempotent: tidak mengurangi stok lagi.
            }
            if ($payment->payment_status !== 'pending' || $sale->status !== 'pending') {
                return 'ignored'; // Jangan mengaktifkan ulang transaksi yang ditutup.
            }
            $success = $status === 'settlement'
                || ($status === 'capture' && $fraud === 'accept');
            if ($success) {
                $items = DB::table('transaction_details')->where('transaction_id', $sale->id)
                    ->orderBy('product_id')->get();
                if ($items->isEmpty()) throw new RuntimeException('Detail transaksi tidak ditemukan.');
                $stocks = DB::table('product_stocks')->whereIn('product_id', $items->pluck('product_id'))
                    ->orderBy('product_id')->lockForUpdate()->get()->keyBy('product_id');
                foreach ($items as $item) {
                    $stock = $stocks->get($item->product_id);
                    if (!$stock || (int) $stock->quantity < (int) $item->quantity) {
                        // Dana Sandbox bisa sudah berhasil tetapi stok habis. Harus diselesaikan manual.
                        // Jangan ubah order menjadi 'completed' bila stok tidak dapat dipotong.
                        throw new RuntimeException('REKONSILIASI DIPERLUKAN: Pembayaran Midtrans berhasil, tetapi stok produk #'.$item->product_id.' tidak cukup untuk order '.$orderId);
                    }
                }
                $now = now();
                foreach ($items as $item) {
                    $stock = $stocks->get($item->product_id);
                    $before = (int) $stock->quantity;
                    $after = $before - (int) $item->quantity;
                    DB::table('product_stocks')->where('id', $stock->id)->update([
                        'quantity' => $after, 'updated_at' => $now,
                    ]);
                    DB::table('product_stock_movements')->insert([
                        'product_id' => $item->product_id,
                        'user_id' => $sale->user_id,
                        'transaction_id' => $sale->id,
                        'production_batch_id' => null,
                        'movement_type' => 'out',
                        'quantity' => (int) $item->quantity,
                        'stock_before' => $before,
                        'stock_after' => $after,
                        'description' => 'Penjualan Midtrans Sandbox #'.$sale->id,
                        'created_at' => $now,
                    ]);
                }
                DB::table('payments')->where('id', $payment->id)->update([
                    'payment_status' => 'paid',
                    'amount_paid' => (int) $sale->total_price,
                    'change_amount' => 0,
                    'payment_date' => $now,
                    'midtrans_transaction_id' => $body['transaction_id'] ?? null,
                    'updated_at' => $now,
                ]);
                DB::table('transactions')->where('id', $sale->id)->update([
                    'status' => 'completed', 'updated_at' => $now,
                ]);
                return 'paid';
            }
            if (in_array($status, ['cancel', 'deny', 'expire', 'failure'], true)) {
                DB::table('payments')->where('id', $payment->id)->update([
                    'payment_status' => 'expired', 'updated_at' => now(),
                ]);
                DB::table('transactions')->where('id', $sale->id)->update([
                    'status' => 'cancelled', 'updated_at' => now(),
                ]);
                return 'cancelled';
            }
            return 'pending';
        }, 3);
    }
}
