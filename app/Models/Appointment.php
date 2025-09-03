<?php

namespace App\Models;

use App\Enums\AppointmentStatus;
use App\Trait\UUID;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    use HasFactory, UUID;

    protected $fillable = [
        'doctor_id',
        'patient_name',
        'patient_email',
        'date_time',
        'status',
    ];

    protected $casts = [
        'date_time' => 'datetime',
        'status' => AppointmentStatus::class,
    ];

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function scopeForDoctor(Builder $query, int $doctorId): Builder
    {
        return $query->where('doctor_id', $doctorId);
    }

    /** Termine an einem Datum (YYYY-MM-DD) */
    public function scopeOnDate(Builder $query, string $date): Builder
    {
        return $query->whereDate('date_time', $date);
    }

    /** Zukünftige Termine */
    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('date_time', '>=', now())->orderBy('date_time');
    }

    /** Nach Status filtern */
    public function scopeStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    /** Business-Helper: Termin stornieren */
    public function cancel(): void
    {
        $this->status = AppointmentStatus::CANCELLED;
        $this->save();
    }
}
