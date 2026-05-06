<?php

namespace App\Modules\Course\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Modules\User\Http\Resources\UserResource;

class CourseResource extends JsonResource
{
  /**
   * Transform the resource into an array.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return array
   */
  public function toArray($request)
  {
    return [
      'id' => $this->id,
      'name' => $this->name,
      'description' => $this->description,
      'outcomes' => $this->outcomes,
      'requirements' => $this->requirements,
      'type' => $this->type,
      'created_at' => $this->created_at,
      'updated_at' => $this->updated_at,
      'instructor' => new UserResource($this->instructor),
      'hours' => $this->hours,
      'start_date' => $this->start_date,
      'end_date' => $this->end_date,
      'status' => $this->status,
      'is_archived' => $this->is_archived,
    ];
  }
}
