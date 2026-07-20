<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WeatherController;
use App\Http\Controllers\CountryRiskController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\PortController;
use App\Http\Controllers\AlertCenterController;

Route::get('/', function () {
    return redirect()->route('weather.index');
});

Route::get('/weather', [WeatherController::class, 'index'])->name('weather.index');
Route::get('/country-risk', [CountryRiskController::class, 'index'])->name('country-risk.index');
Route::get('/currency-impact', [CurrencyController::class, 'index'])->name('currency.index');
Route::get('/port-monitoring', [PortController::class, 'index'])->name('ports.index');
Route::get('/alert-center', [AlertCenterController::class, 'index'])->name('alerts.index');

// Authentication Routes
use App\Http\Controllers\Auth\LoginController;
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected Admin Dashboard Routes
use App\Http\Controllers\Admin\DashboardController;
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::post('/sync/{type}', [DashboardController::class, 'sync'])->name('admin.sync');
});
