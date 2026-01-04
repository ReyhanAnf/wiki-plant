<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PlantController;
use App\Http\Controllers\VisionController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PlantLogController;
use App\Http\Controllers\Verified\GardenController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ArTargetController;
use App\Http\Controllers\Admin\FarmerController;
use App\Http\Controllers\Admin\CareInstructionController;
use App\Http\Controllers\Admin\PlantLogController as AdminPlantLogController;

Auth::routes();

Route::get('/', [LandingController::class, 'index'])->name('home');

Route::get('scan', [VisionController::class, 'index'])->name('vision.index');
Route::get('api/scan/{id}', [VisionController::class, 'scan']);
Route::get('api/scan/plant/{id}', [VisionController::class, 'scanPlant'])->name('vision.scan');
Route::get('/scan/{plant}', [PlantController::class, 'showPublic'])->name('plants.public');
Route::get('/tanaman', [PlantController::class, 'publicIndex'])->name('plants.public_index');

Route::middleware(['auth'])->group(function () {
    Route::resource('plants', PlantController::class)->except(['show']);
    Route::get('/plants/{plant}/print', [PlantController::class, 'print'])->name('plants.print');
    Route::get('plants/{plant}/download-qr', [PlantController::class, 'downloadQr'])->name('plants.download-qr');
    Route::post('/plant-logs', [PlantLogController::class, 'store'])->name('plant-logs.store');

    Route::prefix('garden')->name('garden.')->group(function () {
        Route::get('/', [GardenController::class, 'index'])->name('index');
        Route::get('/print-all', [GardenController::class, 'printAllQr'])->name('print-all');
        Route::post('/adopt', [GardenController::class, 'adopt'])->name('adopt');
        Route::post('/care', [GardenController::class, 'logCare'])->name('care.log');
        Route::get('/history', [GardenController::class, 'history'])->name('history');
        Route::delete('/{userPlant}', [GardenController::class, 'destroy'])->name('destroy');
        Route::get('/{userPlant}', [GardenController::class, 'show'])->name('show');
    });

    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::post('/', [ProfileController::class, 'update'])->name('update');
        Route::post('/password', [ProfileController::class, 'updatePassword'])->name('password');
    });
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('plant-logs', AdminPlantLogController::class);

    Route::resource('ar-targets', ArTargetController::class);
    Route::get('ar-targets/{arTarget}/download-qr', [ArTargetController::class, 'downloadQr'])->name('ar-targets.download-qr');

    Route::resource('farmers', FarmerController::class);

    Route::prefix('plants/{plant}/care')->name('plants.care.')->group(function () {
        Route::get('/', [CareInstructionController::class, 'index'])->name('index');
        Route::post('/', [CareInstructionController::class, 'store'])->name('store');
        Route::get('/{careInstruction}/edit', [CareInstructionController::class, 'edit'])->name('edit');
        Route::put('/{careInstruction}', [CareInstructionController::class, 'update'])->name('update');
        Route::delete('/{careInstruction}', [CareInstructionController::class, 'destroy'])->name('destroy');
    });
});
