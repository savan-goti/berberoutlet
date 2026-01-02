<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductVariant extends Model
{
    use HasFactory,SoftDeletes;

    protected $table = 'product_variants';
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'product_id',
        'color',
        'is_tassels',
        'is_pile',
        'weave',
        'weight',
        'material',
        'lead_time',
        'price',
        'is_stock',
        'stock',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class,'product_id','id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class, 'variant_id', 'id');
    }

    protected static function booted()
    {
        static::deleting(function ($product) {
            $product->images()->delete();
        });
    }
}
