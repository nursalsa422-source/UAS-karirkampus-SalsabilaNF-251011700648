<?php

use App\Http\Controllers\Api\LowonganApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::apiResource('lowongan', LowonganApiController::class);
    Route::patch('lowongan/{id}/tutup', [LowonganApiController::class, 'tutup']);
});