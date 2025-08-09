<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    /** @use HasFactory<\public\database\factories\ProductFactory> */
    use HasFactory;

    protected $fillable = [
        'product_title',
        'product_description',
        'product_variety',
        'product_image',
        'product_quantity_available',
        'product_quantity_unit',
        'product_quantity_price_per_unit',
        'product_harvest_date',
        'product_expiration_date',
        'product_gps_latitude',
        'product_gps_longitude',

    ];

    public function producer() : BelongsTo
    {
        return $this->belongsTo(Producer::class);
    }

    public function category() : BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function favorite_products() : BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorite_products', 'product_id', 'user_id');
    }

    public function rating_products() : BelongsToMany
    {
        return $this->belongsToMany(User::class, 'rating_products', 'product_id', 'user_id');
    }
}
