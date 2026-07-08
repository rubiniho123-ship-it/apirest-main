<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Purchase\App\Http\Controllers\PurchaseController;


// Route::middleware(['auth:api'])->group(function () {
    Route::prefix('purchase')->group(function(){
        Route::get('/',[PurchaseController::class,'index']);
    });
// });
