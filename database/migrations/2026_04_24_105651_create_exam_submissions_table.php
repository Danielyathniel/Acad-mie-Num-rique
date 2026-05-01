<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // étudiant
            $table->json('answers'); // réponses de l'étudiant
            $table->decimal('score', 5, 2)->nullable(); // note donnée par l'IA
            $table->text('feedback')->nullable(); // commentaires de l'IA
            $table->enum('status', ['en_attente', 'corrige'])->default('en_attente');
            $table->timestamp('submitted_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_submissions');
    }
};