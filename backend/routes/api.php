<?php

use App\Http\Controllers\API\AthleteController;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\CoachingController;
use App\Http\Controllers\API\DeviceController;
use App\Http\Controllers\API\FileController;
use App\Http\Controllers\API\HealthKitController;
use App\Http\Controllers\API\WorkoutController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Authentication Routes
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Protected Routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::post('/auth/refresh', [AuthController::class, 'refresh']);
    Route::get('/auth/user', [AuthController::class, 'user']);

    Route::apiResource('athletes', AthleteController::class)->only(['index', 'show', 'update']);
    Route::get('/athletes/{athlete}/stats', [AthleteController::class, 'stats']);
    Route::get('/athletes/{athlete}/trends', [AthleteController::class, 'trends']);
    Route::post('/athletes/{athlete}/goals', [AthleteController::class, 'setGoals']);

    Route::apiResource('workouts', WorkoutController::class);

    Route::prefix('files')->group(function () {
        Route::post('/upload', [FileController::class, 'upload']);
        Route::get('/', [FileController::class, 'index']);
        Route::get('/{file}', [FileController::class, 'show']);
        Route::delete('/{file}', [FileController::class, 'destroy']);
        Route::get('/{file}/download', [FileController::class, 'download']);
        Route::post('/{file}/process', [FileController::class, 'process']);
    });

    Route::prefix('healthkit')->group(function () {
        Route::post('/sync', [HealthKitController::class, 'sync']);
        Route::get('/data', [HealthKitController::class, 'data']);
        Route::post('/webhook', [HealthKitController::class, 'webhook']);
        Route::delete('/clear', [HealthKitController::class, 'clear']);
    });

    Route::prefix('coaching')->group(function () {
        Route::get('/insights', [CoachingController::class, 'insights']);
        Route::post('/analyze', [CoachingController::class, 'analyze']);
        Route::get('/recommendations', [CoachingController::class, 'recommendations']);
        Route::post('/feedback', [CoachingController::class, 'feedback']);
        Route::get('/training-plan', [CoachingController::class, 'getTrainingPlan']);
        Route::post('/training-plan/generate', [CoachingController::class, 'generateTrainingPlan']);
    });

    Route::apiResource('devices', DeviceController::class);
    Route::post('/devices/{device}/sync', [DeviceController::class, 'sync']);
    Route::get('/devices/{device}/status', [DeviceController::class, 'status']);

    Route::prefix('powersync')->group(function () {
        Route::get('/token', [AuthController::class, 'powerSyncToken']);
        Route::post('/webhook', [AuthController::class, 'powerSyncWebhook']);
    });
});

Route::post('/webhooks/healthkit', [HealthKitController::class, 'webhook']);

Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toISOString(),
        'environment' => config('app.env'),
    ]);
});

Route::get('/docs', function () {
    return response()->json([
        'name' => config('app.name'),
        'endpoints' => [
            'Authentication' => '/api/auth/*',
            'Athletes' => '/api/athletes/*',
            'Workouts' => '/api/workouts/*',
            'Files' => '/api/files/*',
            'HealthKit' => '/api/healthkit/*',
            'Coaching' => '/api/coaching/*',
            'Devices' => '/api/devices/*',
            'PowerSync' => '/api/powersync/*',
        ],
    ]);
});
