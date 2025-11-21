<?php

declare(strict_types=1);

namespace BeginnerLevel\Domain\Repositories;

use BeginnerLevel\Domain\Entities\Vowel;

/**
 * VowelRepositoryInterface
 *
 * Contract for Vowel repository implementations.
 * Defines all the methods needed to persist and retrieve Vowel entities.
 */
interface VowelRepositoryInterface
{
    /**
     * Get all active vowels
     *
     * @return array<Vowel>
     */
    public function getAllActive(): array;

    /**
     * Get featured vowels
     *
     * @return array<Vowel>
     */
    public function getFeatured(): array;

    /**
     * Get vowel by ID
     */
    public function getById(int $id): ?Vowel;

    /**
     * Get vowel by English word
     */
    public function getByEnglishWord(string $word): ?Vowel;

    /**
     * Get random vowel for practice
     */
    public function getRandomForPractice(): ?Vowel;

    /**
     * Get vowels by difficulty level
     *
     * @return array<Vowel>
     */
    public function getByDifficulty(string $difficulty): array;

    /**
     * Count active vowels
     */
    public function countActive(): int;
}

