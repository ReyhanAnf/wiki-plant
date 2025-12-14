<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PlantController;
use App\Http\Controllers\VisionController; // Add this import
use App\Http\Controllers\Admin\ArTargetController; // Add this import
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PlantLogController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// All Authentication Routes (login, register, etc.)
Auth::routes();

// Public Plant Scan Page (No Auth Needed)
Route::get('/scan/{plant}', [PlantController::class, 'showPublic'])->name('plants.public');

// Main application routes that require login
Route::middleware(['auth'])->group(function () {
    // The main entry point for logged-in users could still be dashboard or plants index.
    // Let's keep the explicit routes but remove the closure that redirects '/'

    // Plant Management CRUD routes
    Route::resource('plants', PlantController::class)->except(['show']); // 'show' is handled by modal/public page

    // Print Route
    Route::get('/plants/{plant}/print', [PlantController::class, 'print'])->name('plants.print');

    Route::post('/plant-logs', [\App\Http\Controllers\PlantLogController::class, 'store'])->name('plant-logs.store');
});

// Public Landing Page
Route::get('/', [\App\Http\Controllers\LandingController::class, 'index'])->name('root');

// VisionMode Frontend Route - Scan Page
Route::get('/scan', [VisionController::class, 'index'])->name('vision.index');

// API Route for scanner
Route::get('/api/scan/{id}', [VisionController::class, 'scan'])->name('vision.scan');

// Admin CRUD Routes for AR Targets
Route::prefix('admin')->name('admin.')->group(function () {
    // Anda mungkin perlu menambahkan middleware 'auth' atau middleware admin Anda di sini
    Route::get('ar-targets/{ar_target}/qr', [ArTargetController::class, 'downloadQr'])->name('ar-targets.download-qr');
    Route::resource('ar-targets', ArTargetController::class);

    // Dashboard & Logs
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('plant-logs', PlantLogController::class)->only(['index']);
});
