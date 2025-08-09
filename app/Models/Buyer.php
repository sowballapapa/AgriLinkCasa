<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Buyer extends Model
{
    /** @use HasFactory<\public\database\factories\BuyerFactory> */
    use HasFactory;

    protected $fillable = [
        'buyer_title',
        'buyer_description',
        'buyer_address',
        'buyer_city',
        'buyer_country'
    ];

    public function buyerType(): BelongsTo
    {
        return $this->belongsTo(BuyerType::class);
    }

    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
