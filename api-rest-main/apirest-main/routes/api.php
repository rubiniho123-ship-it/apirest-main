<?php

use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;
use Modules\Establishment\App\Http\Controllers\EstablishmentController;
use Modules\Purchase\App\Http\Controllers\PurchaseController;

Route::group(['prefix' => 'auth'], function ($router) {
    // Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:api')->name('logout');
    Route::post('/refresh', [AuthController::class, 'refresh'])->middleware('auth:api')->name('refresh');
    Route::post('/me', [AuthController::class, 'me'])->middleware('auth:api')->name('me');
});


Route::prefix('purchase')->group(function () {
    Route::get('/', [PurchaseController::class, 'index']);
});
// Route::middleware(['auth:api'])->group(function () {
//     Route::prefix('establishment')->group(function () {
//         Route::post('/', [EstablishmentController::class, 'store']);
//     });
// });

Route::prefix('establishment')->group(function () {
    Route::post('/', [EstablishmentController::class, 'store']);
    Route::get('/',[EstablishmentController::class, 'index']);
    Route::get('/{id}',[EstablishmentController::class, 'show']);
    Route::post('/{id}',[EstablishmentController::class, 'update']);
    Route::post('/{id}',[EstablishmentController::class, 'destroy']);
});
