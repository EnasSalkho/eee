<?php

namespace App\Modules\Course\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
class AdminStoreCourseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
      // only allow updates if the user is logged in
      return $this->user()->hasRole('admin');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
      return [
        'title' => 'required|min:5|max:255',
        'type' => 'required|in:online,offline,hybrid',
        'instructor_id' => 'required|exists:users,id',
        'status' => 'required|in:pending,active,completed,cancelled',
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
        'hours' => 'required|integer|min:1',
        'is_archived' => 'boolean',
        'description' => 'nullable|string'
      ];
    }

    /**
     * Get the validation attributes that apply to the request.
     *
     * @return array
     */
    public function attributes()
    {
      return [
        'title' => 'Course Title',
        'type' => 'Course Type',
        'instructor_id' => 'Instructor',
        'status' => 'Course Status',
        'start_date' => 'Start Date',
        'end_date' => 'End Date',
        'hours' => 'Course Hours',
        'is_archived' => 'Archived',
        'description' => 'Course Description'
      ];
    }
}
