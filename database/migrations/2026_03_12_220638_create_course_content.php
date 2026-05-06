<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Core\Enums\CourseContentTypeEnum;

return new class extends Migration
{
  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create('course_content', function (Blueprint $table) {
      $table->id();
      $table->string('title');
      $table->foreignId('course_id')->constrained()->onDelete('cascade');
      $table->enum(
        'content_type',
        CourseContentTypeEnum::values())
        ->default(CourseContentTypeEnum::VIDEO->value);
      $table->text('content_url'); // URL to the content (e.g., video)
      $table->string('order_index');
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('course_content');
  }
};