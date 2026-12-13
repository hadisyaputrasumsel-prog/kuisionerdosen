<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SurveySummaryController;

Route::prefix('v1')->group(function () {
    Route::get('/surveys/summary', [SurveySummaryController::class, 'index']);
});
