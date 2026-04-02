<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TimetableEntry extends Model
{
    use HasFactory;

    
    protected $fillable = [
        'course_id',
        'group_id',
        'day_of_week',
        'entry_date',
        'start_time',
        'end_time',
        'room',
        'is_online',
    ];

    
    protected function casts(): array
    {
        return [
            'entry_date' => 'date',
            'is_online' => 'boolean',
        ];
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
