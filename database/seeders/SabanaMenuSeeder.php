<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SabanaMenuSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {


        $menus = [

            // 1. AYAM GORENG REGULER
            'Ayam Goreng Reguler' => [
                ['Sayap', 8000, 'products/ayam-sayap.jpg'],
                ['Paha Bawah', 9000, 'products/ayam-paha-bawah.jpg'],
                ['Paha Atas', 11000, 'products/ayam-paha-atas.jpg'],
                ['Dada', 11000, 'products/ayam-dada.jpg'],
            ],

            // 2. PAKET AYAM + NASI + BOX
            'Paket Ayam + Nasi + Box' => [
                ['Sayap + Nasi', 13000, 'products/paket-sayap-nasi.jpg'],
                ['Paha Bawah + Nasi', 14000, 'products/paket-paha-bawah-nasi.jpg'],
                ['Dada/Paha Atas + Nasi', 16000, 'products/paket-dada-nasi.jpg'],
            ],

            // 3. PAKET BUNDLING
            'Paket Bundling' => [
                ['Bundling Sayap', 16000, 'products/bundling-sayap.jpg'],
                ['Bundling Paha Bawah', 17000, 'products/bundling-paha-bawah.jpg'],
                ['Bundling Dada/Paha Atas', 19000, 'products/bundling-dada.jpg'],
            ],

            // 4. RICE BOWL
            'Rice Bowl' => [
                ['Rice Bowl Geprek Regular', 12000, 'products/rice-bowl-geprek-regular.jpg'],
                ['Rice Bowl Geprek Large', 15000, 'products/rice-bowl-geprek-large.jpg'],
                ['Rice Bowl BBQ Regular', 12000, 'products/rice-bowl-bbq-regular.jpg'],
                ['Rice Bowl BBQ Large', 15000, 'products/rice-bowl-bbq-large.jpg'],
                ['Rice Bowl Chicken Katsu', 15000, 'products/rice-bowl-chicken-katsu.jpg'],
            ],

            // 5. VARIAN SAUS
            'Varian Saus' => [
                ['Saus Blackpepper', 2000, 'products/saus-blackpepper.jpg'],
                ['Saus Keju Mayones', 2000, 'products/saus-keju-mayones.jpg'],
                ['Saus Barbeque', 3000, 'products/saus-barbeque.jpg'],
                ['Sambal Geprek', 4000, 'products/sambal-geprek.jpg'],
                ['Sambal Ijo', 4000, 'products/sambal-ijo.jpg'],
                ['Saus Extra Pedas', 4000, 'products/saus-extra-pedas.jpg'],
                ['Sambal Oriental', 4000, 'products/sambal-oriental.jpg'],
            ],

            // 6. MENU VARIAN
            'Menu Varian' => [
                ['Teh Kotak / Fruit Tea', 3500, 'products/teh-kotak-fruit-tea.jpg'],
                ['Chicken Strip', 4000, 'products/chicken-strip.jpg'],
                ['Chicken Roll', 4000, 'products/chicken-roll.jpg'],
                ['Sosis', 4000, 'products/sosis.jpg'],
                ['Kulit Crispy', 5000, 'products/kulit-crispy.jpg'],
                ['Kentang Goreng', 8000, 'products/kentang-goreng.jpg'],
                ['Chicken Bun', 10000, 'products/chicken-bun.jpg'],
                ['Burger', 12000, 'products/burger.jpg'],
            ],

        ];



        foreach ($menus as $categoryName => $products) {

            $category = Category::firstOrCreate(
                ['category_name' => $categoryName],
                [
                    'description' => 'Kategori menu ' . $categoryName,
                ]
            );

            foreach ($products as $product) {

                Product::updateOrCreate(
                    [
                        'category_id' => $category->id,
                        'product_name' => $product[0],
                    ],
                    [
                        'price' => $product[1],
                        'description' => 'Menu ' . $product[0] .
                            ' dari Sabana Fried Chicken.',
                        'image' => $product[2],
                        'is_active' => true,
                    ]
                );
            }
        }


        });
    }
}
