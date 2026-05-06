<?php

namespace App\Modules\User\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AssignRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'role' => [
                'required',
                'in:user,admin,moderator'
            ],

            'membership_title' => [
                'nullable',
                'string',
                'max:100'
            ],

        ];
    }
}