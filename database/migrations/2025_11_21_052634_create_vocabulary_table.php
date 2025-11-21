<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     * Ejecutar las migraciones
     */
    public function up(): void
    {
        Schema::create('vocabulary', function (Blueprint $table) {
            // ID Primario
            $table->id();
            
            // ==================== PALABRAS PRINCIPALES ====================
            $table->string('spanish_word')->unique();          // Palabra en español (único)
            $table->string('english_word')->unique();          // Traducción a inglés (único)
            $table->string('pronunciation')->nullable();        // Pronunciación (ej: /ˈæpəl/)
            
            // ==================== CATEGORÍA ====================
            $table->string('category');                         // Categoría (noun, verb, adjective, etc.)
            // Valores: 'noun', 'verb', 'adjective', 'adverb', 'preposition', 'conjunction', 'pronoun', 'article'
            
            // ==================== FORMAS VERBALES ====================
            $table->string('infinitive_form')->nullable();      // Forma infinitiva (to + verb)
            $table->string('present_form')->nullable();         // Forma presente (base form)
            $table->string('past_form')->nullable();            // Forma pasada (past tense)
            $table->string('future_form')->nullable();          // Forma futura (will + verb)
            $table->string('present_continuous')->nullable();   // Presente continuo (-ing)
            $table->string('past_continuous')->nullable();      // Pasado continuo (was/were + -ing)
            $table->string('present_perfect')->nullable();      // Presente perfecto (has/have + past participle)
            $table->string('past_perfect')->nullable();         // Pasado perfecto (had + past participle)
            
            // ==================== INFORMACIÓN ADICIONAL ====================
            $table->text('example_sentence')->nullable();       // Oración de ejemplo
            $table->string('difficulty')->default('beginner');  // Nivel de dificultad
            // Valores: 'beginner', 'intermediate', 'advanced'
            
            $table->text('notes')->nullable();                  // Notas adicionales
            $table->string('image_url')->nullable();            // URL de imagen (opcional)
            
            // ==================== CAMPOS OBLIGATORIOS ====================
            $table->boolean('is_active')->default(true);        // Si la palabra está activa
            $table->boolean('is_featured')->default(false);     // Si es destacada
            
            // ==================== AUDITORÍA ====================
            $table->timestamps();                               // created_at, updated_at
            
            // ==================== ÍNDICES ====================
            $table->index(['category', 'is_active']);
            $table->index(['difficulty', 'is_active']);
            $table->fullText(['spanish_word', 'english_word']); // Búsqueda full-text
        });
    }

    /**
     * Reverse the migrations.
     * Revertir las migraciones
     */
    public function down(): void
    {
        Schema::dropIfExists('vocabulary');
    }
};
