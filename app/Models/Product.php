<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'product_name',
        'price',
        'description',
        'image',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Relasi dengan kategori
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi dengan resep
    public function recipes(): HasMany
    {
        return $this->hasMany(Recipe::class, 'product_id');
    }

    // Relasi dengan stok produk jadi
    public function finishedStock(): HasOne
    {
        return $this->hasOne(ProductStock::class, 'product_id');
    }
}
