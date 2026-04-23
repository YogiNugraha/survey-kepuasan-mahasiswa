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
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('segment_id')->constrained('question_segments')->cascadeOnDelete();
            $table->text('question_text');
            $table->string('help_text')->nullable();
            $table->string('placeholder')->nullable();
            $table->enum('type', [
                'radio',
                'checkbox',
                'text',
                'textarea',
                'select',
                'number',
                'email',
                'date'
            ])->default('radio');
            $table->boolean('is_required')->default(true);
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
