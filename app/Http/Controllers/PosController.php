<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductStock;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PosController extends Controller
{
    private const SESSION_CART = 'sabana_pos_cart';

    /**
     * POS tahap 1: keranjang disimpan dalam session, bukan transaksi database.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $products = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('product_name', 'like', '%' . $search . '%')
                        ->orWhereHas('category', fn ($c) => $c->where('category_name', 'like', '%' . $search . '%'));
                });
            })
            ->orderBy('product_name')
            ->paginate(12)
            ->withQueryString();

        $cart = $this->getCart($request);
        $cartProducts = Product::query()
            ->with('category')
            ->whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        // Remove references to deleted products or invalid cart values.
        $cart = array_filter($cart, fn (int $qty, int $id) => $qty > 0 && $cartProducts->has($id), ARRAY_FILTER_USE_BOTH);
        $request->session()->put(self::SESSION_CART, $cart);

        $allIds = $products->pluck('id')->merge($cartProducts->keys())->unique()->values();
        $stockByProduct = ProductStock::query()
            ->whereIn('product_id', $allIds)
            ->pluck('quantity', 'product_id');

        $cartItems = collect($cart)->map(function ($quantity, $id) use ($cartProducts, $stockByProduct) {
            $product = $cartProducts->get($id);
            $price = (int) round((float) $product->price);
            $available = max(0, (int) ($stockByProduct->get($id) ?? 0));

            return [
                'id' => (int) $id,
                'product' => $product,
                'quantity' => $quantity,
                'price' => $price,
                'subtotal' => $price * $quantity,
                'available' => $available,
                'is_available' => (bool) $product->is_active && $available >= $quantity,
            ];
        })->values();

        return view('pos.index', [
            'products' => $products,
            'stockByProduct' => $stockByProduct,
            'cartItems' => $cartItems,
            'cartCount' => $cartItems->sum('quantity'),
            'cartTotal' => $cartItems->sum('subtotal'),
            'cartIsReady' => $cartItems->isNotEmpty() && $cartItems->every(fn ($item) => $item['is_available']),
            'search' => $search,
        ]);
    }

    public function add(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
        ]);

        $product = Product::query()->findOrFail($data['product_id']);
        if (!$product->is_active) {
            return back()->with('error', 'Produk tidak aktif dan tidak dapat dijual.');
        }

        $available = $this->availableStock($product->id);
        $cart = $this->getCart($request);
        $current = $cart[$product->id] ?? 0;

        if ($available < $current + 1) {
            return back()->with('error', "Stok {$product->product_name} tidak mencukupi. Tersedia {$available} pcs.");
        }

        $cart[$product->id] = $current + 1;
        $request->session()->put(self::SESSION_CART, $cart);

        return back()->with('success', "{$product->product_name} ditambahkan ke keranjang.");
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:10000'],
        ]);

        $cart = $this->getCart($request);
        if (!isset($cart[$product->id])) {
            return redirect()->route('pos.index')->with('error', 'Produk tidak ditemukan di keranjang.');
        }

        if (!$product->is_active) {
            return back()->with('error', 'Produk ini sudah tidak aktif. Hapus dari keranjang.');
        }

        $available = $this->availableStock($product->id);
        if ($data['quantity'] > $available) {
            return back()->with('error', "Stok {$product->product_name} hanya {$available} pcs.");
        }

        $cart[$product->id] = (int) $data['quantity'];
        $request->session()->put(self::SESSION_CART, $cart);

        return back()->with('success', 'Jumlah produk diperbarui.');
    }

    public function remove(Request $request, Product $product): RedirectResponse
    {
        $cart = $this->getCart($request);
        unset($cart[$product->id]);
        $request->session()->put(self::SESSION_CART, $cart);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    public function clear(Request $request): RedirectResponse
    {
        $request->session()->forget(self::SESSION_CART);
        return redirect()->route('pos.index')->with('success', 'Keranjang dikosongkan.');
    }

    private function availableStock(int $productId): int
    {
        return max(0, (int) (ProductStock::query()
            ->where('product_id', $productId)
            ->value('quantity') ?? 0));
    }

    /** @return array<int, int> */
    private function getCart(Request $request): array
    {
        $raw = $request->session()->get(self::SESSION_CART, []);
        if (!is_array($raw)) {
            return [];
        }

        $cart = [];
        foreach ($raw as $id => $qty) {
            if (!ctype_digit((string) $id) || (int) $id < 1 || !is_numeric($qty)) {
                continue;
            }
            $quantity = (int) $qty;
            if ($quantity >= 1 && $quantity <= 10000) {
                $cart[(int) $id] = $quantity;
            }
        }
        return $cart;
    }
}
