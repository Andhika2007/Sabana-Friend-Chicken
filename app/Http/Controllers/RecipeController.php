<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\Product;
use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RecipeController extends Controller
{
    // Menampilkan daftar resep
    public function index()
    {
        $products = Product::with(['recipes.ingredient'])
            ->orderBy('product_name')
            ->get();

        return view('recipes.index', compact('products'));
    }

    // Menampilkan halaman tambah resep
    public function create()
    {
        // Hanya produk yang belum memiliki resep
        $products = Product::whereDoesntHave('recipes')
            ->orderBy('product_name')
            ->get();

        return view('recipes.create', compact('products'));
    }

    // Menyimpan pilihan produk untuk dibuatkan resep
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
        ]);

        $product = Product::findOrFail($validated['product_id']);

        // Mencegah produk memiliki resep ganda
        if ($product->recipes()->exists()) {
            return redirect()
                ->route('recipes.index')
                ->with('error', 'Produk tersebut sudah memiliki resep.');
        }

        return redirect()
            ->route('recipes.edit', $product)
            ->with('success', 'Silakan tambahkan komposisi bahan untuk produk ini.');
    }

    // Menampilkan halaman edit resep
    public function edit(Product $product)
    {
        $ingredients = Ingredient::orderBy('ingredient_name')->get();

        $product->load('recipes');

        return view('recipes.edit', compact('product', 'ingredients'));
    }

    // Memperbarui komposisi resep
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'ingredients' => ['required', 'array', 'min:1'],
            'ingredients.*.ingredient_id' => [
                'required',
                'integer',
                'distinct',
                'exists:ingredients,id'
            ],
            'ingredients.*.quantity' => [
                'required',
                'numeric',
                'gt:0',
                'decimal:0,3',
                'max:999999999.999'
            ],
        ]);

        DB::transaction(function () use ($product, $validated) {
            // Mengunci produk selama proses perubahan resep
            Product::whereKey($product->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Menghapus komposisi lama
            Recipe::where('product_id', $product->id)->delete();

            // Menyimpan komposisi baru
            foreach ($validated['ingredients'] as $row) {
                Recipe::create([
                    'product_id' => $product->id,
                    'ingredient_id' => $row['ingredient_id'],
                    'quantity' => $row['quantity'],
                ]);
            }
        });

        return redirect()
            ->route('recipes.index')
            ->with('success', 'Komposisi resep berhasil diperbarui.');
    }

    // Menghapus seluruh resep suatu produk
    public function destroy(Product $product)
    {
        DB::transaction(function () use ($product) {
            Product::whereKey($product->id)
                ->lockForUpdate()
                ->firstOrFail();

            Recipe::where('product_id', $product->id)->delete();
        });

        return redirect()
            ->route('recipes.index')
            ->with('success', 'Resep produk berhasil dihapus.');
    }
}
