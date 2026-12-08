<?php

use App\Http\Controllers\LocaleController;
use App\Support\Localization;
use Illuminate\Support\Facades\Route;

Route::get('/', LocaleController::class)->name('root');

Route::prefix('{locale}')
    ->whereIn('locale', Localization::supportedLocales())
    ->group(function () {
        Route::view('/', 'public.home')->name('home');
    });
