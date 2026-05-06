<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Course\Http\Controllers\API\CourseController;

Route::prefix('courses')->group(function () {
  Route::get('/',[CourseController::class,'index']);
  Route::get('/{id}',[CourseController::class,'show']);
  Route::post('/',[CourseController::class,'createCourse']);
  Route::put('/{id}',[CourseController::class,'updateCourse']);
  Route::delete('/{id}',[CourseController::class,'deleteCourse']);
  Route::post('/{courseId}/students/{userId}/activate',[CourseController::class,'activateCourseForStudent']);
});
