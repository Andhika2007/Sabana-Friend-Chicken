<?php

namespace App\Http\Controllers;

use App\Services\CashCheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CashCheckoutController extends Controller
{
    public function store(Request $request, CashCheckoutService $service): RedirectResponse
    {
        $data = $request->validate([
            'amount_paid' => ['required', 'integer', 'min:0', 'max:999999999'],
        ]);

        $cart = $request->session()->get('sabana_pos_cart', []);
        if (!is_array($cart) || count($cart) === 0) {
            return redirect()->route('pos.index')->with('error', 'Keranjang kosong.');
        }

        // Service menghitung ulang harga dan stok dari database, bukan dari input browser.
        $transactionId = $service->checkout($cart, (int) $data['amount_paid'], (int) $request->user()->id);

        $request->session()->forget('sabana_pos_cart');

        return redirect()->route('pos.receipt', ['transaction' => $transactionId])
            ->with('success', 'Pembayaran tunai berhasil dicatat.');
    }

    public function receipt(int $transaction): View
    {
        $sale = DB::table('transactions')->where('id', $transaction)->first();
        abort_unless($sale, 404);

        $items = DB::table('transaction_details as d')
            ->leftJoin('products as p', 'p.id', '=', 'd.product_id')
            ->where('d.transaction_id', $transaction)
            ->orderBy('d.id')
            ->select('d.*', 'p.product_name as current_product_name')
            ->get();

        $payment = DB::table('payments')->where('transaction_id', $transaction)->first();
        $cashier = DB::table('users')->where('id', $sale->user_id)->value('name');

        return view('pos.receipt', compact('sale', 'items', 'payment', 'cashier'));
    }
}
