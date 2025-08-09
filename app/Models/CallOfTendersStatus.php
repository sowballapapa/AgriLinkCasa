<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CallOfTendersStatus extends Model
{
    /** @use HasFactory<\public\database\factories\CallOfTendersStatusFactory> */
    use HasFactory;

    protected $fillable = [
        'call_of_tender_title',
        'call_of_tender_description'
    ];

    public function callOfTenders()
    {
        return $this->hasMany(CallOfTenders::class);
    }

}
