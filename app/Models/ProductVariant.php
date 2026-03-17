<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'sku',
        'name',
        'description',
        'unity_code',
        'unity_name',
        'cost',
        'price',
        'min_stock',
        'max_stock',
        'barcode',
        'status',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
