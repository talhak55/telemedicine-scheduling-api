<?php

use Illuminate\Support\Facades\Route;

Route::get('/up', function () {
    return response()->json(
        [
            'message' => 'ok',
            'result' => [
                'app'     => config('app.name'),
                'time'    => now()->toISOString(),
            ]
        ]
    );
});
