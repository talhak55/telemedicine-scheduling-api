<?php

namespace App\Http\Controllers;

use App\Services\DoctorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function __construct(private DoctorService $doctorService) {}

    public function index(Request $request): JsonResponse
    {
        $search = $request->query('search');
        $specId = $request->query('specialization_id');
        $per    = (int) ($request->query('per_page', 50));

        $doctors = $this->doctorService->list($search, $specId, $per);

        return $this->apiResponse([
            'result' => $doctors->items(),
        ]);
    }

}
