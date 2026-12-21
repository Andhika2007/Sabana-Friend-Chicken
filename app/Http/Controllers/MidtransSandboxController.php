<?php

namespace App\Http\Controllers;

use App\Services\MidtransSandboxService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MidtransSandboxController extends Controller
{
    public function store(Request $request, MidtransSandboxService $service): RedirectResponse
    {
        $cart = $request->session()->get('sabana_pos_cart', []);
        if (!is_array($cart) || !$cart) {
            return redirect()->route('pos.index')->with('error', 'Keranjang kosong.');
        }
        $saleId = $service->create($cart, (int) $request->user()->id);
        $request->session()->forget('sabana_pos_cart');
        return redirect()->route('pos.midtrans.show', ['transaction' => $saleId]);
    }

    public function show(Request $request, int $transaction): View
    {
        $sale = DB::table('transactions')->where('id', $transaction)->first();
        abort_unless($sale !== null, 404);
        abort_unless((int) $sale->user_id === (int) $request->user()->id
            || $request->user()->isOwner(), 403);
        $payment = DB::table('payments')->where('transaction_id', $transaction)
            ->where('payment_method', 'midtrans')->first();
        abort_unless($payment !== null, 404);
        return view('pos.midtrans', compact('sale', 'payment'));
    }

    /** Tidak pernah mempercayai status pembayaran dari browser. */
    public function check(Request $request, int $transaction, MidtransSandboxService $service): RedirectResponse
    {
        $sale = DB::table('transactions')->where('id', $transaction)->first();
        abort_unless($sale !== null, 404);
        abort_unless((int) $sale->user_id === (int) $request->user()->id
            || $request->user()->isOwner(), 403);
        try {
            $result = $service->sync($transaction);
        } catch (\Throwable $e) {
            report($e);
            return redirect()->route('pos.midtrans.show', ['transaction' => $transaction])
                ->with('error', 'Belum dapat memperbarui status Midtrans. Periksa log jika berulang.');
        }
        if ($result === 'paid') {
            return redirect()->route('pos.receipt', ['transaction' => $transaction])
                ->with('success', 'Pembayaran Sandbox berhasil diverifikasi.');
        }
        return redirect()->route('pos.midtrans.show', ['transaction' => $transaction])
            ->with('info', $result === 'pending'
                ? 'Pembayaran masih menunggu penyelesaian.'
                : 'Status pembayaran: '.$result);
    }

    /**
     * Membatalkan transaksi yang masih pending.
     */
    public function cancel(Request $request, int $transaction): RedirectResponse
    {
        $sale = DB::table('transactions')
            ->where('id', $transaction)
            ->first();

        abort_unless($sale !== null, 404);

        // Validasi kepemilikan transaksi
        abort_unless(
            (int) $sale->user_id === (int) $request->user()->id
            || $request->user()->isOwner(),
            403
        );

        $payment = DB::table('payments')
            ->where('transaction_id', $transaction)
            ->where('payment_method', 'midtrans')
            ->first();

        abort_unless($payment !== null, 404);

        // Pastikan transaksi masih pending
        if (
            $sale->status !== 'pending'
            || $payment->payment_status !== 'pending'
        ) {
            return redirect()
                ->route('pos.midtrans.show', ['transaction' => $transaction])
                ->with('error', 'Transaksi tidak dapat dibatalkan karena statusnya sudah berubah.');
        }

        DB::transaction(function () use ($transaction) {
            DB::table('transactions')
                ->where('id', $transaction)
                ->where('status', 'pending')
                ->update([
                    'status' => 'cancelled',
                    'updated_at' => now(),
                ]);

            DB::table('payments')
                ->where('transaction_id', $transaction)
                ->where('payment_method', 'midtrans')
                ->where('payment_status', 'pending')
                ->update([
                    'payment_status' => 'cancelled',
                    'updated_at' => now(),
                ]);
        });

        return redirect()
            ->route('pos.midtrans.show', ['transaction' => $transaction])
            ->with('info', 'Transaksi berhasil dibatalkan.');
    }

    /** Endpoint publik; keamanan dari signature Midtrans, bukan sesi login. */
    public function notification(Request $request, MidtransSandboxService $service): JsonResponse
    {
        try {
            $result = $service->handleNotification($request->all());
            return response()->json(['status' => 'ok', 'result' => $result]);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['error' => 'Notifikasi tidak valid'], 400);
        } catch (\Throwable $e) {
            report($e);
            // Retrying is safer than acknowledging a successful external payment
            // which cannot be fulfilled yet (e.g. concurrent stock shortage).
            return response()->json(['error' => 'Gagal memproses notifikasi'], 503);
        }
    }
}
