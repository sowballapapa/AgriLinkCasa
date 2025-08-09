<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\public\database\factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'firstname',
        'lastname',
        'address',
        'phone',
        'city',
        'country',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function user_type(): BelongsTo
    {
        return $this->belongsTo(UserType::class);
    }

    public function producers(): HasMany
    {
        return $this->hasMany(Producer::class);
    }

    public function buyers(): HasMany
    {
        return $this->hasMany(Buyer::class);
    }

    public function rating_products() : BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'rating_products', 'user_id', 'product_id');
    }

    public function favorite_products() :BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'favorite_products', 'user_id', 'product_id');
    }

    public function favorite_buyers() : BelongsToMany
    {
        return $this->belongsToMany(Buyer::class, 'favorite_buyers', 'user_id', 'buyer_id');
    }

    public function rating_buyers() : BelongsToMany
    {
        return $this->belongsToMany(Buyer::class, 'rating_buyers', 'user_id', 'buyer_id');

    }

    public function favorite_producers() : BelongsToMany
    {
        return $this->belongsToMany(Producer::class, 'favorite_producers', 'user_id', 'producer_id');

    }

    public function rating_producers() : BelongsToMany
    {
        return $this->belongsToMany(Producer::class, 'rating_producers', 'user_id', 'producer_id');
    }


}
