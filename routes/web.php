<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\CalendarController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('kalender')->name('frontend.calendar.')->group(function () {
    Route::get('/', [CalendarController::class, 'index'])->name('index');
    Route::get('/list', [CalendarController::class, 'list'])->name('list');
    Route::get('/pameran/{id}', [CalendarController::class, 'show'])->name('show');
});

// API Routes
Route::prefix('api')->group(function () {
    Route::get('/exhibitions/events', [CalendarController::class, 'apiEvents']);
    Route::get('/exhibitions/statistics', [CalendarController::class, 'apiStatistics']);
    Route::get('/exhibitions/featured', [CalendarController::class, 'apiFeatured']);
    Route::post('/exhibitions/{id}/register', [CalendarController::class, 'register']);
});
require __DIR__.'/auth.php';