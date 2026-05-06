<?php

namespace App\Core\Enums;

enum EnrollmentStatusEnum: string
{
  case PENDING = 'pending';
  case ACTIVE = 'active';
  case COMPLETED = 'completed';
  case CANCELLED = 'cancelled';

  public static function values(): array
  {
    return array_map(fn(self $status) => $status->value, self::cases());
  }
}