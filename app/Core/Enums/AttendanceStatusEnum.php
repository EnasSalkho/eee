<?php
namespace App\Core\Enums;

enum AttendanceStatusEnum: string
{
  case PRESENT = 'present';
  case ABSENT = 'absent';
  case LATE = 'late';

  public static function values(): array
  {
    return array_map(fn(self $status) => $status->value, self::cases());
  }
}
