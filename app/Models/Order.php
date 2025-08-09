<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    /** @use HasFactory<\public\database\factories\OrderFactory> */
    use HasFactory;
    protected $fillable = [
        'order_number',
        'order_date',
        'order_status_id',
        'buyer_id',
        'buyer_type_id',
        'call_of_tenders_id',
        'call_of_tenders_status_id',
    ];

    public function orderStatus()
    {
        return $this->belongsTo(OrderStatus::class);
    }

    public function buyer()
    {
        return $this->belongsTo(Buyer::class);
    }
    public function buyerType()
    {
        return $this->belongsTo(BuyerType::class);
    }
    public function callOfTender()
    {
        return $this->belongsToMany(CallOfTenders::class, 'orders_call_of_tenders', 'order_id', 'call_of_tenders_id');
    }
}
