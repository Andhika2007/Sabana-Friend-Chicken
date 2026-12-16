<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            if (!Schema::hasColumn('payments', 'midtrans_order_id')) {
                $table->string('midtrans_order_id', 50)->nullable()->unique();
            }
            if (!Schema::hasColumn('payments', 'midtrans_snap_token')) {
                $table->string('midtrans_snap_token', 255)->nullable();
            }
            if (!Schema::hasColumn('payments', 'midtrans_redirect_url')) {
                $table->text('midtrans_redirect_url')->nullable();
            }
            if (!Schema::hasColumn('payments', 'midtrans_transaction_id')) {
                $table->string('midtrans_transaction_id', 100)->nullable();
            }
        });
        // MySQL: pastikan nilai 'midtrans' diterima walaupun kolom lama berupa ENUM.
        // Lakukan backup dahulu karena ini mengubah tipe kolom payment_method ke VARCHAR.
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE `payments` MODIFY COLUMN `payment_method` VARCHAR(32) NOT NULL');
        }
    }

    public function down(): void
    {
        // Tidak menghapus kolom otomatis agar riwayat pembayaran tidak hilang.
    }
};
