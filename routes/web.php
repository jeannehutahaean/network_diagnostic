<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NetworkController;
use App\Http\Controllers\FinderController;
use App\Http\Controllers\SpeedtestController;
use App\Http\Controllers\SpeedLogController;

// Redirect root ke dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Menu utama
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/diagnostic', [NetworkController::class, 'index'])->name('diagnostic');
Route::post('/diagnostic/run', [NetworkController::class, 'runDiagnostic'])->name('diagnostic.run');
// Route::get('/ip-finder', [FinderController::class, 'index'])->name('ipfinder');
// Route::post('/ip-finder/scan', [FinderController::class, 'scan'])->name('ipfinder.scan');
Route::get('/logs', [DashboardController::class, 'logs'])->name('logs');
Route::get('/network/speedtest', [SpeedtestController::class, 'analyze']);
Route::get('/network/log', [SpeedLogController::class, 'index']);
Route::post('/network/log/store', [SpeedLogController::class, 'store']);
Route::get('/network/speedtest', [SpeedtestController::class, 'run']);

Route::get('/ipfinder', [App\Http\Controllers\IpFinderController::class, 'index'])->name('ipfinder');
Route::post('/ipfinder', [App\Http\Controllers\IpFinderController::class, 'scan'])->name('ip.scan');

// Route::get('/ip/scan/results', [App\Http\Controllers\IpFinderController::class, 'scanResults'])
//     ->name('ip.scan.results');

use App\Http\Controllers\IpFinderController;

Route::get('/ip-scan', [IpFinderController::class, 'index'])->name('ip.scan');
Route::post('/ip-scan/run', [IpFinderController::class, 'scan'])->name('ip.scan');
Route::get('/ip-scan/results', [IpFinderController::class, 'scanResults'])->name('ip.scan.results');
