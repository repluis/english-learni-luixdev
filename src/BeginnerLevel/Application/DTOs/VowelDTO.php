<?php

declare(strict_types=1);

namespace BeginnerLevel\Application\DTOs;

/**
 * VowelDTO
 *
 * Data Transfer Object for Vowel data.
 * Used to transfer vowel information between layers.
 */
final class VowelDTO
{
    public int $id;
    public string $spanishWord;
    public string $englishWord;
    public string $pronunciation;
    public string $phoneticPronunciation;
    public string $category;
    public string $exampleSentence;
    public string $difficulty;
    public string $notes;
    public ?string $imageUrl;
    public bool $isActive;
    public bool $isFeatured;
    public string $createdAt;
    public string $updatedAt;

    public function __construct(
        int $id,
        string $spanishWord,
        string $englishWord,
        string $pronunciation,
        string $phoneticPronunciation,
        string $category,
        string $exampleSentence,
        string $difficulty,
        string $notes,
        ?string $imageUrl = null,
        bool $isActive = true,
        bool $isFeatured = false,
        string $createdAt = '',
        string $updatedAt = ''
    ) {
        $this->id = $id;
        $this->spanishWord = $spanishWord;
        $this->englishWord = $englishWord;
        $this->pronunciation = $pronunciation;
        $this->phoneticPronunciation = $phoneticPronunciation;
        $this->category = $category;
        $this->exampleSentence = $exampleSentence;
        $this->difficulty = $difficulty;
        $this->notes = $notes;
        $this->imageUrl = $imageUrl;
        $this->isActive = $isActive;
        $this->isFeatured = $isFeatured;
        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
    }

    /**
     * Create DTO from array (useful from API responses)
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['id'] ?? 0,
            $data['spanish_word'] ?? '',
            $data['english_word'] ?? '',
            $data['pronunciation'] ?? '',
            $data['phonetic_pronunciation'] ?? $data['pronunciation'] ?? '',
            $data['category'] ?? 'vowels',
            $data['example_sentence'] ?? '',
            $data['difficulty'] ?? 'beginner',
            $data['notes'] ?? '',
            $data['image_url'] ?? null,
            $data['is_active'] ?? true,
            $data['is_featured'] ?? false,
            $data['created_at'] ?? '',
            $data['updated_at'] ?? ''
        );
    }

    /**
     * Convert DTO to array
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'spanish_word' => $this->spanishWord,
            'english_word' => $this->englishWord,
            'pronunciation' => $this->pronunciation,
            'phonetic_pronunciation' => $this->phoneticPronunciation,
            'category' => $this->category,
            'example_sentence' => $this->exampleSentence,
            'difficulty' => $this->difficulty,
            'notes' => $this->notes,
            'image_url' => $this->imageUrl,
            'is_active' => $this->isActive,
            'is_featured' => $this->isFeatured,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ];
    }

    /**
     * Get data for frontend (simplified)
     *
     * @return array<string, mixed>
     */
    public function toFrontendArray(): array
    {
        return [
            'id' => $this->id,
            'spanishWord' => $this->spanishWord,
            'englishWord' => $this->englishWord,
            'pronunciation' => $this->pronunciation,
            'hint' => $this->phoneticPronunciation,
            'exampleSentence' => $this->exampleSentence,
            'difficulty' => $this->difficulty,
        ];
    }
}

