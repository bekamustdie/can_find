<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\VendingMachineController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::prefix('v1')->group(function () {
    Route::get("/vendings", function (Request $request) {
        return ["works"=>"yes"];
    });

    Route::apiResource('/machines', VendingMachineController::class)->only("index", "store")->middleware('auth:sanctum');
});