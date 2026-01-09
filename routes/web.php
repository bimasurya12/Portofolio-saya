<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'home']);
Route::get('/tentang', [PageController::class, 'tentang']);
Route::get('/services', [PageController::class, 'services']);
Route::get('/skill' , [PageController::class, 'skill']);
Route::get('/project', [PageController::class, 'project']);