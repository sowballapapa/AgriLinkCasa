<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Producer extends Model
{
    /** @use HasFactory<\public\database\factories\ProducerFactory> */
    use HasFactory;

    protected $fillable = [
        'buyer_title',
        'buyer_description',
        'buyer_address',
        'producer_city',
        'producer_country',
        'producer_main_products',
        'producer_farm_size',
        'producer_certifications',
        'producer_storage_capacity',
    ];

    public function producerType() : BelongsTo
    {
        return $this->belongsTo(ProducerType::class);
    }

    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
