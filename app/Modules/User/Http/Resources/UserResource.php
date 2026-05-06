<?php

namespace App\Modules\User\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{

    public function toArray(Request $request): array
    {
        return [

            // ─── Basic Info
            'id' => $this['id'],
            'username' => $this['username'],
            'email' => $this['email'],
            'phone' => $this['phone'],

            // ─── Personal Info
            'gender' => $this['gender'],
            'birth_date' => $this['birth_date'],
            'city' => $this['city'],
            'bio' => $this['bio'],
            'profile_image' => $this['profile_image'],

            // ─── Role
            'role' => $this->getRoleNames()->first(),

            // ─── Status
            'status' => $this['status'],
            'is_active' => $this->isActive(),

            // ─── Membership
            'membership_title' => $this['membership_title'],

            // ─── Dates
            'registration_date' => $this['registration_date'],
            'last_login_date' => $this['last_login_date'],
            'created_at' => $this['created_at'],

            // ─── Profiles
            'student_profile' => $this->whenLoaded(
                'studentProfile',
                fn() => new StudentProfileResource($this['studentProfile'])
            ),

            'volunteer_profile' => $this->whenLoaded(
                'volunteerProfile',
                fn() => new VolunteerProfileResource($this['volunteerProfile'])
            ),

        ];
    }

}
