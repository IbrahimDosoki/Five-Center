<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'capacity',
    ];

    public function scheduleSlots(): HasMany
    {
        return $this->hasMany(ScheduleSlot::class, 'room_id');
    }

    public function lectures(): HasMany
    {
        return $this->hasMany(Lecture::class, 'room_id');
    }
}
