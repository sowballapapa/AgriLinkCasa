<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserType extends Model
{
    /** @use HasFactory<\public\database\factories\UserTypeFactory> */
    use HasFactory;

    protected $fillable = [
        'user_type_title',
        'user_type_description',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
