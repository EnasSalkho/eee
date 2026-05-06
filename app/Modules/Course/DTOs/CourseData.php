<?php

namespace App\Modules\Course\DTOs;

use Illuminate\Http\Request;

class CourseData
{
  public function __construct(
    public string $title,
    public string $type,
    public string $instructor_id,
    public string $status,
    public string $start_date,
    public string $end_date,
    public int $hours,
    public bool $is_archived = false,
    public ?string $description = null
  ) {}

  public static function fromRequest(Request $request): self
  {
    return new self(
      title: $request->input('title'),
      type: $request->input('type'),
      instructor_id: $request->input('instructor_id'),
      status: $request->input('status'),
      start_date: $request->input('start_date'),
      end_date: $request->input('end_date'),
      hours: $request->input('hours'),
      is_archived: $request->input('is_archived', false),
      description: $request->input('description')
    );
  }

  public function toArray(): array
  {
    return [
      'title' => $this->title,
      'type' => $this->type,
      'instructor_id' => $this->instructor_id,
      'status' => $this->status,
      'start_date' => $this->start_date,
      'end_date' => $this->end_date,
      'hours' => $this->hours,
      'is_archived' => $this->is_archived,
      'description' => $this->description
    ];
  }
}