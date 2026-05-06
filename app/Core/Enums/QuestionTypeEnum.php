<?php
namespace App\Core\Enums;

enum QuestionTypeEnum :string
{
  case MULTIPLE_CHOICE = 'multiple_choice';
  case TRUE_FALSE = 'true_false';
  case SHORT_ANSWER = 'short_answer';

  public static function values(): array
  {
    return array_map(fn(self $status) => $status->value, self::cases());
  }
}