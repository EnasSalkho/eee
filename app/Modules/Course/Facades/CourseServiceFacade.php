<?php

namespace App\Modules\Course\Facades;

use Illuminate\Support\Facades\Facade;

class CourseServiceFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'course-service';
    }
}