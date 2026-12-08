<?php

namespace App\Services;

use App\Models\Ingredient;
use App\Models\Product;
use App\Models\ProductStock;
use App\Models\ProductStockMovement;
use App\Models\ProductionBatch;
use App\Models\ProductionBatchIngredient;
use App\Models\Recipe;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProductionService
{
    // Konversi DECIMAL(12,3) menjadi satuan per seribu.
    // Contoh: 1.250 menjadi 1250.
    private function toThousandths(string $value): int
    {
        if (!preg_match('/^\d{1,9}(?:\.\d{1,3})?$/', $value)) {
            throw ValidationException::withMessages([
                'quantity' => 'Format angka stok tidak valid.',
            ]);
        }

        [$whole, $fraction] = array_pad(
            explode('.', $value, 2),
            2,
            ''
        );

        return (int) $whole * 1000
            + (int) str_pad($fraction, 3, '0');
    }

    // Konversi kembali menjadi DECIMAL(12,3).
    private function toDecimal(int $value): string
    {
        return intdiv($value, 1000) . '.'
            . str_pad(
                (string) ($value % 1000),
                3,
                '0',
                STR_PAD_LEFT
            );
    }

    /**
     * Memproses produksi menu secara otomatis.
     */
    public function produce(
        Product $selectedProduct,
        int $quantity,
        int $userId,
        ?string $notes = null
    ): ProductionBatch {

        // Validasi jumlah produksi.
        if ($quantity < 1 || $quantity > 10000) {
            throw ValidationException::withMessages([
                'quantity' => 'Jumlah produksi harus 1 sampai 10.000.',
            ]);
        }

        return DB::transaction(function () use (
            $selectedProduct,
            $quantity,
            $userId,
            $notes
        ) {

            // 1. Ambil dan kunci produk.
            $product = Product::query()
                ->whereKey($selectedProduct->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!$product->is_active) {
                throw ValidationException::withMessages([
                    'product_id' => 'Produk sedang tidak aktif.',
                ]);
            }

            // 2. Ambil seluruh resep produk.
            $recipes = Recipe::query()
                ->where('product_id', $product->id)
                ->orderBy('ingredient_id')
                ->get();

            if ($recipes->isEmpty()) {
                throw ValidationException::withMessages([
                    'product_id' =>
                        'Produk belum memiliki resep. Atur resep terlebih dahulu.',
                ]);
            }

            // 3. Kunci seluruh bahan yang dibutuhkan.
            $ingredients = Ingredient::query()
                ->whereIn(
                    'id',
                    $recipes->pluck('ingredient_id')
                )
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $usage = [];

            // 4. Hitung dan validasi kebutuhan bahan.
            foreach ($recipes as $recipe) {

                $ingredient = $ingredients->get(
                    $recipe->ingredient_id
                );

                if (!$ingredient) {
                    throw ValidationException::withMessages([
                        'product_id' =>
                            'Salah satu bahan resep tidak ditemukan.',
                    ]);
                }

                $perProduct = $this->toThousandths(
                    (string) $recipe->quantity
                );

                $needed = $perProduct * $quantity;

                $available = $this->toThousandths(
                    (string) $ingredient->stock
                );

                if ($needed <= 0 || $needed > 999999999999) {
                    throw ValidationException::withMessages([
                        'quantity' =>
                            'Kuantitas produksi melebihi kapasitas bahan.',
                    ]);
                }

                if ($available < $needed) {
                    throw ValidationException::withMessages([
                        'quantity' =>
                            "Stok {$ingredient->ingredient_name} kurang. " .
                            "Tersedia {$ingredient->stock} {$ingredient->unit}, " .
                            "dibutuhkan {$this->toDecimal($needed)} {$ingredient->unit}.",
                    ]);
                }

                $usage[] = [
                    'ingredient' => $ingredient,
                    'perProduct' => $perProduct,
                    'needed' => $needed,
                    'available' => $available,
                ];
            }

            // 5. Ambil stok produk jadi.
            $finishedStock = ProductStock::firstOrCreate(
                ['product_id' => $product->id],
                ['quantity' => 0]
            );

            $finishedStock = ProductStock::whereKey(
                $finishedStock->id
            )
                ->lockForUpdate()
                ->firstOrFail();

            $beforeFinished = (int) $finishedStock->quantity;
            $afterFinished = $beforeFinished + $quantity;

            // 6. Simpan riwayat produksi.
            $batch = ProductionBatch::create([
                'product_id' => $product->id,
                'user_id' => $userId,
                'product_name' => $product->product_name,
                'quantity' => $quantity,
                'notes' => $notes,
            ]);

            // 7. Kurangi seluruh bahan baku.
            foreach ($usage as $row) {

                $ingredient = $row['ingredient'];

                $after = $row['available'] - $row['needed'];

                // Update stok bahan.
                $ingredient->update([
                    'stock' => $this->toDecimal($after),
                ]);

                // Simpan bahan yang digunakan saat produksi.
                ProductionBatchIngredient::create([
                    'production_batch_id' => $batch->id,
                    'ingredient_id' => $ingredient->id,
                    'ingredient_name' => $ingredient->ingredient_name,
                    'unit' => $ingredient->unit,
                    'quantity_per_product' =>
                        $this->toDecimal($row['perProduct']),
                    'total_used' =>
                        $this->toDecimal($row['needed']),
                ]);

                // Simpan riwayat perubahan stok bahan.
                StockMovement::create([
                    'ingredient_id' => $ingredient->id,
                    'user_id' => $userId,
                    'transaction_id' => null,
                    'production_batch_id' => $batch->id,
                    'movement_type' => 'out',
                    'quantity' =>
                        $this->toDecimal($row['needed']),
                    'stock_before' =>
                        $this->toDecimal($row['available']),
                    'stock_after' =>
                        $this->toDecimal($after),
                    'description' =>
                        "Produksi #{$batch->id}: " .
                        "{$quantity} x {$product->product_name}",
                ]);
            }

            // 8. Tambahkan stok produk jadi.
            $finishedStock->update([
                'quantity' => $afterFinished,
            ]);

            // 9. Simpan riwayat stok produk jadi.
            ProductStockMovement::create([
                'product_id' => $product->id,
                'user_id' => $userId,
                'production_batch_id' => $batch->id,
                'transaction_id' => null,
                'movement_type' => 'in',
                'quantity' => $quantity,
                'stock_before' => $beforeFinished,
                'stock_after' => $afterFinished,
                'description' => "Produksi #{$batch->id}",
            ]);

            // 10. Kembalikan data produksi.
            return $batch;

        }, 3);
    }
}
