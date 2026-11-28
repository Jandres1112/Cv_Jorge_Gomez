<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/proyectos', [PageController::class, 'projects'])->name('projects');

