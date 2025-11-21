<?php

declare(strict_types=1);

namespace Words\Domain\Repositories;

use Words\Domain\Entities\Word;

/**
 * WordRepositoryInterface
 * Contract for Word repository implementations
 */
interface WordRepositoryInterface
{
    /**
     * Get all active words
     * @return array<Word>
     */
    public function getAllActive(): array;

    /**
     * Get word by ID
     */
    public function getById(int $id): ?Word;

    /**
     * Get word by English word
     */
    public function getByEnglishWord(string $word): ?Word;

    /**
     * Get words by category
     * @return array<Word>
     */
    public function getByCategory(string $category): array;

    /**
     * Get words by difficulty
     * @return array<Word>
     */
    public function getByDifficulty(string $difficulty): array;

    /**
     * Get featured words
     * @return array<Word>
     */
    public function getFeatured(): array;

    /**
     * Search words by keyword
     * @return array<Word>
     */
    public function search(string $keyword): array;

    /**
     * Get all categories
     * @return array<string>
     */
    public function getAllCategories(): array;

    /**
     * Create new word
     */
    public function create(Word $word): Word;

    /**
     * Update existing word
     */
    public function update(Word $word): Word;

    /**
     * Deactivate word (soft delete)
     */
    public function deactivate(int $id): bool;

    /**
     * Count active words
     */
    public function countActive(): int;

    /**
     * Count by category
     */
    public function countByCategory(string $category): int;
}

