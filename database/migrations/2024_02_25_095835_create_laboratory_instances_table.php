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
        Schema::create('laboratory_instances', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(\App\Models\Laboratory::class)
                ->constrained()
                ->cascadeOnDelete();
            $table->foreignIdFor(\App\Models\User::class)
                ->constrained()
                ->cascadeOnDelete();
            $table->string('stack_name');
            $table->string('ip_address');
            $table->string('usertxt_flag');
            $table->string('roottxt_flag');
            $table->boolean('user_flag_solved')->nullable();
            $table->boolean('root_flag_solved')->nullable();
            $table->timestamp('deadline_at');
            $table->text('guided_answers')->nullable();
            $table->boolean('vm_stopped')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laboratory_instances');
    }
};
