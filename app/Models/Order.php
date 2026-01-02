<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory,SoftDeletes;

    protected $table = 'orders';
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'companyName',
        'country',
        'houseNo',
        'address',
        'city',
        'postcode',
        'phone',
        'email',
        'subscribe',
        'orderNotes',
        'productVariants',
        'quantity',
        'price',
        'discountCode',
        'tc',
        'date',
        'deliveryDate',
        'status',
        'paymentStatus',
        'payment_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class,'user_id','id');
    }

    public function variant($conditions = [])
    {
        return ProductVariant::select(['product_variants.color','product_variants.price','products.id as product_id','products.slug','products.name','products.sku','product_images.image_name'])
            ->leftJoin('products', 'products.id', '=', 'product_variants.product_id')
            ->leftJoin('product_images', 'product_images.variant_id', '=', 'product_variants.id')
            ->where('product_variants.id','=',$conditions['id'])
            ->groupBy('product_variants.id')
            ->first();
    }
}
