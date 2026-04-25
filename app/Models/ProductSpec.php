<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductSpec extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'product_id',
        'key',
        'value'
    ];

    protected $casts = [
        'product_id' => 'integer',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Normalize key
    public function setKeyAttribute($value)
    {
        $this->attributes['key'] = strtolower(trim($value));
    }
}
