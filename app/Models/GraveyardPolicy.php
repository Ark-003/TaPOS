<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GraveyardPolicy extends Model
{
    use HasFactory;

    protected $fillable = [
        'is_enabled',
        'start_time',
        'end_time',
        'min_people',
        'booking_lead_days',
        'notes',
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
        'min_people' => 'integer',
        'booking_lead_days' => 'integer',
    ];
}
