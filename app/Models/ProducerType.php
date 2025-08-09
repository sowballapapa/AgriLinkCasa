<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProducerType extends Model
{
    /** @use HasFactory<\public\database\factories\ProducerTypeFactory> */
    use HasFactory;

    protected $fillable = [
        'producer_type_title',
        'producer_type_description',
    ];

    public function producers(): HasMany
    {
        return $this->hasMany(Producer::class);
    }
}
