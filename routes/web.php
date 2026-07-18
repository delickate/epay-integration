<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['web'])
    ->prefix('epay')
    ->group(function () {

        Route::get('/', function () {
            return 'Epay Package';
        });

    });