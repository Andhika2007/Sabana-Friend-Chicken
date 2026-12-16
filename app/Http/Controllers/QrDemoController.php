<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\QrDemoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QrDemoController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | MEMBUAT TRANSAKSI QR DEMO
    |--------------------------------------------------------------------------
    */
    public function store(
        Request $request,
        QrDemoService $service
    ): RedirectResponse {

        $cart = $request->session()
            ->get('sabana_pos_cart', []);

        if (!is_array($cart) || empty($cart)) {
            return redirect()
                ->route('pos.index')
                ->with('error', 'Keranjang kosong.');
        }

        $user = $request->user();

        abort_unless($user instanceof User, 401);

        $result = $service->create(
            $cart,
            (int) $user->id
        );

        $request->session()
            ->forget('sabana_pos_cart');

        return redirect()->route(
            'pos.qr.pending',
            ['transaction' => $result['transaction_id']]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN QR PENDING
    |--------------------------------------------------------------------------
    */
    public function pending(int $transaction): View
    {
        $sale = DB::table('transactions')
            ->where('id', $transaction)
            ->first();

        abort_unless($sale !== null, 404);

        $payment = DB::table('payments')
            ->where('transaction_id', $transaction)
            ->where('payment_method', 'qr_demo')
            ->first();

        abort_unless($payment !== null, 404);

        /** @var User|null $user */
        $user = Auth::user();

        abort_unless(
            $user !== null &&
            (
                (int) $sale->user_id === (int) $user->id
                || $user->isOwner()
            ),
            403
        );

        return view(
            'pos.qr-pending',
            compact('sale', 'payment')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN SCAN QR
    |--------------------------------------------------------------------------
    | Dapat dibuka tanpa login menggunakan token.
    */
    public function scan(string $token): View
    {
        $payment = DB::table('payments')
            ->where('qr_token', $token)
            ->where('payment_method', 'qr_demo')
            ->first();

        abort_unless($payment !== null, 404);

        $sale = DB::table('transactions')
            ->where('id', $payment->transaction_id)
            ->first();

        abort_unless($sale !== null, 404);

        return view(
            'pos.qr-scan',
            compact('sale', 'payment', 'token')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | KONFIRMASI PEMBAYARAN QR DEMO
    |--------------------------------------------------------------------------
    */
    public function confirm(
        string $token,
        QrDemoService $service
    ): RedirectResponse {

        $result = $service->confirm($token);

        return redirect()
            ->route('pos.qr.scan', [
                'token' => $token
            ])
            ->with('qr_result', $result);
    }
}
