<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Entity extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'parent_id',
        'email',
        'phone',
        'address',
        'city',
        'state',
        'country',
        'logo',
        'status',
    ];

    /**
     * Get the parent entity.
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Entity::class, 'parent_id');
    }

    /**
     * Get the child entities.
     */
    public function children(): HasMany
    {
        return $this->hasMany(Entity::class, 'parent_id');
    }

    /**
     * Get the primary admin user associated with this entity.
     */
    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'entity_id');
    }

    /**
     * Get all users that belong to this entity.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'entity_id');
    }

    // --- Relationships to other HR tables ---

    public function departments(): HasMany
    {
        return $this->hasMany(Department::class, 'entity_id');
    }

    public function leaveTypes(): HasMany
    {
        return $this->hasMany(LeaveType::class, 'entity_id');
    }

    public function shiftTypes(): HasMany
    {
        return $this->hasMany(ShiftType::class, 'entity_id');
    }

    public function holidayLists(): HasMany
    {
        return $this->hasMany(HolidayList::class, 'entity_id');
    }

    public function workLocations(): HasMany
    {
        return $this->hasMany(WorkLocation::class, 'entity_id');
    }

    public function salaryComponents(): HasMany
    {
        return $this->hasMany(SalaryComponent::class, 'entity_id');
    }
}