<?php

declare(strict_types=1);

use Emanate\BeemSms\Http\Controllers\MulticountryCallbackController;
use Illuminate\Support\Facades\Route;

Route::match(['GET', 'POST'], config('beem.multicountry.callback.path', 'beem/multicountry'), MulticountryCallbackController::class)
    ->middleware(config('beem.multicountry.callback.middleware', []))
    ->name('beem.multicountry.callback');
