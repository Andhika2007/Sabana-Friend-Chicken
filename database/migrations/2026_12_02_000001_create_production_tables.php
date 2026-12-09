<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('production_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('product_name', 100);
            $table->unsignedInteger('quantity');
            $table->string('notes', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('production_batch_ingredients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('production_batch_id')->constrained('production_batches')->cascadeOnDelete();
            $table->foreignId('ingredient_id')->constrained('ingredients')->restrictOnDelete();
            $table->string('ingredient_name', 100);
            $table->string('unit', 30);
            $table->decimal('quantity_per_product', 12, 3);
            $table->decimal('total_used', 12, 3);
            $table->timestamps();
        });

        Schema::table('stock_movements', function (Blueprint $table) {
            $table->foreignId('production_batch_id')->nullable()
                ->constrained('production_batches')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('stock_movements', function (Blueprint $table) {
            $table->dropConstrainedForeignId('production_batch_id');
        });
        Schema::dropIfExists('production_batch_ingredients');
        Schema::dropIfExists('production_batches');
    }
};
