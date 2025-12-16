<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SystemInfoController;
use App\Http\Controllers\SSHController;
use App\Http\Controllers\FileManagerController;
use App\Http\Controllers\DeploymentController;
use App\Http\Controllers\DatabaseController;

// Welcome page
Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// System Information
Route::get('/system', [SystemInfoController::class, 'index'])->name('system.index');
Route::get('/system/api', [SystemInfoController::class, 'api'])->name('system.api');

// SSH Management
Route::get('/ssh', [SSHController::class, 'index'])->name('ssh.index');
Route::post('/ssh', [SSHController::class, 'store'])->name('ssh.store');
Route::delete('/ssh/{sshKey}', [SSHController::class, 'destroy'])->name('ssh.destroy');
Route::get('/ssh/terminal', [SSHController::class, 'terminal'])->name('ssh.terminal');

// File Manager
Route::get('/files', [FileManagerController::class, 'index'])->name('files.index');
Route::get('/files/show', [FileManagerController::class, 'show'])->name('files.show');
Route::post('/files', [FileManagerController::class, 'store'])->name('files.store');
Route::put('/files', [FileManagerController::class, 'update'])->name('files.update');
Route::delete('/files', [FileManagerController::class, 'destroy'])->name('files.destroy');
Route::post('/files/upload', [FileManagerController::class, 'upload'])->name('files.upload');

// Website Deployments
Route::get('/deployments', [DeploymentController::class, 'index'])->name('deployments.index');
Route::get('/deployments/create', [DeploymentController::class, 'create'])->name('deployments.create');
Route::post('/deployments', [DeploymentController::class, 'store'])->name('deployments.store');
Route::post('/deployments/{website}/deploy', [DeploymentController::class, 'deploy'])->name('deployments.deploy');
Route::delete('/deployments/{website}', [DeploymentController::class, 'destroy'])->name('deployments.destroy');

// Database Management
Route::get('/databases', [DatabaseController::class, 'index'])->name('databases.index');
Route::get('/databases/create', [DatabaseController::class, 'create'])->name('databases.create');
Route::post('/databases', [DatabaseController::class, 'store'])->name('databases.store');
Route::get('/databases/{database}/query', [DatabaseController::class, 'showQueryForm'])->name('databases.query');
Route::post('/databases/{database}/query', [DatabaseController::class, 'query'])->name('databases.query');
Route::delete('/databases/{database}', [DatabaseController::class, 'destroy'])->name('databases.destroy');
