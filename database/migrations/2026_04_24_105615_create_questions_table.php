<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained()->onDelete('cascade');
            $table->text('question');
            $table->enum('type', ['qcm', 'vrai_faux', 'ouverte'])->default('ouverte');
            $table->json('options')->nullable(); // pour les QCM
            $table->string('correct_answer')->nullable(); // pour QCM et vrai/faux
            $table->decimal('points', 5, 2)->default(1);
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};