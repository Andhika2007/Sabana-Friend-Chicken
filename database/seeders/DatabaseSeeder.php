<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Seeder demo untuk skema Sabana yang disepakati (10 tabel inti + 4 tabel produksi).
 * Aman diulang: master tidak digandakan; transaksi/produksi demo hanya dibuat jika
 * seluruh tabel operasional masih kosong dan stok masih nol.
 */
class DatabaseSeeder extends Seeder
{
    private const TABLES = [
        'roles', 'users', 'categories', 'products', 'ingredients', 'recipes',
        'stock_movements', 'transactions', 'transaction_details', 'payments',
        'production_batches', 'production_batch_ingredients',
        'product_stocks', 'product_stock_movements',
    ];

    public function run(): void
    {
        foreach (self::TABLES as $table) {
            if (!Schema::hasTable($table)) {
                throw new RuntimeException("Tabel {$table} belum ada. Jalankan php artisan migrate dan periksa migration produksi.");
            }
        }

        if (!Schema::hasColumn('stock_movements', 'production_batch_id')) {
            throw new RuntimeException('Kolom stock_movements.production_batch_id belum ada. Jalankan migration produksi.');
        }

        DB::transaction(function (): void {
            $now = now();
            $roles = [];
            foreach (['owner', 'staff'] as $name) {
                $roles[$name] = $this->ensure('roles', ['role_name' => $name], [], $now);
            }

            // Akun demo lokal. Tidak menimpa password akun yang sudah ada.
            $ownerId = $this->ensure('users', ['email' => 'owner@sabana.test'], [
                'role_id' => $roles['owner'], 'name' => 'Owner Sabana',
                'password' => Hash::make('Owner@12345'),
            ], $now);
            $staffId = $this->ensure('users', ['email' => 'staff@sabana.test'], [
                'role_id' => $roles['staff'], 'name' => 'Staff Sabana',
                'password' => Hash::make('Staff@12345'),
            ], $now);

            $catalogue = [
                'Ayam Goreng Reguler' => [
                    ['Sayap', 8000], ['Paha Bawah', 9000], ['Paha Atas', 11000], ['Dada', 11000],
                ],
                'Paket Ayam + Nasi + Box' => [
                    ['Sayap + Nasi', 13000], ['Paha Bawah + Nasi', 14000],
                    ['Dada/Paha Atas + Nasi', 16000],
                ],
                'Paket Bundling' => [
                    ['Bundling Sayap', 16000], ['Bundling Paha Bawah', 17000],
                    ['Bundling Dada/Paha Atas', 19000],
                ],
                'Rice Bowl' => [
                    ['Rice Bowl Geprek Regular', 12000], ['Rice Bowl Geprek Large', 15000],
                    ['Rice Bowl BBQ Regular', 12000], ['Rice Bowl BBQ Large', 15000],
                    ['Rice Bowl Chicken Katsu', 15000],
                ],
                'Varian Saus' => [
                    ['Saus Blackpepper', 2000], ['Saus Keju Mayones', 2000],
                    ['Saus Barbeque', 3000], ['Sambal Geprek', 4000],
                    ['Sambal Ijo', 4000], ['Saus Extra Pedas', 4000],
                    ['Sambal Oriental', 4000],
                ],
                'Menu Varian' => [
                    ['Teh Kotak / Fruit Tea', 3500], ['Chicken Strip', 4000],
                    ['Chicken Roll', 4000], ['Sosis', 4000], ['Kulit Crispy', 5000],
                    ['Kentang Goreng', 8000], ['Chicken Bun', 10000], ['Burger', 12000],
                ],
            ];

            $imageNames = [
                'Sayap' => 'ayam-sayap', 'Paha Bawah' => 'ayam-paha-bawah',
                'Paha Atas' => 'ayam-paha-atas', 'Dada' => 'ayam-dada',
                'Sayap + Nasi' => 'paket-sayap-nasi',
                'Paha Bawah + Nasi' => 'paket-paha-bawah-nasi',
                'Dada/Paha Atas + Nasi' => 'paket-dada-nasi',
                'Bundling Sayap' => 'bundling-sayap',
                'Bundling Paha Bawah' => 'bundling-paha-bawah',
                'Bundling Dada/Paha Atas' => 'bundling-dada',
            ];

            $products = [];
            foreach ($catalogue as $categoryName => $items) {
                $categoryId = $this->ensure('categories',
                    ['category_name' => $categoryName],
                    ['description' => 'Kategori ' . $categoryName], $now
                );
                foreach ($items as [$name, $price]) {
                    $products[$name] = $this->ensure('products',
                        ['category_id' => $categoryId, 'product_name' => $name],
                        [
                            'price' => $price,
                            'description' => 'Menu demo ' . $name . ' Sabana Fried Chicken.',
                            'image' => 'products/' . ($imageNames[$name] ?? Str::slug($name)) . '.jpg',
                            'is_active' => true,
                        ], $now
                    );
                }
            }

            // Stok awal hanya dicatat ketika semua tabel transaksi/pergerakan masih kosong.
            // Jumlah bahan dan resep berikut DATA SIMULASI, bukan takaran resmi outlet.
            $ingredientRows = [
                'Ayam Sayap'      => ['pcs', 70, 10],
                'Ayam Paha Bawah' => ['pcs', 65, 10],
                'Ayam Paha Atas'  => ['pcs', 55, 10],
                'Ayam Dada'       => ['pcs', 55, 10],
                'Ayam Fillet'     => ['kg', 25, 3],
                'Tepung'         => ['kg', 45, 5],
                'Minyak Goreng'  => ['liter', 35, 5],
                'Beras'          => ['kg', 40, 5],
                'Box Makanan'    => ['pcs', 150, 20],
                'Roti Burger'    => ['pcs', 50, 10],
                'Sayuran'        => ['kg', 9, 1],
                'Kentang'        => ['kg', 25, 3],
                'Sosis Mentah'   => ['pcs', 50, 8],
                'Kulit Ayam'     => ['kg', 12, 2],
                'Saus BBQ'       => ['liter', 8, 1],
                'Saus Geprek'    => ['liter', 8, 1],
                'Saus Blackpepper' => ['liter', 8, 1],
                'Saus Keju Mayo' => ['liter', 8, 1],
                'Sambal Ijo'     => ['liter', 8, 1],
                'Saus Extra Pedas' => ['liter', 8, 1],
                'Saus Oriental'  => ['liter', 8, 1],
                'Roti Bun'       => ['pcs', 40, 8],
                'Bahan Chicken Roll' => ['pcs', 45, 8],
            ];

            $ingredients = [];
            foreach ($ingredientRows as $name => [$unit, $initialQty, $minimum]) {
                $ingredients[$name] = $this->ensure('ingredients',
                    ['ingredient_name' => $name],
                    ['unit' => $unit, 'stock' => '0.000',
                     'minimum_stock' => $this->decimal($minimum * 1000)], $now
                );
            }

            // Resep per porsi, sesuai unit dari ingredients. Tidak membuat resep untuk
            // minuman kemasan: produk siap jual tersebut perlu stok masuk produk jadi.
            $recipes = [
                'Sayap' => ['Ayam Sayap' => 1, 'Tepung' => .1, 'Minyak Goreng' => .05],
                'Paha Bawah' => ['Ayam Paha Bawah' => 1, 'Tepung' => .1, 'Minyak Goreng' => .05],
                'Paha Atas' => ['Ayam Paha Atas' => 1, 'Tepung' => .12, 'Minyak Goreng' => .06],
                'Dada' => ['Ayam Dada' => 1, 'Tepung' => .12, 'Minyak Goreng' => .06],
                'Sayap + Nasi' => ['Ayam Sayap' => 1, 'Tepung' => .1, 'Minyak Goreng' => .05, 'Beras' => .1, 'Box Makanan' => 1],
                'Paha Bawah + Nasi' => ['Ayam Paha Bawah' => 1, 'Tepung' => .1, 'Minyak Goreng' => .05, 'Beras' => .1, 'Box Makanan' => 1],
                'Dada/Paha Atas + Nasi' => ['Ayam Dada' => 1, 'Tepung' => .12, 'Minyak Goreng' => .06, 'Beras' => .1, 'Box Makanan' => 1],
                'Bundling Sayap' => ['Ayam Sayap' => 2, 'Tepung' => .2, 'Minyak Goreng' => .1, 'Box Makanan' => 1],
                'Bundling Paha Bawah' => ['Ayam Paha Bawah' => 2, 'Tepung' => .2, 'Minyak Goreng' => .1, 'Box Makanan' => 1],
                'Bundling Dada/Paha Atas' => ['Ayam Dada' => 2, 'Tepung' => .24, 'Minyak Goreng' => .12, 'Box Makanan' => 1],
                'Rice Bowl Geprek Regular' => ['Ayam Fillet' => .1, 'Beras' => .1, 'Tepung' => .05, 'Saus Geprek' => .03, 'Box Makanan' => 1],
                'Rice Bowl Geprek Large' => ['Ayam Fillet' => .15, 'Beras' => .15, 'Tepung' => .07, 'Saus Geprek' => .05, 'Box Makanan' => 1],
                'Rice Bowl BBQ Regular' => ['Ayam Fillet' => .1, 'Beras' => .1, 'Tepung' => .05, 'Saus BBQ' => .03, 'Box Makanan' => 1],
                'Rice Bowl BBQ Large' => ['Ayam Fillet' => .15, 'Beras' => .15, 'Tepung' => .07, 'Saus BBQ' => .05, 'Box Makanan' => 1],
                'Rice Bowl Chicken Katsu' => ['Ayam Fillet' => .1, 'Beras' => .1, 'Tepung' => .05, 'Minyak Goreng' => .04, 'Box Makanan' => 1],
                'Saus Blackpepper' => ['Saus Blackpepper' => .03],
                'Saus Keju Mayones' => ['Saus Keju Mayo' => .03],
                'Saus Barbeque' => ['Saus BBQ' => .03],
                'Sambal Geprek' => ['Saus Geprek' => .03],
                'Sambal Ijo' => ['Sambal Ijo' => .03],
                'Saus Extra Pedas' => ['Saus Extra Pedas' => .03],
                'Sambal Oriental' => ['Saus Oriental' => .03],
                'Chicken Strip' => ['Ayam Fillet' => .08, 'Tepung' => .04, 'Minyak Goreng' => .03],
                'Chicken Roll' => ['Bahan Chicken Roll' => 1, 'Minyak Goreng' => .02],
                'Sosis' => ['Sosis Mentah' => 1, 'Minyak Goreng' => .01],
                'Kulit Crispy' => ['Kulit Ayam' => .1, 'Tepung' => .03, 'Minyak Goreng' => .03],
                'Kentang Goreng' => ['Kentang' => .15, 'Minyak Goreng' => .03],
                'Chicken Bun' => ['Roti Bun' => 1, 'Ayam Fillet' => .08, 'Sayuran' => .02],
                'Burger' => ['Roti Burger' => 1, 'Ayam Fillet' => .1, 'Sayuran' => .03, 'Saus BBQ' => .02],
            ];

            foreach ($recipes as $productName => $recipe) {
                foreach ($recipe as $ingredientName => $perPortion) {
                    $this->ensure('recipes', [
                        'product_id' => $products[$productName],
                        'ingredient_id' => $ingredients[$ingredientName],
                    ], ['quantity' => $this->decimal((int) round($perPortion * 1000))], $now);
                }
            }

            // Satu record stok produk jadi per produk (0 jika belum diproduksi).
            foreach ($products as $productId) {
                $this->ensure('product_stocks', ['product_id' => $productId], ['quantity' => 0], $now);
            }

            // Jangan menyentuh saldo stok nyata atau membuat transaksi demo di database aktif.
            $operationalTables = [
                'stock_movements', 'production_batches', 'production_batch_ingredients',
                'product_stock_movements', 'transactions', 'transaction_details', 'payments',
            ];
            foreach ($operationalTables as $table) {
                if (DB::table($table)->exists()) {
                    $this->command?->warn("Ada data di {$table}; hanya master/akun/resep kosong yang dilengkapi. Data operasional demo dilewati.");
                    return;
                }
            }
            if (DB::table('ingredients')->where('stock', '>', 0)->exists()
                || DB::table('product_stocks')->where('quantity', '>', 0)->exists()) {
                $this->command?->warn('Ada stok awal nyata; transaksi dan produksi contoh dilewati agar saldo tidak tercampur.');
                return;
            }

            // 1) Stok masuk awal: catat log dan tambah saldo bahan.
            foreach ($ingredientRows as $name => [$unit, $initialQty]) {
                $id = $ingredients[$name];
                $qty = $this->decimal($initialQty * 1000);
                DB::table('ingredients')->where('id', $id)->update([
                    'stock' => $qty, 'updated_at' => $now,
                ]);
                DB::table('stock_movements')->insert([
                    'ingredient_id' => $id, 'user_id' => $staffId,
                    'transaction_id' => null, 'production_batch_id' => null,
                    'movement_type' => 'in', 'quantity' => $qty,
                    'stock_before' => '0.000', 'stock_after' => $qty,
                    'description' => 'SEED DEMO - Stok masuk awal', 'created_at' => $now,
                ]);
            }

            // 2) Produksi: bahan otomatis turun, produk jadi naik, semua log terisi.
            foreach ([
                ['Sayap', 12],
                ['Paha Bawah', 8],
                ['Rice Bowl Chicken Katsu', 6],
                ['Burger', 5],
            ] as [$productName, $quantity]) {
                $this->seedProduction($products[$productName], $productName,
                    $quantity, $staffId, $now);
            }

            // 3) Penjualan Cash selesai (stok produk jadi berkurang).
            $this->seedSale('TRX-DEMO-0001', $staffId,
                [['Sayap', 2], ['Rice Bowl Chicken Katsu', 1]],
                $products, 'cash', 'completed', 35000, $now);

            // 4) QR Demo selesai (ini data simulasi, BUKAN bukti bayar sungguhan).
            $this->seedSale('TRX-DEMO-0002', $staffId,
                [['Burger', 1]], $products, 'qr_demo', 'completed', 12000, $now);

            // 5) QR Demo pending: belum mengurangi stok produk jadi.
            $this->seedSale('TRX-DEMO-0003', $staffId,
                [['Sayap', 1]], $products, 'qr_demo', 'pending', 0, $now);

            $this->command?->info('Seeder Sabana: 14 tabel terisi, termasuk contoh produksi dan transaksi.');
        });
    }

