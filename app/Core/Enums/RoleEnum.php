<?php
namespace App\Core\Enums;

enum RoleEnum: string
{
  case STUDENT = 'student';
  case COACH = 'coach';
  case SUPERVISOR = 'supervisor';
  case MANAGER = 'manager';

  public static function values(): array
  {
    return array_map(fn(self $status) => $status->value, self::cases());
  }
}