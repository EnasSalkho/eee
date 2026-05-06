<?php

namespace App\Modules\Community\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreForumCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        // الجميع يمكنه التعليق
        return $this->user()->can('create forum comments'); 
    }

    public function rules(): array
    {
        return [
            'forum_post_id' => ['required', 'exists:forum_posts,id'],
            'content' => ['required', 'string'],
        ];
    }
}