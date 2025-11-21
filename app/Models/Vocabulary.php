<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vocabulary extends Model
{
    /**
     * The table associated with the model
     */
    protected $table = 'vocabulary';

    /**
     * The attributes that are mass assignable
     */
    protected $fillable = [
        'spanish_word',
        'english_word',
        'pronunciation',
        'category',
        'infinitive_form',
        'present_form',
        'past_form',
        'future_form',
        'present_continuous',
        'past_continuous',
        'present_perfect',
        'past_perfect',
        'example_sentence',
        'difficulty',
        'notes',
        'image_url',
        'is_active',
        'is_featured',
    ];

    /**
     * The attributes that should be cast
     */
    protected $casts = [
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Constantes para categorías
     */
    public const CATEGORIES = [
        'vowels' => 'Vowels',
        'noun' => 'Noun',
        'verb' => 'Verb',
        'adjective' => 'Adjective',
        'adverb' => 'Adverb',
        'preposition' => 'Preposition',
        'conjunction' => 'Conjunction',
        'pronoun' => 'Pronoun',
        'article' => 'Article',
    ];

    /**
     * Constantes para niveles de dificultad
     */
    public const DIFFICULTIES = [
        'beginner' => 'Beginner',
        'intermediate' => 'Intermediate',
        'advanced' => 'Advanced',
    ];

    /**
     * Scope: Obtener palabras activas
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Obtener palabras destacadas
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope: Filtrar por categoría
     */
    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope: Filtrar por nivel de dificultad
     */
    public function scopeByDifficulty($query, string $difficulty)
    {
        return $query->where('difficulty', $difficulty);
    }

    /**
     * Scope: Buscar por palabra
     */
    public function scopeSearchWord($query, string $search)
    {
        return $query->where('spanish_word', 'LIKE', "%{$search}%")
                     ->orWhere('english_word', 'LIKE', "%{$search}%");
    }

    /**
     * Obtener todas las formas verbales
     */
    public function getVerbForms(): array
    {
        return [
            'infinitive' => $this->infinitive_form,
            'present' => $this->present_form,
            'past' => $this->past_form,
            'future' => $this->future_form,
            'present_continuous' => $this->present_continuous,
            'past_continuous' => $this->past_continuous,
            'present_perfect' => $this->present_perfect,
            'past_perfect' => $this->past_perfect,
        ];
    }

    /**
     * Verificar si es un verbo
     */
    public function isVerb(): bool
    {
        return $this->category === 'verb';
    }

    /**
     * Verificar si es un sustantivo
     */
    public function isNoun(): bool
    {
        return $this->category === 'noun';
    }

    /**
     * Verificar si es un adjetivo
     */
    public function isAdjective(): bool
    {
        return $this->category === 'adjective';
    }
}

