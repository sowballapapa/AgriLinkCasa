<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BuyerType extends Model
{
    use HasFactory;

    protected $fillable = [
        'buyer_type_name',
        'buyer_type_description'
        ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

}
