<?php

use App\Http\Controllers\CollaborationController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/regen', [SiteController::class, 'regen'])->name('regen');
Route::get('/teknologi', [SiteController::class, 'teknologi'])->name('teknologi');
Route::get('/aplikasi', [SiteController::class, 'aplikasi'])->name('aplikasi');
Route::get('/dampak', [SiteController::class, 'dampak'])->name('dampak');
Route::get('/tim', [SiteController::class, 'tim'])->name('tim');

Route::get('/modul/{module}', [ModuleController::class, 'show'])
    ->whereIn('module', ['soilsense', 'water', 'watersense', 'enviro', 'envirosense', 'energy', 'energysense', 'solar'])
    ->name('modul.show');

Route::get('/haki', [DocumentController::class, 'haki'])->name('haki');
Route::get('/buku', [DocumentController::class, 'buku'])->name('buku');
Route::get('/abstrak', [DocumentController::class, 'abstrak'])->name('abstrak');

Route::post('/kolaborasi', [CollaborationController::class, 'store'])->name('kolaborasi.store');
