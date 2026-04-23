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
        Schema::create('responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('questionnaire_id')->constrained('questionnaires')->cascadeOnDelete();
            $table->string('session_id')->unique()->comment('To keep responder anonymous but prevent duplicate submissions in same session');
            $table->string('faculty_code');
            $table->string('study_program_code');
            $table->string('academic_year')->nullable()->comment('Ex: 2024/2025');
            $table->string('semester')->nullable()->comment('Ex: Ganjil / Genap');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('responses');
    }
};
