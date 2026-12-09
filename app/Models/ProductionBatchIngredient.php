<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductionBatchIngredient extends Model
{
    protected $fillable = [
        'production_batch_id', 'ingredient_id', 'ingredient_name', 'unit',
        'quantity_per_product', 'total_used',
    ];

    public function batch(): BelongsTo { return $this->belongsTo(ProductionBatch::class, 'production_batch_id'); }
    public function ingredient(): BelongsTo { return $this->belongsTo(Ingredient::class); }
}
