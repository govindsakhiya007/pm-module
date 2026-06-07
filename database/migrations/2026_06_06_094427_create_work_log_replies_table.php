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
        Schema::create('work_log_replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_log_id')
                ->constrained('work_logs')
                ->cascadeOnDelete();
            $table->foreignId('manager_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->text('message');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_log_replies');
    }
};
