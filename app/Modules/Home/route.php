<?php

use Illuminate\Support\Facades\Route;
use Modules\Home\Http\Controllers\GuideController;
use Modules\Home\Http\Controllers\HomeController;
use Modules\Home\Http\Controllers\PageController;
use Modules\Home\Http\Controllers\PostController;
use Modules\Home\Http\Controllers\ProjectController;
use Modules\Home\Http\Controllers\SliderController;
use Modules\Home\Http\Controllers\TickerController;

Route::get('/home', [HomeController::class, 'index']);
Route::get('/pages/{slug}', [PageController::class, 'show']);
Route::get('/posts', [PostController::class, 'index']);
Route::get('/posts/{slug}', [PostController::class, 'show']);
Route::get('/sliders', [SliderController::class, 'index']);
Route::get('/ticker', [TickerController::class, 'index']);
Route::get('/projects', [ProjectController::class, 'index']);
Route::get('/projects/{id}', [ProjectController::class, 'show']);
Route::post('/projects/{id}/apply', [ProjectController::class, 'apply'])->middleware('auth:api');
Route::get('/guides/{category}', [GuideController::class, 'indexByCategory']);
