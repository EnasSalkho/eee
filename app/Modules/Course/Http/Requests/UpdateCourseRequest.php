<?php

namespace App\Modules\Course\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Core\Enums\PermissionEnum;
class UpdateCourseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        // only allow updates if the user is logged in
        return $this->user()->can(PermissionEnum::UPDATE_COURSE->value);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:online,offline,hybrid',
            'instructor_id' => 'required|exists:users,id',
            'status' => 'required|in:active,pending,completed,cancelled',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'hours' => 'required|numeric|min:1',
            'is_archived' => 'boolean',
        ];
    }
}
