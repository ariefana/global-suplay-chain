<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WeatherController;
use App\Http\Controllers\CountryRiskController;
use App\Http\Controllers\CurrencyController;

Route::get('/', function () {
    return redirect()->route('weather.index');
});

Route::get('/weather', [WeatherController::class, 'index'])->name('weather.index');
Route::get('/country-risk', [CountryRiskController::class, 'index'])->name('country-risk.index');
Route::get('/currency-impact', [CurrencyController::class, 'index'])->name('currency.index');
