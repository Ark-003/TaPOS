<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RatePlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'workspace_type_id',
        'name',
        'billing_type',            // hourly, day_pass, room_package, graveyard
        'customer_category',       // walk-in, member, any
        'person_category',         // student, non-student, any
        'base_hours',
        'base_price',
        'additional_hour_price',
        'min_people',
        'max_people',
        'extra_person_rate_percent',
        'wifi_voucher',
        'wifi_voucher_count',
        'wifi_minutes_per_voucher',
        'unlimited_wifi',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'base_hours'                 => 'integer',
        'base_price'                 => 'decimal:2',
        'additional_hour_price'      => 'decimal:2',
        'min_people'                 => 'integer',
        'max_people'                 => 'integer',
        'extra_person_rate_percent'  => 'decimal:2',
        'wifi_voucher'               => 'boolean',
        'wifi_voucher_count'         => 'integer',
        'wifi_minutes_per_voucher'   => 'integer',
        'unlimited_wifi'             => 'boolean',
        'is_active'                  => 'boolean',
    ];

    public function workspaceType()
    {
        return $this->belongsTo(WorkspaceType::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
