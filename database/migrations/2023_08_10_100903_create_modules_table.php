<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('short_description');
            $table->text('full_description');
            $table->string('slug')->unique();
            $table->string('picture');
            $table->unsignedBigInteger('author_id');
            $table->unsignedBigInteger('category_id')->nullable();;
            $table->unsignedBigInteger('course_id');
            $table->unsignedBigInteger('level_id');
            $table->boolean('active');
            $table->unsignedInteger('duration_minutes')->nullable();
            $table->unsignedInteger('votes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('author_id')->references('id')->on('users');
            $table->foreign('course_id')->references('id')->on('courses');
            $table->foreign('category_id')->references('id')->on('categories');
            $table->foreign('level_id')->references('id')->on('levels');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};
