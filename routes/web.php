<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudyGroupController;
use App\Http\Controllers\StudyFileController;
use App\Http\Controllers\StudyNoteController;
use App\Http\Controllers\StudySessionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', DashboardController::class)->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/groups', [StudyGroupController::class, 'index'])->name('groups.index');
    Route::post('/groups', [StudyGroupController::class, 'store'])->name('groups.store');
    Route::get('/groups/{group}', [StudyGroupController::class, 'show'])->name('groups.show');
    Route::patch('/groups/{group}', [StudyGroupController::class, 'update'])->name('groups.update');
    Route::post('/groups/{group}/join', [StudyGroupController::class, 'join'])->name('groups.join');
    Route::delete('/groups/{group}', [StudyGroupController::class, 'destroy'])->name('groups.destroy');
    Route::post('/groups/{group}/sessions', [StudySessionController::class, 'store'])->name('sessions.store');
    Route::patch('/sessions/{session}', [StudySessionController::class, 'update'])->name('sessions.update');
    Route::delete('/sessions/{session}', [StudySessionController::class, 'destroy'])->name('sessions.destroy');
    Route::post('/groups/{group}/notes', [StudyNoteController::class, 'store'])->name('notes.store');
    Route::patch('/notes/{note}', [StudyNoteController::class, 'update'])->name('notes.update');
    Route::delete('/notes/{note}', [StudyNoteController::class, 'destroy'])->name('notes.destroy');
    Route::post('/groups/{group}/files', [StudyFileController::class, 'store'])->name('files.store');
    Route::get('/files/{file}/download', [StudyFileController::class, 'download'])->name('files.download');
    Route::delete('/files/{file}', [StudyFileController::class, 'destroy'])->name('files.destroy');
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/groups/deleted', [AdminController::class, 'deletedGroups'])->name('admin.groups.deleted');
    Route::post('/admin/groups/{group}/restore', [AdminController::class, 'restoreGroup'])->name('admin.groups.restore');
    Route::delete('/admin/groups/{group}/force', [AdminController::class, 'forceDeleteGroup'])->name('admin.groups.force-destroy');
    Route::delete('/admin/users/{user}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
