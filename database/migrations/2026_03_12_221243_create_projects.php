<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Core\Enums\ProjectStatusEnum;

return new class extends Migration
{
  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create('projects', function (Blueprint $table) {
      $table->id();
      $table->string('title');
      $table->string('description');
      $table->string('location')->nullable();
      $table->foreignUuid('user_id')
        ->constrained('users')
        ->cascadeOnDelete();
      $table->enum(
        'status',
        ProjectStatusEnum::values()
      )->default(ProjectStatusEnum::PENDING->value);
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('projects');
  }
};
