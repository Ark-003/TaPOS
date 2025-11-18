<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SeatAllocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'seat_id',
        'customer_id',
        'member_id',
        'order_id',
        'booking_id',
        'workspace_type_id',
        'start_time',
        'end_time',
        'booked_duration_minutes',
        'actual_duration_minutes',
        'time_remaining_minutes',
        'source',
        'status',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'booked_duration_minutes' => 'integer',
        'actual_duration_minutes' => 'integer',
        'time_remaining_minutes' => 'integer',
    ];

    public function seat()
    {
        return $this->belongsTo(Seat::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function workspaceType()
    {
        return $this->belongsTo(WorkspaceType::class, 'workspace_type_id');
    }

    public function wifiTokens()
    {
        return $this->hasMany(WifiToken::class);
    }

    public function wifiSessions()
    {
        return $this->hasMany(WifiSession::class);
    }
}
