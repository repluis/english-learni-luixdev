<?php

declare(strict_types=1);

namespace BeginnerLevel\Domain\Entities;

/**
 * Vowel Entity
 *
 * Represents a vowel in the English learning domain.
 * This entity encapsulates all the business logic related to a vowel.
 */
final class Vowel
{
    private int $id;
    private string $spanishWord;
    private string $englishWord;
    private string $pronunciation;
    private string $phoneticPronunciation;
    private string $category;
    private string $exampleSentence;
    private string $difficulty;
    private string $notes;
    private ?string $imageUrl;
    private bool $isActive;
    private bool $isFeatured;
    private string $createdAt;
    private string $updatedAt;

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

    // Getters
    public function getId(): int
    {
        return $this->id;
    }

    public function getSpanishWord(): string
    {
        return $this->spanishWord;
    }

    public function getEnglishWord(): string
    {
        return $this->englishWord;
    }

    public function getPronunciation(): string
    {
        return $this->pronunciation;
    }

    public function getPhoneticPronunciation(): string
    {
        return $this->phoneticPronunciation;
    }

    public function getCategory(): string
    {
        return $this->category;
    }

    public function getExampleSentence(): string
    {
        return $this->exampleSentence;
    }

    public function getDifficulty(): string
    {
        return $this->difficulty;
    }

    public function getNotes(): string
    {
        return $this->notes;
    }

    public function getImageUrl(): ?string
    {
        return $this->imageUrl;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function isFeatured(): bool
    {
        return $this->isFeatured;
    }

    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): string
    {
        return $this->updatedAt;
    }

    /**
     * Check if the vowel is valid for practice
     */
    public function isValidForPractice(): bool
    {
        return $this->isActive && $this->difficulty === 'beginner';
    }

    /**
     * Get the hint for the vowel (phonetic pronunciation)
     */
    public function getHint(): string
    {
        return $this->phoneticPronunciation;
    }
}

