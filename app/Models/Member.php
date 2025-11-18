<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'membership_plan_id',
        'membership_number',
        'nickname',
        'full_name',
        'email',
        'phone',
        'is_student',
        'membership_fee',
        'membership_balance',
        'membership_status',
        'membership_started_at',
        'membership_expires_at',
        'user_id',
    ];

    protected $casts = [
        'is_student' => 'boolean',
        'membership_fee' => 'decimal:2',
        'membership_balance' => 'decimal:2',
        'membership_started_at' => 'datetime',
        'membership_expires_at' => 'datetime',
    ];

    // Relationships
    public function plan()
    {
        return $this->belongsTo(MembershipPlan::class, 'membership_plan_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function customers()
    {
        return $this->hasMany(Customer::class);
    }

    public function walletTransactions()
    {
        return $this->hasMany(MemberWalletTransaction::class);
    }

    public function loyaltyTransactions()
    {
        return $this->hasMany(MemberLoyaltyTransaction::class);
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
}
