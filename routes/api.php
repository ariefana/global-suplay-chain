<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WeatherController;

Route::get('/weather/alerts', [WeatherController::class, 'apiIndex'])->name('api.weather.alerts');
Route::get('/weather/search', [WeatherController::class, 'apiSearch'])->name('api.weather.search');
Route::get('/weather/detail', [WeatherController::class, 'apiShowByCoordinates'])->name('api.weather.detail');

use App\Http\Controllers\CountryRiskController;

use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\PortController;

Route::get('/countries', [CountryRiskController::class, 'apiIndex'])->name('api.countries.index');
Route::get('/ports', [PortController::class, 'apiIndex'])->name('api.ports.index');
Route::get('/ports/congestion', [PortController::class, 'apiCongestion'])->name('api.ports.congestion');
Route::get('/ports/infrastructure', [PortController::class, 'apiInfrastructure'])->name('api.ports.infrastructure');
Route::get('/ports/routes', [PortController::class, 'apiRoutes'])->name('api.ports.routes');
Route::get('/ports/stream', [PortController::class, 'apiStream'])->name('api.ports.stream');
Route::get('/countries/detail', [CountryRiskController::class, 'apiShow'])->name('api.countries.show');
Route::get('/countries/economic-indicators', [CountryRiskController::class, 'apiEconomicIndicators'])->name('api.countries.indicators');

Route::get('/currencies', [CurrencyController::class, 'apiIndex'])->name('api.currencies.index');
Route::get('/currencies/detail', [CurrencyController::class, 'apiShow'])->name('api.currencies.show');
Route::get('/currencies/volatility', [CurrencyController::class, 'apiVolatility'])->name('api.currencies.volatility');
Route::get('/currencies/threshold', [CurrencyController::class, 'getThreshold'])->name('api.currencies.threshold.get');
Route::post('/currencies/threshold', [CurrencyController::class, 'updateThreshold'])->name('api.currencies.threshold.update');
Route::get('/currencies/notifications', [CurrencyController::class, 'apiNotifications'])->name('api.currencies.notifications');

use App\Http\Controllers\AlertCenterController;

Route::get('/alerts', [AlertCenterController::class, 'apiIndex'])->name('api.alerts.index');
Route::get('/alerts/daily-summary', [AlertCenterController::class, 'apiDailySummary'])->name('api.alerts.daily-summary');
Route::get('/alerts/{id}/recommendations', [AlertCenterController::class, 'apiRecommendations'])->name('api.alerts.recommendations');
Route::get('/alerts/settings', [AlertCenterController::class, 'apiGetSettings'])->name('api.alerts.settings.get');
Route::post('/alerts/settings', [AlertCenterController::class, 'apiSaveSettings'])->name('api.alerts.settings.save');
Route::get('/alerts/{id}', [AlertCenterController::class, 'apiShow'])->name('api.alerts.show');
Route::post('/alerts/{id}/mitigate', [AlertCenterController::class, 'apiMitigate'])->name('api.alerts.mitigate');
Route::post('/recommendations/{id}/apply', [AlertCenterController::class, 'apiApplyRecommendation'])->name('api.recommendations.apply');
Route::post('/recommendations/{id}/dismiss', [AlertCenterController::class, 'apiDismissRecommendation'])->name('api.recommendations.dismiss');
