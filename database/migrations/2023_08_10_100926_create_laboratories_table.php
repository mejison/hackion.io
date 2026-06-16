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
        Schema::create('laboratories', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('short_description');
            $table->text('full_description');
            $table->string('picture');
            $table->unsignedInteger('points');
            $table->unsignedBigInteger('category_id')->nullable();;
            $table->boolean('active');
            $table->string('os');
            $table->string('difficulty');
            $table->string('challenge_id')->nullable();
            $table->float('rating')->nullable();
            $table->unsignedInteger('votes')->nullable();
            $table->float('resolutions')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laboratories');
    }
};
