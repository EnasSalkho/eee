<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Core\Enums\EnrollmentStatusEnum;

return new class extends Migration
{
  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create('enrollments', function (Blueprint $table) {
      $table->id();
      $table->foreignUuid('user_id')
        ->constrained('users')
        ->cascadeOnDelete();
      $table->foreignId('course_id')->constrained()->onDelete('cascade');
      $table->integer('progress')->default(0);
      $table->enum(
        'status',
        EnrollmentStatusEnum::values()
      )->default(EnrollmentStatusEnum::PENDING->value);
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('enrollments');
  }
};
