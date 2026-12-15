<?php

use App\Http\Controllers\Api\ApplicationController;
use App\Http\Controllers\Api\OnboardingController;
use App\Http\Controllers\Api\OpportunityController;
use App\Http\Controllers\Api\PlatformOverviewController;
use Illuminate\Support\Facades\Route;

Route::get('/overview', [PlatformOverviewController::class, 'index']);
Route::post('/onboarding', [OnboardingController::class, 'register']);
Route::get('/opportunities', [OpportunityController::class, 'index']);
Route::post('/opportunities/{opportunityId}/apply', [ApplicationController::class, 'apply']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/opportunities', [OpportunityController::class, 'store']);
    Route::patch('/applications/{applicationId}/status', [ApplicationController::class, 'updateStatus']);
});