    private function ensure(string $table, array $where, array $insert, $now): int
    {
        $id = DB::table($table)->where($where)->value('id');
        if ($id !== null) {
            return (int) $id;
        }
        return (int) DB::table($table)->insertGetId(array_merge(
            $where, $insert, ['created_at' => $now, 'updated_at' => $now]
        ));
    }

    private function seedProduction(int $productId, string $name, int $qty, int $staffId, $now): void
    {
        $batchId = DB::table('production_batches')->insertGetId([
            'product_id' => $productId, 'user_id' => $staffId,
            'product_name' => $name, 'quantity' => $qty,
            'notes' => 'SEED DEMO - Produksi contoh',
            'created_at' => $now, 'updated_at' => $now,
        ]);

        $recipeRows = DB::table('recipes')->where('product_id', $productId)->get();
        if ($recipeRows->isEmpty()) {
            throw new RuntimeException("Resep {$name} tidak ditemukan.");
        }

        foreach ($recipeRows as $recipe) {
            $ingredient = DB::table('ingredients')->where('id', $recipe->ingredient_id)->first();
            if (!$ingredient) {
                throw new RuntimeException('Bahan resep tidak ditemukan.');
            }
            $before = $this->millis((string) $ingredient->stock);
            $per = $this->millis((string) $recipe->quantity);
            $used = $per * $qty;
            if ($used > $before) {
                throw new RuntimeException("Stok {$ingredient->ingredient_name} kurang untuk produksi {$name}.");
            }
            $after = $before - $used;
            DB::table('ingredients')->where('id', $ingredient->id)->update([
                'stock' => $this->decimal($after), 'updated_at' => $now,
            ]);
            DB::table('production_batch_ingredients')->insert([
                'production_batch_id' => $batchId,
                'ingredient_id' => $ingredient->id,
                'ingredient_name' => $ingredient->ingredient_name,
                'unit' => $ingredient->unit,
                'quantity_per_product' => $this->decimal($per),
                'total_used' => $this->decimal($used),
                'created_at' => $now, 'updated_at' => $now,
            ]);
            DB::table('stock_movements')->insert([
                'ingredient_id' => $ingredient->id, 'user_id' => $staffId,
                'transaction_id' => null, 'production_batch_id' => $batchId,
                'movement_type' => 'out', 'quantity' => $this->decimal($used),
                'stock_before' => $this->decimal($before),
                'stock_after' => $this->decimal($after),
                'description' => "SEED DEMO - Produksi {$qty} x {$name}",
                'created_at' => $now,
            ]);
        }

        $beforeStock = (int) DB::table('product_stocks')->where('product_id', $productId)->value('quantity');
        $afterStock = $beforeStock + $qty;
        DB::table('product_stocks')->where('product_id', $productId)->update([
            'quantity' => $afterStock, 'updated_at' => $now,
        ]);
        DB::table('product_stock_movements')->insert([
            'product_id' => $productId, 'user_id' => $staffId,
            'production_batch_id' => $batchId, 'transaction_id' => null,
            'movement_type' => 'in', 'quantity' => $qty,
            'stock_before' => $beforeStock, 'stock_after' => $afterStock,
            'description' => 'SEED DEMO - Produk jadi dari produksi',
            'created_at' => $now, 'updated_at' => $now,
        ]);
    }

