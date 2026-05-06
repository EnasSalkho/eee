<?php
use App\Modules\Community\Controllers\API\ForumController;
use App\Modules\Community\Controllers\API\ForumPostController;
use App\Modules\Community\Controllers\API\ForumCommentController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:api')->group(function () {
    
    Route::get('forums', [ForumController::class, 'index']);
    
    Route::get('forums/{forum}/posts', [ForumPostController::class, 'index']);
    
    Route::post('forums/{forum}/posts', [ForumPostController::class, 'store']);
    
    Route::get('posts/{post}/comments', [ForumCommentController::class, 'showPostWithComments']);
    
    Route::post('posts/{post}/comments', [ForumCommentController::class, 'store']);
    
});