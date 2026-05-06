<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Core\Enums\CourseStatusEnum;
use App\Core\Enums\CourseTypeEnum;

return new class extends Migration
{
  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create('courses',function(Blueprint $table){
      $table->id();
      $table->string('title');
      $table->enum(
        'type',
        CourseTypeEnum::values()
      )->default(CourseTypeEnum::ONLINE->value);
      $table->foreignUuid('instructor_id')
        ->constrained('users')
        ->cascadeOnDelete();
      $table->enum(
        'status',
        CourseStatusEnum::values()
      )->default(CourseStatusEnum::PENDING->value);
      $table->date('start_date');
      $table->date('end_date');
      $table->boolean("is_archived")->default(false);
      $table->string('hours');
      $table->text('description');
      $table->string('requirements')->nullable();
      $table->string('outcomes')->nullable();
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('courses');
  }
};