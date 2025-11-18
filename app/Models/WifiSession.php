<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WifiSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'member_id',
        'wifi_token_id',
        'seat_allocation_id',
        'service_type',
        'allowed_minutes',
        'used_minutes',
        'remaining_minutes',
        'ip_address',
        'started_at',
        'ended_at',
        'status',
    ];

    protected $casts = [
        'allowed_minutes' => 'integer',
        'used_minutes' => 'integer',
        'remaining_minutes' => 'integer',
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function token()
    {
        return $this->belongsTo(WifiToken::class, 'wifi_token_id');
    }

    public function seatAllocation()
    {
        return $this->belongsTo(SeatAllocation::class);
    }
}
