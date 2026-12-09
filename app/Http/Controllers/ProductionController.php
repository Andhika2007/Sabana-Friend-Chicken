<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductStock;
use App\Models\ProductionBatch;
use App\Services\ProductionService;
use Illuminate\Http\Request;

class ProductionController extends Controller
{
    public function index()
    {
        $batches = ProductionBatch::with('user')->latest('id')->paginate(12);
        $productStocks = Product::query()
            ->where('is_active', true)
            ->whereHas('recipes')
            ->with('category')
            ->orderBy('product_name')
            ->get();
        $stocksByProduct = ProductStock::whereIn('product_id', $productStocks->pluck('id'))
            ->pluck('quantity', 'product_id');
        $producedTotal = ProductionBatch::sum('quantity');

        return view('productions.index', compact('batches', 'productStocks', 'stocksByProduct', 'producedTotal'));
    }

    public function create()
    {
        $products = Product::query()
            ->where('is_active', true)
            ->whereHas('recipes')
            ->with(['recipes.ingredient', 'category'])
            ->orderBy('product_name')->get();

        $recipeData = $products->mapWithKeys(fn ($product) => [
            $product->id => $product->recipes->map(fn ($recipe) => [
                'name' => $recipe->ingredient?->ingredient_name ?? 'Bahan tidak ditemukan',
                'unit' => $recipe->ingredient?->unit ?? '',
                'per' => $recipe->quantity,
                'stock' => $recipe->ingredient?->stock ?? 0,
            ])->values()->all(),
        ])->all();

        return view('productions.create', compact('products', 'recipeData'));
    }

    public function store(Request $request, ProductionService $service)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10000'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $batch = $service->produce(
            Product::findOrFail($validated['product_id']),
            (int) $validated['quantity'],
            $request->user()->id,
            $validated['notes'] ?? null,
        );

        return redirect()->route('productions.show', $batch)
            ->with('success', 'Produksi disimpan: stok bahan baku berkurang dan stok menu siap jual bertambah.');
    }

    public function show(ProductionBatch $production)
    {
        $production->load(['user', 'ingredients']);
        return view('productions.show', compact('production'));
    }
}
