<?php
namespace App\Core\Enums;

enum CourseTypeEnum : string
{
  case ONLINE = 'online';
  case OFFLINE = 'offline';
  case HYBRID = 'hybrid';

  public static function values(): array
  {
    return array_map(fn(self $status) => $status->value, self::cases());
  }
}
