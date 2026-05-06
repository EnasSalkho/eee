<?php

use Illuminate\Support\Facades\Route;

// --------------------------
// Custom Backpack Routes
// --------------------------
// This route file is loaded automatically by Backpack\CRUD.
// Routes you generate using Backpack\Generators will be placed here.

Route::group([
    'prefix' => config('backpack.base.route_prefix', 'admin'),
    'middleware' => array_merge(
        (array) config('backpack.base.web_middleware', 'web'),
        (array) config('backpack.base.middleware_key', 'admin')
    ),
    // 'namespace' => 'App\Http\Controllers\Admin',
], function () { // custom admin routes
  Route::crud('course', 'App\Modules\Course\Http\Controllers\Admin\CourseCrudController');
    Route::crud('forum', 'App\Http\Controllers\Admin\ForumCrudController');
    Route::crud('forum-post', 'App\Http\Controllers\Admin\ForumPostCrudController');
    Route::crud('forum-comment', 'ForumCommentCrudController');
}); // this should be the absolute last line of this file

/**
 * DO NOT ADD ANYTHING HERE.
 */
