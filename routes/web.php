<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseSiteController;

Route::get('/', [CourseSiteController::class, 'home']);
Route::get('/courses', [CourseSiteController::class, 'courses']);
Route::get('/contact', [CourseSiteController::class, 'contact']);

Route::get('/', function () {
    return view('welcome');
});
