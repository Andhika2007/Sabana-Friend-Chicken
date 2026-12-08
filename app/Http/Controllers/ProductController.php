<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $products = Product::query()
            ->with('category')
            ->when($search !== '', fn ($q) => $q->where(function ($query) use ($search) {
                $query->where('product_name', 'like', '%' . $search . '%')
                    ->orWhereHas('category', fn ($cat) => $cat->where('category_name', 'like', '%' . $search . '%'));
            }))
            ->orderBy('product_name')
            ->paginate(12)
            ->withQueryString();

        return view('products.index', compact('products', 'search'));
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('category_name')->get();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_active'] = $request->boolean('is_active');
        unset($data['image'], $data['remove_image']);

        $path = null;
        try {
            if ($request->hasFile('image')) {
                $path = $request->file('image')->store('products', 'public');
                $data['image'] = $path;
            }
            Product::create($data);
        } catch (\Throwable $e) {
            if ($path) Storage::disk('public')->delete($path);
            throw $e;
        }

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        $categories = Category::query()->orderBy('category_name')->get();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_active'] = $request->boolean('is_active');
        unset($data['image'], $data['remove_image']);
        $oldImage = $product->image;
        $newImage = null;
        try {
            if ($request->hasFile('image')) {
                $newImage = $request->file('image')->store('products', 'public');
                $data['image'] = $newImage;
            } elseif ($request->boolean('remove_image')) {
                $data['image'] = null;
            }
            $product->update($data);
        } catch (\Throwable $e) {
            if ($newImage) Storage::disk('public')->delete($newImage);
            throw $e;
        }
        if (($newImage || $request->boolean('remove_image')) && $oldImage && $oldImage !== ($data['image'] ?? null)) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        // Produk yang memiliki riwayat atau resep tetap dipertahankan agar integritas data terjaga.
        $references = [
            'recipes', 'production_batches', 'transaction_details',
            'product_stocks', 'product_stock_movements',
        ];
        foreach ($references as $table) {
            if (DB::table($table)->where('product_id', $product->id)->exists()) {
                return back()->with('error', 'Produk sudah memiliki resep, stok, produksi, atau riwayat transaksi. Nonaktifkan produk daripada menghapusnya.');
            }
        }

        try {
            $product->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', 'Produk tidak dapat dihapus karena masih digunakan oleh data lain. Nonaktifkan produk saja.');
        }
        if ($product->image) Storage::disk('public')->delete($product->image);
        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
            'product_name' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0', 'max:999999999.99', 'decimal:0,2'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['sometimes', 'boolean'],
            'remove_image' => ['sometimes', 'boolean'],
        ]);
    }
}
