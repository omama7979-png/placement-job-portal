<?php

use App\Http\Controllers\Api\V1\ApiController;
use Illuminate\Support\Facades\Route;

Route::post('/v1/auth/login', [ApiController::class, 'login']);

Route::middleware('auth:sanctum')->prefix('v1')->group(function () {
    Route::post('/auth/logout', [ApiController::class, 'logout']);

    Route::get('/opportunities', [ApiController::class, 'opportunities']);
    Route::post('/opportunities', [ApiController::class, 'storeOpportunity']);
    Route::put('/opportunities/{opportunity}', [ApiController::class, 'updateOpportunity']);
    Route::delete('/opportunities/{opportunity}', [ApiController::class, 'deleteOpportunity']);

    Route::get('/candidate/profile', [ApiController::class, 'candidateProfile']);
    Route::put('/candidate/profile', [ApiController::class, 'updateCandidateProfile']);

    Route::post('/opportunities/{opportunity}/apply', [ApiController::class, 'apply']);
    Route::get('/applications', [ApiController::class, 'applications']);
});
