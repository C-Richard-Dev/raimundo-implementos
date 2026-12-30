<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use App\Enums\Products\ProductStatus;
use App\Models\Category;

#[Fillable(['name', 'description', 'price', 'stock', 'image_url', 'is_active', 'status', 'category_id'])]
class Product extends Model
{
    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
        'is_active' => 'boolean',
        'status' => ProductStatus::class,
    ];

    public function category(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // preço formatado para R$ (Real Brasileiro)
    public function priceFormatted(): string
    {
        return number_format($this->price, 2, ',', '.');
    }
}
