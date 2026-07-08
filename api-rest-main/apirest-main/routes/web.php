<?php

use Illuminate\Support\Facades\Route;
use Modules\Purchase\App\Http\Controllers\PurchaseController;

// Route::get('/', function () {
//     return view('app');
// });

// Route::get('/{any}', function () {
//     return view('app'); // o la vista Blade que monta tu <div id="app">
// })->where('any', '.*');

// Route::prefix('purchase')->group(function () {
//     Route::get('/', [PurchaseController::class, 'index'])->name('purchase.index');
//     Route::post('/', [PurchaseController::class, 'store']);
// });