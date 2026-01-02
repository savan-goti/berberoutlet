<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory,SoftDeletes;

    protected $table = 'products';
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'sku',
        'price',
        'discount',
        'created_at',
        'updated_at',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class,'category_id','id');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class, 'product_id', 'id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class, 'product_id', 'id');
    }

    protected static function booted()
    {
        static::deleting(function ($product) {
            $product->variants()->delete();
            $product->images()->delete();
        });
    }


    function getProductImgAttribute($image)
    {
        $outputImage = asset('assets/admin/images/no_image.jpeg');

        if ($image && $image != null && $image != '') {
            if (file_exists(public_path(PRODUCT_IMAGE_PATH) . $image)) {
                $outputImage = asset(PRODUCT_IMAGE_PATH . $image);
            }
        }

        return $outputImage;
    }

}
