<?php

namespace App\Http\Controllers;

use App\Services\TimeSlotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class TimeSlotController extends Controller
{
    public function __construct(private TimeSlotService $timeSlotService) {}

    public function index(Request $request): JsonResponse
    {
        $doctorId = $request->query('doctor_id');
        if (! $doctorId) {
            throw ValidationException::withMessages(['doctor_id' => ['doctor_id is required']]);
        }

        $date = $request->query('date') ?? date('Y-m-d');
        $only = filter_var($request->query('available', 'true'), FILTER_VALIDATE_BOOLEAN);

        $slots = $this->timeSlotService->list($doctorId, $date, $only);

        return $this->apiResponse([
            'result' => $slots,
            'metadata' => [
                'date' => $date,
            ]
        ]);
    }
}
