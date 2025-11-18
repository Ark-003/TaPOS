<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MemberWalletTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'order_id',
        'type',
        'amount',
        'direction',
        'balance_before',
        'balance_after',
        'remarks',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'balance_before' => 'decimal:2',
        'balance_after' => 'decimal:2',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
