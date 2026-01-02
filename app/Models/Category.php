<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory,SoftDeletes;

    protected $table = 'categories';
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'slug',
        'name',
        'description',
        'image',
        'created_at',
        'updated_at',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class,'category_id','id');
    }

    protected static function booted()
    {
        static::deleting(function ($product) {
            $product->products()->delete();
        });
    }

    function getCategoryImgAttribute($image)
    {
        $outputImage = asset('assets/admin/images/no_image.jpeg');

        if ($image && $image != null && $image != '') {
            if (file_exists(public_path(CATEGORY_IMAGE_PATH) . $image)) {
                $outputImage = asset(CATEGORY_IMAGE_PATH . $image);
            }
        }

        return $outputImage;
    }

}
