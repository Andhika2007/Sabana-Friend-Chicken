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
use App\Http\Controllers\CashCheckoutController;
use App\Http\Controllers\QrDemoController;
use App\Http\Controllers\SalesHistoryController;
use App\Http\Controllers\MidtransSandboxController;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\SalesHistoryExportController;
use App\Models\Category;


Route::get('/test-midtrans-connection', function () {
    try {
        $response = Http::timeout(30)
            ->get('https://app.sandbox.midtrans.com');

        return response()->json([
            'success' => true,
            'status' => $response->status(),
            'message' => 'Koneksi berhasil.',
        ]);
    } catch (\Throwable $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
        ], 500);
    }
});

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

Route::get('/', function () {
    $categories = Category::with('products')->get();

    return view('home', compact('categories'));
})->name('home');

Route::get('/menu', [MenuController::class, 'index'])
    ->name('menu');
    
Route::get('/kemitraan', function () {
    return view('kemitraan');
})->name('kemitraan');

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


// Halaman konfirmasi simulasi QR
Route::get('/pos/qr/scan/{token}', [
    QrDemoController::class,
    'scan'
])
    ->where('token', '[a-f0-9]{64}')
    ->name('pos.qr.scan');

// Proses konfirmasi QR Demo
Route::post('/pos/qr/scan/{token}/confirm', [
    QrDemoController::class,
    'confirm'
])
    ->where('token', '[a-f0-9]{64}')
    ->middleware('throttle:10,1')
    ->name('pos.qr.confirm');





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


        Route::post('/pos/midtrans', [
            MidtransSandboxController::class,
            'store'
        ])->name('pos.midtrans.store');

        Route::get('/pos/midtrans/{transaction}', [
            MidtransSandboxController::class,
            'show'
        ])
            ->whereNumber('transaction')
            ->name('pos.midtrans.show');

        Route::post(
            '/pos/midtrans/{transaction}/cancel',
            [MidtransSandboxController::class, 'cancel']
        )->name('pos.midtrans.cancel');

        Route::post('/pos/midtrans/{transaction}/check', [
            MidtransSandboxController::class,
            'check'
        ])
            ->whereNumber('transaction')
            ->middleware('throttle:10,1')
            ->name('pos.midtrans.check');




        /*
        |--------------------------------------------------------------------------
        | POS TAHAP 3 - QR DEMO & RIWAYAT
        |--------------------------------------------------------------------------
        */

        // Membuat pembayaran QR Demo
        Route::post('/pos/qr', [
            QrDemoController::class,
            'store'
        ])->name('pos.qr.store');

        // Menampilkan QR di halaman kasir
        Route::get('/pos/qr/pending/{transaction}', [
            QrDemoController::class,
            'pending'
        ])
            ->whereNumber('transaction')
            ->name('pos.qr.pending');

        // Riwayat transaksi
        Route::get('/pos/history', [
            SalesHistoryController::class,
            'index'
        ])->name('pos.history');

        // Dashboard pemantauan penjualan (owner dan staff).
        Route::get('/pos/data-penjualan', [
            SalesHistoryController::class,
            'salesData'
        ])->name('pos.sales-data');

        // Download laporan penjualan Excel
        Route::get('/pos/history/export', [
            SalesHistoryExportController::class,
            'export'
        ])->name('pos.history.export');

        Route::get('pos/history/export/pdf', [
            SalesHistoryExportController::class,
            'exportPdf'
        ])->name('pos.history.export.pdf');




        /*
        |--------------------------------------------------------------------------
        | POS TAHAP 2 - PEMBAYARAN CASH
        |--------------------------------------------------------------------------
        | OWNER & STAFF
        */

        // Proses pembayaran tunai
        Route::post('/pos/cash', [
            CashCheckoutController::class,
            'store'
        ])->name('pos.cash.store');

        // Tampilkan struk pembayaran
        Route::get('/pos/receipt/{transaction}', [
            CashCheckoutController::class,
            'receipt'
        ])
            ->whereNumber('transaction')
            ->name('pos.receipt');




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

        Route::middleware(['auth', 'role:owner'])->group(function () {

        // Daftar resep
        Route::get('/recipes', [RecipeController::class, 'index'])
            ->name('recipes.index');

        // Tambah resep
        Route::get('/recipes/create', [RecipeController::class, 'create'])
            ->name('recipes.create');

        // Simpan pilihan produk
        Route::post('/recipes', [RecipeController::class, 'store'])
            ->name('recipes.store');

        // Edit resep
        Route::get('/recipes/{product}/edit', [RecipeController::class, 'edit'])
            ->name('recipes.edit');

        // Update komposisi
        Route::put('/recipes/{product}', [RecipeController::class, 'update'])
            ->name('recipes.update');

        // Hapus resep
        Route::delete('/recipes/{product}', [RecipeController::class, 'destroy'])
            ->name('recipes.destroy');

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

Route::post('/midtrans/sandbox/notification', [
    MidtransSandboxController::class,
    'notification'
])->name('midtrans.sandbox.notification');
