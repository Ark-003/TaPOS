<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'category',
        'member_id',
        'name',
        'service_type',
        'visit_type',
        'party_size',
        'person_category',
        'contact_phone',
        'contact_email',
    ];

    protected $casts = [
        'party_size' => 'integer',
    ];

    // Relationships
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function wifiTokens()
    {
        return $this->hasMany(WifiToken::class);
    }

    public function wifiSessions()
    {
        return $this->hasMany(WifiSession::class);
    }

    public function seatAllocations()
    {
        return $this->hasMany(SeatAllocation::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
