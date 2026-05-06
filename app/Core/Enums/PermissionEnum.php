<?php

namespace App\Core\Enums;

enum PermissionEnum: string
{
  case CREATE_COURSE = 'create_course';
  case UPDATE_COURSE = 'update_course';
  case DELETE_COURSE = 'delete_course';

  case ENROLL_COURSE = 'enroll_course';

  case CREATE_POST = 'create_post';
  case REPLY_POST = 'reply_post';

  case GRADE_TEST = 'grade_test';

  case MANAGE_USERS = 'manage_users';

  public static function values(): array
  {
    return array_map(fn(self $status) => $status->value, self::cases());
  }
}
