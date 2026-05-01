<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // professeur
            $table->string('title');
            $table->text('description')->nullable();
            $table->text('correction') ->nullable(); // corrigé type pour l'IA
            $table->integer('duration')->default(60); // en minutes
            $table->decimal('pass_score', 5, 2)->default(50); // note de passage
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exams');
    }
};