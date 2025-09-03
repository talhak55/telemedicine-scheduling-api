<?php

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Specialization;
use App\Models\TimeSlot;
use App\Services\AppointmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

uses(RefreshDatabase::class);

function mkDoctor(): Doctor {
    $spec = Specialization::create(['name' => 'General Practice']);
    return Doctor::create(['name' => 'Dr. Test', 'specialization_id' => $spec->id]);
}

it('books within a free timeslot and blocks it', function () {
    $doc = mkDoctor();
    $start = Carbon::now('UTC')->startOfDay()->addHours(9);

    $slot = TimeSlot::create([
        'doctor_id'    => $doc->id,
        'start_time'   => $start,
        'end_time'     => $start->copy()->addMinutes(30),
        'is_available' => true,
    ]);

    /** @var AppointmentService $svc */
    $svc = app(AppointmentService::class);

    $appt = $svc->book($doc->id, 'John Doe', 'john@example.com', $start->copy()->addMinutes(10)->toIso8601String());

    expect($appt)->toBeInstanceOf(Appointment::class)
        ->and($appt->status)->toBe(AppointmentStatus::BOOKED)
        ->and($slot->fresh()->is_available)->toBeFalse();
});

it('prevents double booking of the same timeslot', function () {
    $doc = mkDoctor();
    $start = Carbon::now('UTC')->startOfDay()->addHours(10);

    TimeSlot::create([
        'doctor_id'    => $doc->id,
        'start_time'   => $start,
        'end_time'     => $start->copy()->addMinutes(30),
        'is_available' => true,
    ]);

    /** @var AppointmentService $svc */
    $svc = app(AppointmentService::class);

    // erste Buchung erfolgreich
    $svc->book($doc->id, 'A', 'a@example.com', $start->copy()->addMinutes(5)->toIso8601String());

    // zweite Buchung in denselben Slot -> 422
    expect(fn () => $svc->book($doc->id, 'B', 'b@example.com', $start->copy()->addMinutes(10)->toIso8601String()))
        ->toThrow(ValidationException::class);
});

it('cancels an appointment and frees the slot (idempotent)', function () {
    $doc = mkDoctor();
    $start = Carbon::now('UTC')->startOfDay()->addHours(11);

    // Slot bereits als belegt markiert
    $slot = TimeSlot::create([
        'doctor_id'    => $doc->id,
        'start_time'   => $start,
        'end_time'     => $start->copy()->addMinutes(30),
        'is_available' => false,
    ]);

    $appt = Appointment::create([
        'doctor_id'     => $doc->id,
        'patient_name'  => 'Alice',
        'patient_email' => 'alice@example.com',
        'date_time'     => $start->copy()->addMinutes(10),
        'status'        => AppointmentStatus::BOOKED,
    ]);

    /** @var AppointmentService $svc */
    $svc = app(AppointmentService::class);

    $canceled = $svc->cancel($appt->id);
    expect($canceled->status)->toBe(AppointmentStatus::CANCELLED)
        ->and($slot->fresh()->is_available)->toBeTrue();

    // idempotent: nochmal stornieren ohne Fehler
    $again = $svc->cancel($appt->id);
    expect($again->status)->toBe(AppointmentStatus::CANCELLED);
});
