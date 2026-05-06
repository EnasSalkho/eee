<?php

namespace App\Modules\Course\Model;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Modules\User\Models\User;

class Course extends Model
{
  use CrudTrait;
  use HasFactory;

  protected $table = 'courses';
  protected $guarded = ['id'];

protected $fillable = [
    'title',
    'type',
    'instructor_id',
    'status',
    'start_date',
    'end_date',
    'hours',
    'is_archived',
    'description',
    'requirements',
    'outcomes',
];


  public function instructor()
{
    return $this->belongsTo(User::class);
}
}