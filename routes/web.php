<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ClientProjectsController;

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

Route::get('/', function () {
    return view('crm/index');
});

Route::get('tables', function () {
    return view('crm/table');
})->name('table');

Route::get('profile', function () {
    return view('crm/profile');
})->name('profile');

/*
|--------------------------------------------------------------------------
| Client Routes
|--------------------------------------------------------------------------
*/

// Display all clients
Route::get('clients', [ClientController::class, 'index'])->name('clients');

// Show create client form
Route::get('create-client', [ClientController::class, 'create'])->name('createclient');

// Store new client
Route::post('clients', [ClientController::class, 'store'])->name('clients.store');

// Show single client
Route::get('clients/{client}', [ClientController::class, 'show'])->name('clients.show');

// Show edit client form
Route::get('clients/{client}/edit', [ClientController::class, 'edit'])->name('clients.edit');

// Update client
Route::put('clients/{client}', [ClientController::class, 'update'])->name('clients.update');

// Delete client
Route::delete('clients/{client}', [ClientController::class, 'destroy'])->name('clients.destroy');

/*
|--------------------------------------------------------------------------
| Project Routes
|--------------------------------------------------------------------------
*/

// Display all projects
Route::get('projects', [ClientProjectsController::class, 'index'])->name('projects');

// Show create project form
Route::get('create-project', [ClientProjectsController::class, 'create'])->name('createproject');

// Store new project
Route::post('projects', [ClientProjectsController::class, 'store'])->name('projects.store');

// Show single project
Route::get('projects/{project}', [ClientProjectsController::class, 'show'])->name('projects.show');

// Show edit project form
Route::get('projects/{project}/edit', [ClientProjectsController::class, 'edit'])->name('projects.edit');

// Update project
Route::put('projects/{project}', [ClientProjectsController::class, 'update'])->name('projects.update');

// Delete project
Route::delete('projects/{project}', [ClientProjectsController::class, 'destroy'])->name('projects.destroy');