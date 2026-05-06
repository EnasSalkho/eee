<?php

namespace App\Modules\Course\Policies;

use App\Modules\User\Models\User;
use App\Modules\Course\Model\Course;
use App\Core\Enums\PermissionEnum;

class CoursePolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }
    public function delete(User $user, Course $course): bool
{
    return $user->can(PermissionEnum::DELETE_COURSE->value);
}
}
