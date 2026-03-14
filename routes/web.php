<?php

use App\Http\Controllers\CountryController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware('auth')->group(function (): void {
    Route::get('/countries-flags', [CountryController::class, 'index'])
        ->name('countries-flags');

    Route::get('/countries-flags/data', [CountryController::class, 'data'])
        ->name('countries-flags.data');
});
