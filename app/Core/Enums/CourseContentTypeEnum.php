<?php
namespace App\Core\Enums;

enum CourseContentTypeEnum: string
{
  case VIDEO = 'video';
  case ARTICLE = 'article';
  case QUIZ = 'quiz';

  public static function values(): array
  {
    return array_map(fn(self $status) => $status->value, self::cases());
  }
}