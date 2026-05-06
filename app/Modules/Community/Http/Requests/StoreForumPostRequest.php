<?php
namespace App\Modules\Community\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreForumPostRequest extends FormRequest
{
    public function authorize(): bool
    {
        // فقط من يملك هذه الصلاحية يمكنه فتح موضوع
        return $this->user()->can('create forum posts');
    }

    public function rules(): array
    {
        return [
            'forum_id' => ['required', 'exists:forums,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category' => ['nullable', 'string', 'max:100'],
        ];
    }
}