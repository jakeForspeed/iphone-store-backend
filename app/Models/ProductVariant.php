<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductVariant extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'product_id',
        'sku',
        'price',
        'stock',
        'color',
        'storage',
        'image',
        'is_default'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
        'storage' => 'integer',
        'is_default' => 'boolean',
    ];

    // Relationships
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class, 'variant_id')->latest();
    }



    // Accessors
    public function getStorageLabelAttribute()
    {
        return $this->storage ? $this->storage . 'GB' : null;
    }

    public function getIsInStockAttribute()
    {
        return $this->stock > 0;
    }

    public function getFormattedPriceAttribute()
    {
        return number_format($this->price, 2);
    }

    // Scopes
    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }
}
