<?php

declare(strict_types=1);

namespace Words\Domain\Entities;

/**
 * Word Entity
 * Represents a word in the vocabulary system
 */
final class Word
{
    private int $id;
    private string $spanishWord;
    private string $englishWord;
    private string $pronunciation;
    private string $category;
    private string $difficulty;
    private string $exampleSentence;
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

    // Getters
    public function getId(): int { return $this->id; }
    public function getSpanishWord(): string { return $this->spanishWord; }
    public function getEnglishWord(): string { return $this->englishWord; }
    public function getPronunciation(): string { return $this->pronunciation; }
    public function getCategory(): string { return $this->category; }
    public function getDifficulty(): string { return $this->difficulty; }
    public function getExampleSentence(): string { return $this->exampleSentence; }
    public function getNotes(): string { return $this->notes; }
    public function getImageUrl(): ?string { return $this->imageUrl; }
    public function isActive(): bool { return $this->isActive; }
    public function isFeatured(): bool { return $this->isFeatured; }
    public function getCreatedAt(): string { return $this->createdAt; }
    public function getUpdatedAt(): string { return $this->updatedAt; }

    public function isValid(): bool
    {
        return $this->isActive && !empty($this->englishWord);
    }

    public function deactivate(): void
    {
        $this->isActive = false;
    }

    public function activate(): void
    {
        $this->isActive = true;
    }
}

