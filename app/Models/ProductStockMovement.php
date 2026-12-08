<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductStockMovement extends Model
{
    protected $fillable = [
        'product_id', 'user_id', 'production_batch_id', 'transaction_id',
        'movement_type', 'quantity', 'stock_before', 'stock_after', 'description',
    ];

    public function product(): BelongsTo { return $this->belongsTo(Product::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function productionBatch(): BelongsTo { return $this->belongsTo(ProductionBatch::class); }
}
