<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;

// Ruta de API para obtener proyectos
Route::get('/api/projects', [ProjectController::class, 'getProjects']);

// Rutas de administración
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [ProjectController::class, 'index'])->name('dashboard');
    
    // Rutas de recursos de proyectos
    Route::resource('projects', ProjectController::class)->names([
        'index' => 'projects.index',
        'create' => 'projects.create',
        'store' => 'projects.store',
        'edit' => 'projects.edit',
        'update' => 'projects.update',
        'destroy' => 'projects.destroy',
    ]);
});