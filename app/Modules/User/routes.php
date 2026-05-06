<?php
namespace App\Modules\User\Models;
use App\Modules\User\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Modules\User\Http\Controllers\AuthController;
use App\Modules\User\Http\Controllers\UserController;
Route::prefix('auth')->group(function (){
  Route::post('/register', [AuthController::class, 'register']);
  Route::post('/login', [AuthController::class, 'login']);
  Route::post('/refresh', [AuthController::class, 'refresh']);
  Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
  Route::post('/request-password', [AuthController::class, 'requestPassword']);
  Route::post('/reset-password', [AuthController::class, 'resetPassword']);
});

Route::middleware('auth:api')->group(function (){
  Route::get('/me',[AuthController::class,'me']);
  Route::post('/logout',[AuthController::class, 'logout'])->name('logout');
});

Route::prefix('users')
    ->middleware(['auth:api', 'role:admin'])
    ->group(function () {

        // ── CRUD ─────────────────────────────────────────────
        Route::get('/',          [UserController::class, 'index'])->name('index');
        Route::post('/',         [UserController::class, 'store'])->name('store');
        Route::get('/{user}',    [UserController::class, 'show'])->name('show');
        Route::patch('/{user}',  [UserController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');

        // ── Special Operations ────────────────────────────────
        Route::post('/{user}/assign-role',    [UserController::class, 'assignRole'])->name('assign-role');
        Route::patch('/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('toggle-status');
    });