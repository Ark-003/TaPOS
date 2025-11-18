<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WifiToken extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'member_id',
        'order_id',
        'seat_allocation_id',
        'service_type',
        'token_code',
        'qr_code_data',
        'generated_for_date',
        'duration_minutes',
        'time_remaining_minutes',
        'status',
        'activated_at',
        'expires_at',
    ];

    protected $casts = [
        'generated_for_date' => 'date',
        'duration_minutes' => 'integer',
        'time_remaining_minutes' => 'integer',
        'activated_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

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

    public function seatAllocation()
    {
        return $this->belongsTo(SeatAllocation::class);
    }

    public function sessions()
    {
        return $this->hasMany(WifiSession::class);
    }
}
