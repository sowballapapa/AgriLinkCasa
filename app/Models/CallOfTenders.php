<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CallOfTenders extends Model
{
    /** @use HasFactory<\public\database\factories\CallOfTendersFactory> */
    use HasFactory;

    protected $fillable = [
        'call_of_tender_status_title',
        'call_of_tender_status_description',
        'product_category',
        'quantity_required',
        'quantity_unit',
        'budget_max',
        'deadline_date',
    ];

    public function callOfTendersStatus()
    {
        return $this->belongsTo(CallOfTendersStatus::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
