<?php

use App\Http\Controllers\PrototypeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('/', [PrototypeController::class, 'landing'])->name('landing');
Route::get('/dashboard', [PrototypeController::class, 'dashboard'])->name('dashboard');
Route::get('/map', [PrototypeController::class, 'map'])->name('map');

Route::get('/reports', [PrototypeController::class, 'reports'])->name('reports');
Route::get('/reports/{reportId}', [PrototypeController::class, 'reportShow'])->name('reports.show');

Route::get('/regional-analytics', [PrototypeController::class, 'regionalAnalytics'])->name('regional-analytics');

Route::get('/issues', [PrototypeController::class, 'issues'])->name('issues');
Route::get('/issues/{issueId}', [PrototypeController::class, 'issueShow'])->name('issues.show');
