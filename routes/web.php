<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\HomeController;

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

Route::get('/', function () {
    return view('layout');
});

/*----Route home */
Route::get('/', [HomeController::class, 'index_count'])->name('agents.index');

/**---Route Agents------- */
Route::get('/agents', [AgentController::class, 'index'])->name('agents.list');
Route::get('/add-agent', [AgentController::class, 'create'])->name('agents.create');
Route::post('/save-agent', [AgentController::class, 'store'])->name('agents.save');
Route::get('/detail-agent/{id}', [AgentController::class, 'show'])->name('agents.detail');
Route::get('/edit-agent/{id}', [AgentController::class, 'edit'])->name('agents.edit');
Route::post('/mis-à-jour-agent/{id}', [AgentController::class, 'update'])->name('agents.update');
Route::delete('/supprimer-agent/{id}', [AgentController::class, 'destroy'])->name('agents.delete');

/**---Route Services------- */
Route::get('/services', [ServiceController::class, 'index'])->name('services.list');
Route::get('/add-service', [ServiceController::class, 'create'])->name('services.create');
Route::post('/save-service', [ServiceController::class, 'store'])->name('services.save');
Route::get('/detail-service/{id}', [ServiceController::class, 'show'])->name('services.detail');
Route::get('/edit-service/{id}', [ServiceController::class, 'edit'])->name('services.edit');
Route::put('/save-service/{id}', [ServiceController::class, 'update'])->name('services.update');
Route::delete('/supprimer-service/{id}', [ServiceController::class, 'destroy'])->name('services.delete');
// Route::resource('agents', AgentController::class);
// Route::resource('services', ServiceController::class);
