<?php

namespace App\Models;

use App\Trait\UUID;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TimeSlot extends Model
{
    use HasFactory, UUID;

    protected $fillable = [
        'doctor_id',
        'start_time',
        'end_time',
        'is_available',
    ];

    protected $casts = [
        'start_time'   => 'datetime',
        'end_time'     => 'datetime',
        'is_available' => 'boolean',
    ];

    /** @return BelongsTo<Doctor,TimeSlot> */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    /** Nur verfügbare Slots */
    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('is_available', true);
    }

    /** Für bestimmten Arzt */
    public function scopeForDoctor(Builder $query, int $doctorId): Builder
    {
        return $query->where('doctor_id', $doctorId);
    }

    /** Für ein bestimmtes Datum (YYYY-MM-DD) */
    public function scopeOnDate(Builder $query, string $date): Builder
    {
        // filtert, wenn start_time innerhalb des Datums liegt
        return $query->whereDate('start_time', $date);
    }

    /** Hilfsfunktion: überschneidet sich dieser Slot mit einem Zeitraum? */
    public function overlaps(CarbonInterface $start, CarbonInterface $end): bool
    {
        return $this->start_time < $end && $this->end_time > $start;
    }
}
