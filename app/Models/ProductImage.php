<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductImage extends Model
{
    use HasFactory,SoftDeletes;

    protected $table = 'product_images';
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'product_id',
        'variant_id',
        'image_name',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class,'product_id','id');
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class,'variant_id','id');
    }
}
