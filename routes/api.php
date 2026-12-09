<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\VendingMachineController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\EmailVerificationController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::prefix('v1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login'])->middleware("throttle:6,1,login");
    Route::middleware('auth:sanctum')->group(function(){
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/email/verify', [EmailVerificationController::class, 'verify'])->middleware('throttle:6,1,verify');
        Route::post('/email/resend', [EmailVerificationController::class, 'resend'])->middleware('throttle:3,10,resend');
        Route::apiResource('/machines', VendingMachineController::class)->only("index", "store")->middlewareFor('store', 'verified');
        
    });

    
});