<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Holiday extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'type',
        'description',
        'is_recurring',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_recurring' => 'boolean',
    ];

    /**
     * Check if a given date is a holiday
     */
    public static function isHoliday($date): ?Holiday
    {
        $date = Carbon::parse($date);

        // Check if it's a weekend (Saturday or Sunday)
        if ($date->isWeekend()) {
            $holiday = new self();
            $holiday->name = $date->isSaturday() ? 'Hari Sabtu' : 'Hari Minggu';
            $holiday->type = 'national';
            $holiday->start_date = $date;
            $holiday->end_date = $date;
            return $holiday;
        }

        // Check custom holidays
        return self::where('start_date', '<=', $date)
            ->where('end_date', '>=', $date)
            ->first();
    }

    /**
     * Get all holidays for a date range
     */
    public static function getHolidaysInRange($startDate, $endDate)
    {
        return self::where(function ($query) use ($startDate, $endDate) {
            $query->whereBetween('start_date', [$startDate, $endDate])
                ->orWhereBetween('end_date', [$startDate, $endDate])
                ->orWhere(function ($q) use ($startDate, $endDate) {
                    $q->where('start_date', '<=', $startDate)
                        ->where('end_date', '>=', $endDate);
                });
        })->get();
    }

    /**
     * Get type label in Indonesian
     */
    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'national' => 'Hari Libur Nasional',
            'company' => 'Libur Perusahaan',
            'collective_leave' => 'Cuti Bersama',
            default => 'Libur',
        };
    }

    /**
     * Get duration in days
     */
    public function getDurationAttribute(): int
    {
        return $this->start_date->diffInDays($this->end_date) + 1;
    }
}
