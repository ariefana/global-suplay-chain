<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WeatherController;

Route::get('/weather/alerts', [WeatherController::class, 'apiIndex'])->name('api.weather.alerts');
Route::get('/weather/search', [WeatherController::class, 'apiSearch'])->name('api.weather.search');
Route::get('/weather/detail', [WeatherController::class, 'apiShowByCoordinates'])->name('api.weather.detail');

use App\Http\Controllers\CountryRiskController;

use App\Http\Controllers\CurrencyController;

Route::get('/countries', [CountryRiskController::class, 'apiIndex'])->name('api.countries.index');
Route::get('/countries/detail', [CountryRiskController::class, 'apiShow'])->name('api.countries.show');
Route::get('/countries/economic-indicators', [CountryRiskController::class, 'apiEconomicIndicators'])->name('api.countries.indicators');

Route::get('/currencies', [CurrencyController::class, 'apiIndex'])->name('api.currencies.index');
Route::get('/currencies/detail', [CurrencyController::class, 'apiShow'])->name('api.currencies.show');
Route::get('/currencies/volatility', [CurrencyController::class, 'apiVolatility'])->name('api.currencies.volatility');
Route::get('/currencies/threshold', [CurrencyController::class, 'getThreshold'])->name('api.currencies.threshold.get');
Route::post('/currencies/threshold', [CurrencyController::class, 'updateThreshold'])->name('api.currencies.threshold.update');
Route::get('/currencies/notifications', [CurrencyController::class, 'apiNotifications'])->name('api.currencies.notifications');
