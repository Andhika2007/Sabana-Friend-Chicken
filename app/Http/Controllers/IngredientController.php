<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class IngredientController extends Controller
{
    // 1. daftar bahan baku
    public function index(Request $request)
    {
        $query = Ingredient::query();

        if ($request->filled('search')) {
            $query->where(
                'ingredient_name',
                'like',
                '%' . $request->search . '%'
            );
        }

        if ($request->stock_status === 'low') {
            $query->whereColumn(
                'stock',
                '<=',
                'minimum_stock'
            );
        }

        $ingredients = $query
            ->orderBy('ingredient_name')
            ->paginate(10)
            ->withQueryString();

        $totalIngredients = Ingredient::count();

        $lowStockCount = Ingredient::whereColumn(
            'stock',
            '<=',
            'minimum_stock'
        )->count();

        $outOfStockCount = Ingredient::where(
            'stock',
            0
        )->count();

        return view('ingredients.index', compact(
            'ingredients',
            'totalIngredients',
            'lowStockCount',
            'outOfStockCount'
        ));
    }

    // 2. form tambah
    public function create()
    {
        return view('ingredients.create');
    }

    // 3. simpan bahan baku
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ingredient_name' => 'required|string|max:100',
            'unit' => 'required|in:pcs,kg,gram,liter,ml,pack',
            'minimum_stock' =>
                'required|numeric|min:0|max:999999999.999|decimal:0,3',
        ]);

        Ingredient::create([
            ...$validated,
            'stock' => 0,
        ]);

        return redirect()
            ->route('ingredients.index')
            ->with('success', 'Bahan baku berhasil ditambahkan.');
    }

    // 4. detail bahan baku
    public function show(Ingredient $ingredient)
    {
        $movements = $ingredient->stockMovements()
            ->with('user')
            ->latest('id')
            ->paginate(10);

        return view('ingredients.show', compact(
            'ingredient',
            'movements'
        ));
    }

    // 5. form edit
    public function edit(Ingredient $ingredient)
    {
        return view('ingredients.edit', compact('ingredient'));
    }

    // 6. update bahan baku
    public function update(
        Request $request,
        Ingredient $ingredient
    ) {
        $validated = $request->validate([
            'ingredient_name' => 'required|string|max:100',
            'unit' => 'required|in:pcs,kg,gram,liter,ml,pack',
            'minimum_stock' =>
                'required|numeric|min:0|max:999999999.999|decimal:0,3',
        ]);

        // Hindari mengganti satuan tanpa konversi stok
        if ($validated['unit'] !== $ingredient->unit) {
            if (
                (float) $ingredient->stock != 0 ||
                $ingredient->stockMovements()->exists() ||
                $ingredient->recipes()->exists()
            ) {
                throw ValidationException::withMessages([
                    'unit' => 'Satuan tidak dapat diganti karena bahan sudah digunakan. Buat bahan baru jika perlu satuan berbeda.',
                ]);
            }
        }

        $ingredient->update($validated);

        return redirect()
            ->route('ingredients.index')
            ->with('success', 'Bahan baku berhasil diperbarui.');
    }

    // 7. hapus bahan baku
    public function destroy(Ingredient $ingredient)
    {
        if (
            $ingredient->stockMovements()->exists() ||
            $ingredient->recipes()->exists() ||
            (float) $ingredient->stock > 0
        ) {
            return back()->with(
                'error',
                'Bahan tidak dapat dihapus karena memiliki stok, riwayat, atau digunakan dalam resep.'
            );
        }

        $ingredient->delete();

        return redirect()
            ->route('ingredients.index')
            ->with('success', 'Bahan baku berhasil dihapus.');
    }

    // 8. form stok masuk
    public function stockInForm(Ingredient $ingredient)
    {
        return view('ingredients.stock-form', [
            'ingredient' => $ingredient,
            'type' => 'in',
        ]);
    }

    // 9. form stok keluar
    public function stockOutForm(Ingredient $ingredient)
    {
        return view('ingredients.stock-form', [
            'ingredient' => $ingredient,
            'type' => 'out',
        ]);
    }

    // 10. simpan stok masuk
    public function stockIn(Request $request, Ingredient $ingredient)
    {
        return $this->processStock($request, $ingredient, 'in');
    }

    // 11. simpan stok keluar
    public function stockOut(Request $request, Ingredient $ingredient)
    {
        return $this->processStock($request, $ingredient, 'out');
    }

    // proses prubahan stok
    private function processStock(
        Request $request,
        Ingredient $ingredient,
        string $type
    ) {
        $validated = $request->validate([
            'quantity' =>
                'required|numeric|gt:0|max:999999999.999|decimal:0,3',
            'description' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use (
            $ingredient,
            $validated,
            $type,
            $request
        ) {
            // Kunci baris untuk mencegah benturan update
            $item = Ingredient::whereKey($ingredient->id)
                ->lockForUpdate()
                ->firstOrFail();

            $before = (float) $item->stock;
            $quantity = (float) $validated['quantity'];

            if ($type === 'out' && $quantity > $before) {
                throw ValidationException::withMessages([
                    'quantity' => 'Stok tidak mencukupi.',
                ]);
            }

            $after = $type === 'in'
                ? round($before + $quantity, 3)
                : round($before - $quantity, 3);

            if ($after > 999999999.999) {
                throw ValidationException::withMessages([
                    'quantity' => 'Jumlah melebihi kapasitas stok.',
                ]);
            }

            $item->update([
                'stock' => $after,
            ]);

            StockMovement::create([
                'ingredient_id' => $item->id,
                'user_id' => $request->user()->id,
                'transaction_id' => null,
                'movement_type' => $type,
                'quantity' => $quantity,
                'stock_before' => $before,
                'stock_after' => $after,
                'description' => $validated['description']
                    ?? ($type === 'in'
                        ? 'Penambahan stok'
                        : 'Pengurangan stok'),
            ]);
        });

        return redirect()
            ->route('ingredients.show', $ingredient)
            ->with('success', 'Perubahan stok berhasil disimpan.');
    }

    // 12. riwayat smua stok
    public function history()
    {
        $movements = StockMovement::with([
            'ingredient',
            'user',
        ])
            ->latest('id')
            ->paginate(15);

        return view('ingredients.history', compact('movements'));
    }
}
