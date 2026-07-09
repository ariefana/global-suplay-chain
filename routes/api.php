<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WeatherController;

Route::get('/weather/alerts', [WeatherController::class, 'apiIndex'])->name('api.weather.alerts');
Route::get('/weather/search', [WeatherController::class, 'apiSearch'])->name('api.weather.search');
Route::get('/weather/detail', [WeatherController::class, 'apiShowByCoordinates'])->name('api.weather.detail');
