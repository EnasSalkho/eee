<?php

namespace App\Core\Enums;

enum UserRoleEnum: string
{
  case MANAGER = 'manager';
  case SUPERVISOR = 'supervisor';
  case COACH = 'coach';
  case STUDENT = 'student';

  public static function values(): array
  {
    return array_map(fn(self $role) => $role->value, self::cases());
  }
}
