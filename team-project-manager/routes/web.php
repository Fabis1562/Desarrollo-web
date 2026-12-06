<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Rutas públicas (invitados)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.post');
});

// Rutas protegidas (requieren sesión iniciada)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Panel principal
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Vista dedicada: Mis Tareas Pendientes
    Route::get('/mis-tareas', [TaskController::class, 'myTasks'])->name('tasks.mine');

    // CRUD de Usuarios
    Route::resource('usuarios', UserController::class)
        ->parameters(['usuarios' => 'usuario'])
        ->names('users');

    // CRUD de Proyectos
    Route::resource('proyectos', ProjectController::class)
        ->parameters(['proyectos' => 'proyecto'])
        ->names('projects');

    // Acciones adicionales de Proyectos (Estado, Colaboradores e Historial)
    Route::patch('/proyectos/{proyecto}/estado', [ProjectController::class, 'changeStatus'])
        ->name('projects.status');
    Route::post('/proyectos/{proyecto}/colaboradores', [ProjectController::class, 'addCollaborator'])
        ->name('projects.collaborators.add');
    Route::delete('/proyectos/{proyecto}/colaboradores/{usuario}', [ProjectController::class, 'removeCollaborator'])
        ->name('projects.collaborators.remove');
    Route::get('/proyectos/{proyecto}/historial', [ProjectController::class, 'history'])
        ->name('projects.history');

    // CRUD de Tareas (anidadas en Proyectos)
    Route::get('/proyectos/{proyecto}/tareas/crear', [TaskController::class, 'create'])
        ->name('tasks.create');
    Route::post('/proyectos/{proyecto}/tareas', [TaskController::class, 'store'])
        ->name('tasks.store');
    Route::get('/proyectos/{proyecto}/tareas/{tarea}/editar', [TaskController::class, 'edit'])
        ->name('tasks.edit');
    Route::put('/proyectos/{proyecto}/tareas/{tarea}', [TaskController::class, 'update'])
        ->name('tasks.update');
    Route::patch('/proyectos/{proyecto}/tareas/{tarea}/estado', [TaskController::class, 'changeStatus'])
        ->name('tasks.status');
    Route::patch('/proyectos/{proyecto}/tareas/{tarea}/asignar', [TaskController::class, 'assign'])
        ->name('tasks.assign');
    Route::delete('/proyectos/{proyecto}/tareas/{tarea}', [TaskController::class, 'destroy'])
        ->name('tasks.destroy');
});
