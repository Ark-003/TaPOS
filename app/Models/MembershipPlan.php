<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MembershipPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'fee',
        'validity_days',
        'description',
    ];

    protected $casts = [
        'fee' => 'decimal:2',
        'validity_days' => 'integer',
    ];

    // Relationships
    public function members()
    {
        return $this->hasMany(Member::class);
    }
}
