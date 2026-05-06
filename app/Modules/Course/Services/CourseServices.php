<?php

namespace App\Modules\Course\Services;

use App\Modules\Course\Model\Course;
use App\Core\Enums\CourseStatusEnum;
use App\Modules\Course\DTOs\CourseData;
use App\Modules\User\Models\User;

class CourseServices
{
  public function getAllCourses() : array
  {
    return Course::with('instructor')->get();
  }

  public function getCourseById($id) : ?Course
  {
    return Course::with('instructor')->findOrFail($id);
  }

  public function createCourse(CourseData $data,$status = 'pending') : Course
  {
    return Course::create([
      'title' => $data->title,
      'description' => $data->description,
      'type' => $data->type,
      'instructor_id' => $data->instructor_id,
      'status' => $status,
      'start_date' => $data->start_date,
      'end_date' => $data->end_date,
      'hours' => $data->hours,
      'is_archived' => $data->is_archived ?? false,
    ]);
  }

  public function updateCourse(Course $course, CourseData $data): Course
  {
    $course->update($data->toArray());
    return $course;
  }

  public function activateCourse(Course $course): Course
  {
    $course->update(['is_active' => true]);
    return $course;
  }

  public function deactivateCourse(Course $course): Course
  {
    $course->update(['is_active' => false]);
    return $course;
  }

  public function archiveCourse(Course $course): Course
  {
    $course->update(['is_archived' => true]);
    return $course;
  }

  public function unarchiveCourse(Course $course): Course
  {
    $course->update(['is_archived' => false]);
    return $course;
  }

  public function getActiveCourses(): array
  {
    return Course::with('instructor')->where('status', CourseStatusEnum::ACTIVE->value)->get();
  }

  public function getArchivedCourses(): array
  {
    return Course::with('instructor')->where('is_archived', true)->get();
  }

  public function deleteCourse(Course $course): void
  {
    $course->delete();
  }

  public function activateCourseForStudent(Course $course,User $user): Course
  {
    // $course->students()->attach($user->id);
    // return $course;
  }
}
