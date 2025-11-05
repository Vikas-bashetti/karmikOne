<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HolidayList extends Model
{
    use HasFactory;

    protected $table = 'holiday_list'; // Specify table name as it's not standard plural

    protected $fillable = [
        'entity_id',
        'holiday_date',
        'name',
        'description',
        'status',
    ];

    protected $casts = [
        'holiday_date' => 'date',
    ];

    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class, 'entity_id');
    }
}