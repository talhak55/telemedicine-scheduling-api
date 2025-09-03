<?php

namespace App\Services;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\TimeSlot;
use Carbon\CarbonImmutable;
use Illuminate\Database\DatabaseManager as DB;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;

class AppointmentService
{
    public function __construct(private DB $db) {}

    /**
     * Bucht einen Termin, wenn ein passender freier Slot existiert.
     * - Sucht (und sperrt) passenden Slot via FOR UPDATE
     * - Markiert Slot als belegt
     * - Legt Appointment an
     */
    public function book(string $doctorId, string $patientName, string $patientEmail, string $dateTimeIso): Appointment
    {
        $dateTime = CarbonImmutable::parse($dateTimeIso)->utc();

        return $this->db->connection()->transaction(function () use ($doctorId, $patientName, $patientEmail, $dateTime) {

            $slot = TimeSlot::query()
                ->where('doctor_id', $doctorId)
                ->where('is_available', true)
                ->where('start_time', '<=', $dateTime)
                ->where('end_time', '>', $dateTime)
                ->lockForUpdate()
                ->first();

            if (! $slot) {
                throw ValidationException::withMessages([
                    'date_time' => [__('timeslot.no_available_timeslot')],
                ]);
            }

            // Slot blockieren
            $slot->is_available = false;
            $slot->save();

            // Termin anlegen
            $appt = Appointment::create([
                'doctor_id'     => $doctorId,
                'patient_name'  => $patientName,
                'patient_email' => $patientEmail,
                'date_time'     => $dateTime,
                'status'        => AppointmentStatus::BOOKED,
            ]);

            return $appt->load('doctor:id,name,specialization_id');
        });
    }

    /** Holt einen Termin oder wirft 404 */
    public function show(string $id): Appointment
    {
        return Appointment::with('doctor:id,name,specialization_id')->findOrFail($id);
    }

    /**
     * Storniert einen Termin und gibt den Slot wieder frei (falls gefunden).
     * Idempotent: Bei mehrfacher Stornierung bleibt Zustand 'canceled'.
     */
    public function cancel(string $id): Appointment
    {
        return $this->db->connection()->transaction(function () use ($id) {
            /** @var Appointment $appt */
            $appt = Appointment::query()->lockForUpdate()->find($id);

            if (! $appt) {
                throw (new ModelNotFoundException())->setModel(Appointment::class, [$id]);
            }

            // Bereits storniert? => direkt zurück
            if ($appt->status === AppointmentStatus::CANCELLED) {
                return $appt;
            }

            // passenden Slot suchen und freigeben
            $slot = TimeSlot::query()
                ->where('doctor_id', $appt->doctor_id)
                ->where('start_time', '<=', $appt->date_time)
                ->where('end_time', '>', $appt->date_time)
                ->lockForUpdate()
                ->first();

            if ($slot && $slot->is_available === false) {
                $slot->is_available = true;
                $slot->save();
            }

            $appt->status = AppointmentStatus::CANCELLED;
            $appt->save();

            return $appt;
        });
    }
}
