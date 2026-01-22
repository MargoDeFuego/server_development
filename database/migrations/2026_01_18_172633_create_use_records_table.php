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
     Schema::create('use_records', function (Blueprint $table) {
    $table->id();

    $table->foreignId('thing_id')
          ->constrained('things')
          ->cascadeOnDelete();

    $table->foreignId('place_id')
          ->constrained('places')
          ->cascadeOnDelete();

    $table->foreignId('user_id')
          ->constrained('users')
          ->cascadeOnDelete();

    $table->unsignedInteger('amount')->default(1);

    $table->timestamps();

    $table->unique(['thing_id', 'place_id', 'user_id']);
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('use_records');
    }
};
