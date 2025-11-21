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
        Schema::create('learning_categories', function (Blueprint $table) {
            // ID Primario
            $table->id();
            
            // ==================== CATEGORÍA ====================
            $table->string('name')->unique();           // Nombre en inglés (Vowels, Alphabet, etc)
            $table->text('description')->nullable();    // Descripción
            $table->string('slug')->unique();           // URL-friendly (vowels, alphabet, etc)
            $table->string('icon')->nullable();         // Emoji o ícono
            
            // ==================== ORDEN Y NIVEL ====================
            $table->integer('order')->default(0);       // Orden de aparición
            $table->string('level')->default('beginner'); // beginner, intermediate, advanced
            
            // ==================== INFORMACIÓN ====================
            $table->integer('total_items')->default(0); // Cantidad total de ítems
            $table->text('image_url')->nullable();      // Imagen de portada
            
            // ==================== ESTADO ====================
            $table->boolean('is_active')->default(true);
            
            // ==================== AUDITORÍA ====================
            $table->timestamps();
            
            // ==================== ÍNDICES ====================
            $table->index(['slug', 'is_active']);
            $table->index(['level', 'is_active']);
            $table->index('order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('learning_categories');
    }
};
