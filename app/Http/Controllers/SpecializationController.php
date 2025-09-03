<?php

namespace App\Http\Controllers;

use App\Services\SpecializationService;
use Illuminate\Http\JsonResponse;

class SpecializationController extends Controller
{
    public function __construct(private SpecializationService $svc) {}

    public function index(): JsonResponse
    {
        return response()->json($this->svc->list());
    }
}
