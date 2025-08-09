<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    /** @use HasFactory<\public\database\factories\CategoryFactory> */
    use HasFactory;

    protected $fillable = [
        'category_title',
        'category_description',
        'category_image',
    ];

    public function products() : HasMany
    {
        return $this->hasMany(Product::class);

    }

    public function callOfTenders() : HasMany
    {
        return $this->hasMany(CallOfTenders::class);
    }


}
