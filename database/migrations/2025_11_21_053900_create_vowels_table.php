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
        Schema::create('vowels', function (Blueprint $table) {
            // ID Primario
            $table->id();
            
            // ==================== VOCAL ====================
            $table->string('letter')->unique();             // A, E, I, O, U
            $table->string('uppercase_letter')->unique();   // A, E, I, O, U (mayúscula)
            $table->string('lowercase_letter')->unique();   // a, e, i, o, u (minúscula)
            
            // ==================== PRONUNCIACIÓN ====================
            $table->string('pronunciation');                // /eɪ/, /i:/, /aɪ/, /oʊ/, /juː/
            $table->string('pronunciation_phonetic');       // ay, ee, eye, oh, you (texto simple)
            $table->text('example_word');                   // Palabra de ejemplo
            $table->text('example_sentence');               // Oración de ejemplo
            
            // ==================== AUDIO ====================
            $table->string('audio_url')->nullable();        // URL del audio
            
            // ==================== INFORMACIÓN ====================
            $table->integer('order')->default(0);           // Orden (1=A, 2=E, 3=I, 4=O, 5=U)
            $table->text('description')->nullable();        // Descripción
            
            // ==================== ESTADO ====================
            $table->boolean('is_active')->default(true);
            
            // ==================== AUDITORÍA ====================
            $table->timestamps();
            
            // ==================== ÍNDICES ====================
            $table->index(['letter', 'is_active']);
            $table->index('order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vowels');
    }
};
