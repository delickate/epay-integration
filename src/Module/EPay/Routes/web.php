<?php

use Illuminate\Support\Facades\Route;
use Modules\EPay\Http\Controllers\EPayController;
use Modules\EPay\Http\Controllers\EpayLogController;
use Modules\EPay\Http\Controllers\EpayClientInfoController;
use Modules\EPay\Http\Controllers\EpayEndPointsController;

Route::middleware(['web'])
    ->prefix('epay')
    ->group(function () 
    {
        Route::get('/', [EPayController::class, 'index']);
        // EPay client info (single record management)
        Route::get('client-info', [EpayClientInfoController::class, 'index'])->name('epay.client-info.index');
        Route::get('client-info/{id}/edit', [EpayClientInfoController::class, 'edit'])->name('epay.client-info.edit');
        Route::post('client-info/{id}', [EpayClientInfoController::class, 'update'])->name('epay.client-info.update');
        
        // EPay logs (multiple record management)
        Route::get('epay-logs', [EpayLogController::class, 'index'])->name('epay.logs.index');
        
        // EPay end points (multiple record management)
        Route::get('epay-endpoints', [EpayEndPointsController::class, 'index'])->name('epay.endpoints.index');
        Route::get('epay-endpoints/create', [EpayEndPointsController::class, 'create'])->name('epay.endpoints.create');
        Route::post('epay-endpoints', [EpayEndPointsController::class, 'store'])->name('epay.endpoints.store');
        Route::get('epay-endpoints/{epay_end_point}/edit', [EpayEndPointsController::class, 'edit'])->name('epay.endpoints.edit');
        Route::post('epay-endpoints/{epay_end_point}', [EpayEndPointsController::class, 'update'])->name('epay.endpoints.update');
        Route::delete('epay-endpoints/{epay_end_point}', [EpayEndPointsController::class, 'destroy'])->name('epay.endpoints.destroy');

        Route::get('epay-endpoints/{id}/verify', [EpayEndPointsController::class, 'verify'])->name('epay.endpoints.verify');

    });