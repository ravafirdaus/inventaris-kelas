<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClassSchedule extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'day_of_week',
        'start_time',
        'end_time',
        'room_name',
        'class_name',
        'subject_name',
        'lecturer_name',
        'lecturer_status',
    ];

    /**
     * Peminjaman yang terkait dengan jadwal ini.
     */
    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class, 'schedule_id');
    }
}
