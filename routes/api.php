<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\FestivalController;

Route::apiResource('festivals', FestivalController::class);