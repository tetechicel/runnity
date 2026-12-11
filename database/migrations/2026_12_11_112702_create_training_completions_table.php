<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_completions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('training_schedule_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->date('scheduled_date');
            $table->timestamp('completed_at');

            $table->timestamps();

            $table->unique([
                'training_schedule_id',
                'scheduled_date'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_completions');
    }
};