    private function seedSale(
        string $code, int $staffId, array $cart, array $products,
        string $method, string $status, int $amountPaid, $now
    ): void {
        $total = 0;
        foreach ($cart as [$name, $qty]) {
            $price = (int) DB::table('products')->where('id', $products[$name])->value('price');
            $total += $price * $qty;
        }
        if ($status === 'completed' && $amountPaid < $total) {
            throw new RuntimeException("Nominal bayar {$code} kurang.");
        }

        $transactionId = DB::table('transactions')->insertGetId([
            'user_id' => $staffId, 'transaction_code' => $code,
            'transaction_date' => $now, 'total_price' => $total,
            'status' => $status, 'notes' => 'SEED DEMO - Transaksi contoh',
            'created_at' => $now, 'updated_at' => $now,
        ]);
        foreach ($cart as [$name, $qty]) {
            $productId = $products[$name];
            $price = (int) DB::table('products')->where('id', $productId)->value('price');
            DB::table('transaction_details')->insert([
                'transaction_id' => $transactionId, 'product_id' => $productId,
                'product_name' => $name, 'quantity' => $qty,
                'price' => $price, 'subtotal' => $qty * $price,
                'created_at' => $now, 'updated_at' => $now,
            ]);

            if ($status === 'completed') {
                $before = (int) DB::table('product_stocks')
                    ->where('product_id', $productId)->value('quantity');
                if ($qty > $before) {
                    throw new RuntimeException("Stok produk jadi {$name} kurang untuk {$code}.");
                }
                $after = $before - $qty;
                DB::table('product_stocks')->where('product_id', $productId)->update([
                    'quantity' => $after, 'updated_at' => $now,
                ]);
                DB::table('product_stock_movements')->insert([
                    'product_id' => $productId, 'user_id' => $staffId,
                    'production_batch_id' => null, 'transaction_id' => $transactionId,
                    'movement_type' => 'out', 'quantity' => $qty,
                    'stock_before' => $before, 'stock_after' => $after,
                    'description' => "SEED DEMO - Penjualan {$code}",
                    'created_at' => $now, 'updated_at' => $now,
                ]);
            }
        }
        DB::table('payments')->insert([
            'transaction_id' => $transactionId, 'payment_method' => $method,
            'payment_status' => $status === 'completed' ? 'paid' : 'pending',
            'amount_paid' => $status === 'completed' ? $amountPaid : 0,
            'change_amount' => $status === 'completed' ? $amountPaid - $total : 0,
            'qr_token' => $status === 'pending' ? Str::random(48) : null,
            'qr_expires_at' => $status === 'pending' ? now()->addMinutes(30) : null,
            'payment_date' => $status === 'completed' ? $now : null,
            'created_at' => $now, 'updated_at' => $now,
        ]);
    }

    private function millis(string $decimal): int
    {
        [$whole, $fraction] = array_pad(explode('.', $decimal, 2), 2, '');
        return ((int) $whole * 1000) + (int) str_pad(substr($fraction, 0, 3), 3, '0');
    }

    private function decimal(int $millis): string
    {
        return intdiv($millis, 1000) . '.' . str_pad((string) ($millis % 1000), 3, '0', STR_PAD_LEFT);
    }
}
