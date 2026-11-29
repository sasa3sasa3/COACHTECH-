<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function() {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/contacts/{contact}', [AdminController::class, 'show']);
    Route::post('/admin/tags', [AdminController::class, 'store']);
    Route::delete('/admin/contacts/{contact}', [AdminController::class, 'destroy']);
});