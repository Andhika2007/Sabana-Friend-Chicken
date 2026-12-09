
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\PosController;

/*
|--------------------------------------------------------------------------
| ROUTE PARAMETER PATTERNS
|--------------------------------------------------------------------------
*/

Route::pattern('ingredient', '[0-9]+');
Route::pattern('production', '[0-9]+');
Route::pattern('product', '[0-9]+');


/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
| Halaman yang dapat diakses tanpa login.
*/

Route::view('/', 'home')
    ->name('home');

Route::get('/menu', [MenuController::class, 'index'])
    ->name('menu');


/*
|--------------------------------------------------------------------------
| GUEST ROUTES
|--------------------------------------------------------------------------
| Hanya pengguna yang belum login.
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'authenticate'])
        ->name('login.authenticate');

});


/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES
|--------------------------------------------------------------------------
| Seluruh route di bawah membutuhkan login.
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    | OWNER & STAFF
    */

    Route::middleware('role:owner,staff')->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');



    /*
    |--------------------------------------------------------------------------
    | POINT OF SALE (POS)
    |--------------------------------------------------------------------------
    | OWNER & STAFF
    */

    Route::prefix('pos')
        ->name('pos.')
        ->group(function () {

            // Halaman kasir
            Route::get('/', [PosController::class, 'index'])
                ->name('index');

            // Tambah produk ke keranjang
            Route::post('/add', [PosController::class, 'add'])
                ->name('add');

            // Ubah jumlah produk
            Route::patch('/{product}/quantity', [PosController::class, 'update'])
                ->name('update');

            // Hapus satu produk
            Route::delete('/{product}', [PosController::class, 'remove'])
                ->name('remove');

            // Kosongkan keranjang
            Route::post('/clear', [PosController::class, 'clear'])
                ->name('clear');

        });



        /*
        |--------------------------------------------------------------------------
        | INGREDIENT MANAGEMENT
        |--------------------------------------------------------------------------
        | OWNER & STAFF
        */

        Route::prefix('ingredients')
            ->name('ingredients.')
            ->group(function () {

                // Daftar bahan baku
                Route::get('/', [IngredientController::class, 'index'])
                    ->name('index');

                // Riwayat stok
                Route::get('/history', [IngredientController::class, 'history'])
                    ->name('history');

                // Stok masuk
                Route::get('/{ingredient}/stock-in', [IngredientController::class, 'stockInForm'])
                    ->name('stock-in-form');

                Route::post('/{ingredient}/stock-in', [IngredientController::class, 'stockIn'])
                    ->name('stock-in');

                // Stok keluar
                Route::get('/{ingredient}/stock-out', [IngredientController::class, 'stockOutForm'])
                    ->name('stock-out-form');

                Route::post('/{ingredient}/stock-out', [IngredientController::class, 'stockOut'])
                    ->name('stock-out');

                // Detail bahan baku
                Route::get('/{ingredient}', [IngredientController::class, 'show'])
                    ->name('show');

            });


        /*
        |--------------------------------------------------------------------------
        | PRODUCTION MANAGEMENT
        |--------------------------------------------------------------------------
        | OWNER & STAFF
        */

        Route::prefix('productions')
            ->name('productions.')
            ->group(function () {

                // Daftar dan riwayat produksi
                Route::get('/', [ProductionController::class, 'index'])
                    ->name('index');

                // Form produksi baru
                Route::get('/create', [ProductionController::class, 'create'])
                    ->name('create');

                // Simpan produksi
                Route::post('/', [ProductionController::class, 'store'])
                    ->name('store');

                // Detail produksi
                Route::get('/{production}', [ProductionController::class, 'show'])
                    ->name('show');

            });

    });


    /*
    |--------------------------------------------------------------------------
    | OWNER ONLY
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:owner')->group(function () {


/*
|--------------------------------------------------------------------------
| KELOLA KARYAWAN
|--------------------------------------------------------------------------
| Khusus Owner
*/

        Route::prefix('staff')
            ->name('staff.')
            ->group(function () {

                // Daftar karyawan
                Route::get('/', [StaffController::class, 'index'])
                    ->name('index');

                // Form edit karyawan
                Route::get('/{staff}/edit', [StaffController::class, 'edit'])
                    ->name('edit');

                // Update karyawan
                Route::put('/{staff}', [StaffController::class, 'update'])
                    ->name('update');

                // Hapus karyawan
                Route::delete('/{staff}', [StaffController::class, 'destroy'])
                    ->name('destroy');

            });


        /*
        |--------------------------------------------------------------------------
        | STAFF REGISTRATION
        |--------------------------------------------------------------------------
        */

        Route::get('/register', [AuthController::class, 'register'])
            ->name('register');

        Route::post('/register', [AuthController::class, 'store'])
            ->name('register.store');


        /*
        |--------------------------------------------------------------------------
        | INGREDIENT CRUD
        |--------------------------------------------------------------------------
        */

        Route::prefix('ingredients')
            ->name('ingredients.')
            ->group(function () {

                // Form tambah bahan baku
                Route::get('/create', [IngredientController::class, 'create'])
                    ->name('create');

                // Simpan bahan baku
                Route::post('/', [IngredientController::class, 'store'])
                    ->name('store');

                // Form edit bahan baku
                Route::get('/{ingredient}/edit', [IngredientController::class, 'edit'])
                    ->name('edit');

                // Update bahan baku
                Route::put('/{ingredient}', [IngredientController::class, 'update'])
                    ->name('update');

                // Hapus bahan baku
                Route::delete('/{ingredient}', [IngredientController::class, 'destroy'])
                    ->name('destroy');

            });


        /*
        |--------------------------------------------------------------------------
        | RECIPE MANAGEMENT
        |--------------------------------------------------------------------------
        | OWNER ONLY
        */

        Route::prefix('recipes')
            ->name('recipes.')
            ->group(function () {

                // Daftar resep
                Route::get('/', [RecipeController::class, 'index'])
                    ->name('index');

                // Form edit resep
                Route::get('/{product}/edit', [RecipeController::class, 'edit'])
                    ->name('edit');

                // Update resep
                Route::put('/{product}', [RecipeController::class, 'update'])
                    ->name('update');

            });


        /*
        |--------------------------------------------------------------------------
        | PRODUCT MANAGEMENT
        |--------------------------------------------------------------------------
        | OWNER ONLY
        |--------------------------------------------------------------------------
        | Fitur:
        | - Daftar dan pencarian produk
        | - Tambah produk
        | - Edit produk
        | - Upload dan ganti foto produk
        | - Aktifkan / nonaktifkan produk
        | - Hapus produk yang aman untuk dihapus
        */

        Route::resource('products', ProductController::class)
            ->except(['show']);

    });

});
