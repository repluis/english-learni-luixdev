<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vowel extends Model
{
    protected $table = 'vowels';

    protected $fillable = [
        'letter',
        'uppercase_letter',
        'lowercase_letter',
        'pronunciation',
        'pronunciation_phonetic',
        'example_word',
        'example_sentence',
        'audio_url',
        'order',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Scope: Get only active vowels
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Get by letter
     */
    public function scopeByLetter($query, string $letter)
    {
        return $query->where('letter', strtoupper($letter))->first();
    }

    /**
     * Get all vowels ordered
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->get();
    }

    /**
     * Get vowel formatted data
     */
    public function getFormattedData(): array
    {
        return [
            'id' => $this->id,
            'letter' => $this->letter,
            'uppercase' => $this->uppercase_letter,
            'lowercase' => $this->lowercase_letter,
            'pronunciation' => $this->pronunciation,
            'pronunciationPhonetic' => $this->pronunciation_phonetic,
            'exampleWord' => $this->example_word,
            'exampleSentence' => $this->example_sentence,
            'audioUrl' => $this->audio_url,
            'order' => $this->order,
        ];
    }
}

