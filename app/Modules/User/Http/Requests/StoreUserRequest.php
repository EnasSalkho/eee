<?php

namespace App\Modules\User\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'username' => [
                'required',
                'string',
                'max:50',
                'unique:users,username'
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email'
            ],

            'password' => [
                'required',
                'string',
                'min:8'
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

            'role' => [
                'nullable',
                'in:user,admin,moderator'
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