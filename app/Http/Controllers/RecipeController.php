<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\Product;
use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RecipeController extends Controller
{
    public function index()
    {
        $products = Product::with(['recipes.ingredient'])->orderBy('product_name')->get();
        return view('recipes.index', compact('products'));
    }

    public function edit(Product $product)
    {
        $ingredients = Ingredient::orderBy('ingredient_name')->get();
        $product->load('recipes');
        return view('recipes.edit', compact('product', 'ingredients'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'ingredients' => ['required', 'array', 'min:1'],
            'ingredients.*.ingredient_id' => ['required', 'integer', 'distinct', 'exists:ingredients,id'],
            'ingredients.*.quantity' => ['required', 'numeric', 'gt:0', 'decimal:0,3', 'max:999999999.999'],
        ]);

        DB::transaction(function () use ($product, $validated) {
            // Prevent changing the recipe while a production transaction uses it.
            Product::whereKey($product->id)->lockForUpdate()->firstOrFail();
            Recipe::where('product_id', $product->id)->delete();
            foreach ($validated['ingredients'] as $row) {
                Recipe::create([
                    'product_id' => $product->id,
                    'ingredient_id' => $row['ingredient_id'],
                    'quantity' => $row['quantity'],
                ]);
            }
        });

        return redirect()->route('recipes.index')->with('success', 'Komposisi resep berhasil diperbarui.');
    }
}
