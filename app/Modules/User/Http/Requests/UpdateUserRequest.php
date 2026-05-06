<?php

namespace App\Modules\User\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->route('user')->id;

        return [

            'username' => [
                'sometimes',
                'string',
                'max:50',
                "unique:users,username,$userId"
            ],

            'email' => [
                'sometimes',
                'email',
                'max:255',
                "unique:users,email,$userId"
            ],

            'password' => [
                'sometimes',
                'string',
                'min:8',
                'confirmed',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:20'
            ],

            'gender' => [
                'nullable',
                'in:male,female'
            ],

            'birth_date' => [
                'nullable',
                'date'
            ],

            'city' => [
                'nullable',
                'string',
                'max:100'
            ],

            'bio' => [
                'nullable',
                'string',
                'max:500'
            ],

            'membership_title' => [
                'nullable',
                'string',
                'max:100'
            ],
            'profile_image' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:2048',
            ],

        ];
    }
}