<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            if (!Schema::hasColumn('payments', 'payment_status')) {
                $table->string('payment_status', 20)->default('paid');
            }
            if (!Schema::hasColumn('payments', 'qr_token')) {
                $table->string('qr_token', 64)->nullable()->unique();
            }
            if (!Schema::hasColumn('payments', 'qr_expires_at')) {
                $table->dateTime('qr_expires_at')->nullable();
            }
        });
    }
    public function down(): void
    {
        // Sengaja tidak menghapus kolom: kolom mungkin sudah ada sebelum migrasi ini.
        // Hapus hanya secara manual setelah memverifikasi data dan riwayat migrasi.
    }
};
