<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductImage extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'product_id',
        'variant_id',
        'image_path'
    ];

    protected $casts = [
        'product_id' => 'integer',
        'variant_id' => 'integer',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }

    // FIXED ACCESSOR
    public function getUrlAttribute()
    {
        return $this->image_path
            ? asset('storage/' . $this->image_path)
            : null;
    }

    public function scopeForProduct($query)
    {
        return $query->whereNull('variant_id');
    }

    public function scopeForVariant($query)
    {
        return $query->whereNotNull('variant_id');
    }
}
