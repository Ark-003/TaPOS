<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WorkspaceType extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'description',
        'is_private',
        'default_capacity',
    ];

    protected $casts = [
        'is_private' => 'boolean',
        'default_capacity' => 'integer',
    ];

    public function workspaces()
    {
        return $this->hasMany(Workspace::class);
    }

    public function seatAllocations()
    {
        return $this->hasMany(SeatAllocation::class);
    }
}
