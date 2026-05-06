<?php

namespace App\Modules\Course\Http\Controllers\API;

use App\Core\Http\Controllers\Controller;
use App\Modules\Course\Http\Resources\CourseResource;
use App\Modules\Course\Model\Course;
use App\Modules\Course\Services\CourseServices;
use App\Modules\Course\Http\Requests\StoreCourseRequest;
use App\Modules\Course\Http\Requests\UpdateCourseRequest;
use Illuminate\Auth\Access\AuthorizationException;

class CourseController extends Controller
{
  public function __construct(private CourseServices $courseServices)
  {
  }
  public function index()
  {
    try {
      $courses = $this->courseServices->getActiveCourses();
      return $this->successResponse(
        CourseResource::collection($courses),
        'Courses retrieved successfully'
      );
    } catch (\Exception $e) {
      return $this->errorResponse($e->getMessage(), 500);
    }
  }

  public function show($id)
  {
    try {
      $course = $this->courseServices->getCourseById($id);
      return new CourseResource($course);
    } catch (\Exception $e) {
      return $this->errorResponse($e->getMessage(), 500);
    }
  }

  public function createCourse(StoreCourseRequest $request)
  {
    try {
      $course = $this->courseServices->createCourse($request->validated());
      return $this->successResponse(
        new CourseResource($course),
        'Course created successfully'
      );
    } catch (\Exception $e) {
      return $this->errorResponse($e->getMessage(), 500);
    }
  }

  public function updateCourse(UpdateCourseRequest $request, $id)
  {
    try {
      $course = $this->courseServices->updateCourse($id, $request->validated());
      return $this->successResponse(
        new CourseResource($course),
        'Course updated successfully'
      );
    } catch (\Exception $e) {
      return $this->errorResponse($e->getMessage(), 500);
    }
  }

  public function deleteCourse(Course $course)
  {
    try {
      $this->authorize('delete', $course);
      $this->courseServices->deleteCourse($course);
      return $this->successResponse(null, 'Course deleted successfully');
    } catch (AuthorizationException $e) {
      return $this->errorResponse('Unauthorized', 403);
    }catch (\Exception $e) {
      return $this->errorResponse($e->getMessage(), 500);
    }
  }

  public function activateCourseForStudent(Course $course, User $user)
  {
    try {
      $course = $this->courseServices->activateCourseForStudent($course, $user);
      return $this->successResponse(
        new CourseResource($course),
        'Course activated for student successfully'
      );
    } catch (\Exception $e) {
      return $this->errorResponse($e->getMessage(), 500);
    }
  }
}
