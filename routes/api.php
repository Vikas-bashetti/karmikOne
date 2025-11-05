<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EntityController;
use App\Http\Controllers\Api\DepartmentController;
use App\Http\Controllers\Api\AuthController;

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

// Public route for logging in
Route::post('/login', [AuthController::class, 'login']);

// This single route handles both parent (public) and child (authed) creation
Route::post('/entities', [EntityController::class, 'store']);

// All other routes require authentication
Route::middleware('auth:api')->group(function () {    
    // This provides GET, PUT, PATCH, DELETE for /entities/{id}
    Route::apiResource('entities', EntityController::class)->except(['store']);
    Route::apiResource('departments', DepartmentController::class);
    
    // This is a helper route to check your auth status
    Route::get('/user', function (Request $request) {
        return $request->user()->load('entity');
    });
});