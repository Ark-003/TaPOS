<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'member_id',
        'order_type',
        'order_source',
        'person_category',
        'subtotal',
        'tax',
        'discount',
        'total',
        'payment_type',
        'payment_status',
        'paid_at',
        'handled_by_user_id',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    // Relationships
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function handledBy()
    {
        return $this->belongsTo(User::class, 'handled_by_user_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments()
    {
        return $this->hasMany(OrderPayment::class);
    }

    public function walletTransactions()
    {
        return $this->hasMany(MemberWalletTransaction::class);
    }

    public function loyaltyTransactions()
    {
        return $this->hasMany(MemberLoyaltyTransaction::class);
    }
}
