<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\UserController;
use App\Http\Controllers\Api\V1\PerangkatController;
use App\Http\Controllers\Api\V1\LogNotifikasiController;
use App\Http\Controllers\Api\V1\SensorMonitorController;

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

Route::prefix('v1')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);
});

Route::prefix('v1')->group(function () {
    Route::get('/users', [UserController::class, 'index']);
    Route::get('/users/{id}', [UserController::class, 'show']);
    Route::post('/users', [UserController::class, 'store']);
    Route::put('/users/{id}', [UserController::class, 'update']);
    Route::delete('/users/{id}', [UserController::class, 'destroy']);
});

Route::prefix('v1')->group(function () {
    Route::get('/perangkat', [PerangkatController::class, 'index']);
    Route::get('/perangkat/{id}', [PerangkatController::class, 'show']);
    Route::post('/perangkat', [PerangkatController::class, 'store']);
    Route::put('/perangkat/{id}', [PerangkatController::class, 'update']);
    Route::delete('/perangkat/{id}', [PerangkatController::class, 'destroy']);
});

Route::prefix('v1')->group(function () {
    Route::get('/sensor-monitor', [SensorMonitorController::class, 'index']);
    Route::get('/sensor-monitor/connected', [SensorMonitorController::class, 'connected']);
    Route::get('/sensor-monitor/{id}', [SensorMonitorController::class, 'show']);
    Route::post('/sensor-monitor', [SensorMonitorController::class, 'store']);
});

Route::prefix('v1')->group(function () {
    Route::get('/log-notifikasi', [LogNotifikasiController::class, 'index']);
    Route::post('/log-notifikasi', [LogNotifikasiController::class, 'store']);
});
