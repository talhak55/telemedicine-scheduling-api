<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\SpecializationController;
use App\Http\Controllers\TimeSlotController;
use Illuminate\Support\Facades\Route;

Route::get('/doctors', [DoctorController::class, 'index']);

Route::get('/specializations', [SpecializationController::class, 'index']);

Route::get('/timeslots', [TimeSlotController::class, 'index']);

Route::group(['prefix' => 'appointment'], function () {
    Route::post('/', [AppointmentController::class, 'store']);
    Route::get('/{id}', [AppointmentController::class, 'show']);
    Route::delete('/{id}', [AppointmentController::class, 'cancel']);
});


Route::fallback(fn() => response()->json(['message' => 'Not Found'], Illuminate\Http\Response::HTTP_NOT_FOUND));
