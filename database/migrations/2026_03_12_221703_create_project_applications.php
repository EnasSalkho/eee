<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Core\Enums\ProjectApplicationStatusEnum;

return new class extends Migration
{
  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create('project_applications', function (Blueprint $table) {
      $table->id();
      $table->foreignId('project_id')->constrained()->onDelete('cascade');
      $table->foreignUuid('user_id')
        ->constrained('users')
        ->cascadeOnDelete();
      $table->enum('status',
        ProjectApplicationStatusEnum::values())
        ->default(ProjectApplicationStatusEnum::PENDING->value);
      $table->text('notes')->nullable();
      $table->date('submitted_at')->nullable();
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('project_applications');
  }
};