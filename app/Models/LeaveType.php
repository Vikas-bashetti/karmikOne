<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveType extends Model
{
    use HasFactory;

    protected $fillable = [
        'entity_id',
        'name',
        'description',
        'max_leaves_per_year',
        'carry_forward_monthly',
        'carry_forward_yearly',
        'requires_approval',
        'status',
    ];

    protected $casts = [
        'carry_forward_monthly' => 'boolean',
        'carry_forward_yearly' => 'boolean',
        'requires_approval' => 'boolean',
    ];

    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class, 'entity_id');
    }
}