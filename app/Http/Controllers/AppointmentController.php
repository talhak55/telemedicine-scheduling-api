<?php

namespace App\Http\Controllers;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Services\AppointmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AppointmentController extends Controller
{
    public function __construct(private AppointmentService $appointmentService) {}

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'doctor_id'     => ['required','uuid','exists:doctors,id'],
            'patient_name'  => ['required','string','max:120'],
            'patient_email' => ['required','string','email','max:191'],
            'date_time'     => ['required','date'], // ISO 8601 empfohlen
        ]);

        $appt = $this->appointmentService->book(
            $data['doctor_id'],
            $data['patient_name'],
            $data['patient_email'],
            $data['date_time'],
        );

        return $this->respondCreated([
            'result' => $appt,
        ]);
    }

    public function show(string $id): JsonResponse
    {
        $appt = $this->appointmentService->show($id);

        return $this->respondSuccess([
            'result' => $appt,
        ]);
    }

    public function cancel(string $id): JsonResponse
    {
        $appt = $this->appointmentService->cancel($id);

        return $this->respondCreated([
            'result' => $appt,
            'message' => $appt->status === AppointmentStatus::CANCELLED ? 'Appointment canceled' : 'No change',
        ]);
    }
}
