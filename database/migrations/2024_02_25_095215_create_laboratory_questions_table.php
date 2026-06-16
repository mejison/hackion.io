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
        Schema::create('laboratory_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(\App\Models\Laboratory::class)
                ->constrained()
                ->cascadeOnDelete();
            $table->string('question');
            $table->text('answers');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laboratory_questions');
    }
};
