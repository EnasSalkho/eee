<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create('evaluations', function (Blueprint $table) {
      $table->id();
      $table->foreignUuid('user_id')
        ->constrained('users')
        ->cascadeOnDelete();
      $table->foreignId('course_id')->constrained()->onDelete('cascade');
      $table->date('submitted_at');
      $table->integer('stars')->default(0);
      $table->text('comment')->nullable();
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('evaluations');
  }
};