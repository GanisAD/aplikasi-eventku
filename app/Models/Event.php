<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'location',
        'event_date',
        'start_time',
        'status',
        'attendance_code',
        'is_active',
        'checkin_token',
        'is_checkin_open',
    ];

    protected static function booted(): void
    {
        static::saving(function (Event $event) {
            if (blank($event->attendance_code)) {
                $event->attendance_code = $event->generateAttendanceCode();
            } else {
                $event->attendance_code = Str::upper(trim($event->attendance_code));
            }
        });
    }

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'is_active' => 'boolean',
            'is_checkin_open' => 'boolean',
        ];
    }

    public function generateAttendanceCode(): string
    {
        do {
            $code = Str::upper(Str::random(8));
        } while (static::where('attendance_code', $code)->exists());

        return $code;
    }

    public function ensureCheckinToken(): string
    {
        if (! empty($this->checkin_token)) {
            return $this->checkin_token;
        }

        do {
            $token = Str::upper(Str::random(6));
        } while (static::where('checkin_token', $token)->exists());

        $this->checkin_token = $token;
        $this->save();

        return $token;
    }

    public function committees(): BelongsToMany
    {
        return $this->belongsToMany(Committee::class, 'attendances')
            ->withPivot(['id', 'status', 'notes', 'checked_in_at'])
            ->withTimestamps();
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }
}
