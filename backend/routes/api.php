<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\{
    AuthController,
    WorkoutController,
    AthleteController,
    CoachingController,
    FileController,
    HealthKitController,
    DeviceController
};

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

// Public routes
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/refresh', [AuthController::class, 'refresh']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    
    // Authentication
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/user', [AuthController::class, 'user']);
    
    // Athlete profile and stats
    Route::apiResource('athletes', AthleteController::class);
    Route::get('/athletes/{athlete}/stats', [AthleteController::class, 'stats']);
    Route::get('/athletes/{athlete}/trends', [AthleteController::class, 'trends']);
    Route::post('/athletes/{athlete}/goals', [AthleteController::class, 'setGoals']);
    
    // Workouts
    Route::apiResource('workouts', WorkoutController::class);
    Route::get('/workouts/{workout}/details', [WorkoutController::class, 'details']);
    Route::get('/workouts/{workout}/laps', [WorkoutController::class, 'laps']);
    Route::get('/workouts/{workout}/export', [WorkoutController::class, 'export']);
    Route::post('/workouts/{workout}/analyze', [WorkoutController::class, 'analyze']);
    
    // FIT file management
    Route::prefix('files')->group(function () {
        Route::post('/upload', [FileController::class, 'upload']);
        Route::get('/', [FileController::class, 'index']);
        Route::get('/{file}', [FileController::class, 'show']);
        Route::delete('/{file}', [FileController::class, 'destroy']);
        Route::get('/{file}/download', [FileController::class, 'download']);
        Route::post('/{file}/process', [FileController::class, 'process']);
    });
    
    // HealthKit integration
    Route::prefix('healthkit')->group(function () {
        Route::post('/sync', [HealthKitController::class, 'sync']);
        Route::get('/data', [HealthKitController::class, 'data']);
        Route::post('/webhook', [HealthKitController::class, 'webhook']);
        Route::delete('/clear', [HealthKitController::class, 'clear']);
    });
    
    // AI Coaching
    Route::prefix('coaching')->group(function () {
        Route::get('/insights', [CoachingController::class, 'insights']);
        Route::post('/analyze', [CoachingController::class, 'analyze']);
        Route::get('/recommendations', [CoachingController::class, 'recommendations']);
        Route::post('/feedback', [CoachingController::class, 'feedback']);
        Route::get('/training-plan', [CoachingController::class, 'getTrainingPlan']);
        Route::post('/training-plan/generate', [CoachingController::class, 'generateTrainingPlan']);
    });
    
    // Device management
    Route::prefix('devices')->group(function () {
        Route::get('/', [DeviceController::class, 'index']);
        Route::post('/', [DeviceController::class, 'store']);
        Route::get('/{device}', [DeviceController::class, 'show']);
        Route::put('/{device}', [DeviceController::class, 'update']);
        Route::delete('/{device}', [DeviceController::class, 'destroy']);
        Route::post('/{device}/sync', [DeviceController::class, 'sync']);
        Route::get('/{device}/status', [DeviceController::class, 'status']);
    });
    
    // PowerSync authentication
    Route::prefix('powersync')->group(function () {
        Route::get('/token', [AuthController::class, 'powerSyncToken']);
        Route::post('/webhook', [AuthController::class, 'powerSyncWebhook']);
    });
});

// Webhook routes (external services)
Route::prefix('webhooks')->group(function () {
    Route::post('/healthkit', [HealthKitController::class, 'webhook']);
    Route::post('/stripe', [PaymentController::class, 'webhook']);
    Route::post('/analytics', [AnalyticsController::class, 'webhook']);
});

// Health check
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toISOString(),
        'version' => config('app.version', '1.0.0'),
        'environment' => config('app.env'),
    ]);
});

// API documentation
Route::get('/docs', function () {
    return response()->json([
        'name' => config('app.name'),
        'version' => config('app.version', '1.0.0'),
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
        'documentation' => url('/api/documentation'),
    ]);
});
