<?php

declare(strict_types=1);

namespace Words\Application\DTOs;

/**
 * WordDTO
 * Data Transfer Object for Word
 */
final class WordDTO
{
    public int $id;
    public string $spanishWord;
    public string $englishWord;
    public string $pronunciation;
    public string $category;
    public string $difficulty;
    public string $exampleSentence;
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
        string $category,
        string $difficulty,
        string $exampleSentence,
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
        $this->category = $category;
        $this->difficulty = $difficulty;
        $this->exampleSentence = $exampleSentence;
        $this->notes = $notes;
        $this->imageUrl = $imageUrl;
        $this->isActive = $isActive;
        $this->isFeatured = $isFeatured;
        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
    }

    /**
     * Create DTO from array
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['id'] ?? 0,
            $data['spanish_word'] ?? '',
            $data['english_word'] ?? '',
            $data['pronunciation'] ?? '',
            $data['category'] ?? '',
            $data['difficulty'] ?? 'beginner',
            $data['example_sentence'] ?? '',
            $data['notes'] ?? '',
            $data['image_url'] ?? null,
            $data['is_active'] ?? true,
            $data['is_featured'] ?? false,
            $data['created_at'] ?? '',
            $data['updated_at'] ?? ''
        );
    }

    /**
     * Convert to array
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'spanish_word' => $this->spanishWord,
            'english_word' => $this->englishWord,
            'pronunciation' => $this->pronunciation,
            'category' => $this->category,
            'difficulty' => $this->difficulty,
            'example_sentence' => $this->exampleSentence,
            'notes' => $this->notes,
            'image_url' => $this->imageUrl,
            'is_active' => $this->isActive,
            'is_featured' => $this->isFeatured,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ];
    }

    /**
     * Convert to frontend array
     * @return array<string, mixed>
     */
    public function toFrontendArray(): array
    {
        return [
            'id' => $this->id,
            'spanishWord' => $this->spanishWord,
            'englishWord' => $this->englishWord,
            'pronunciation' => $this->pronunciation,
            'category' => $this->category,
            'difficulty' => $this->difficulty,
            'exampleSentence' => $this->exampleSentence,
            'notes' => $this->notes,
            'imageUrl' => $this->imageUrl,
            'isActive' => $this->isActive,
            'isFeatured' => $this->isFeatured,
        ];
    }
}

