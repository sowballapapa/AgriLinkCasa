<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderStatus extends Model
{
    /** @use HasFactory<\public\database\factories\OrderStatusFactory> */
    use HasFactory;

    protected $fillable = [
        'order_status_title',
        'order_status_description',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
