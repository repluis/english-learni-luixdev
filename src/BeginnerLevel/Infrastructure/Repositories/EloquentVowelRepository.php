<?php

declare(strict_types=1);

namespace BeginnerLevel\Infrastructure\Repositories;

use App\Models\Vocabulary;
use BeginnerLevel\Domain\Entities\Vowel;
use BeginnerLevel\Domain\Repositories\VowelRepositoryInterface;

/**
 * EloquentVowelRepository
 *
 * Concrete implementation of VowelRepositoryInterface using Laravel's Eloquent ORM.
 */
final class EloquentVowelRepository implements VowelRepositoryInterface
{
    private const VOWEL_CATEGORY = 'vowels';

    /**
     * Get all active vowels
     *
     * @return array<Vowel>
     */
    public function getAllActive(): array
    {
        $models = Vocabulary::where('category', self::VOWEL_CATEGORY)
            ->where('is_active', true)
            ->get();

        return $this->mapModelsToEntities($models);
    }

    /**
     * Get featured vowels
     *
     * @return array<Vowel>
     */
    public function getFeatured(): array
    {
        $models = Vocabulary::where('category', self::VOWEL_CATEGORY)
            ->where('is_active', true)
            ->where('is_featured', true)
            ->get();

        return $this->mapModelsToEntities($models);
    }

    /**
     * Get vowel by ID
     */
    public function getById(int $id): ?Vowel
    {
        $model = Vocabulary::where('category', self::VOWEL_CATEGORY)
            ->find($id);

        return $model ? $this->mapModelToEntity($model) : null;
    }

    /**
     * Get vowel by English word
     */
    public function getByEnglishWord(string $word): ?Vowel
    {
        $model = Vocabulary::where('category', self::VOWEL_CATEGORY)
            ->where('english_word', $word)
            ->first();

        return $model ? $this->mapModelToEntity($model) : null;
    }

    /**
     * Get random vowel for practice
     */
    public function getRandomForPractice(): ?Vowel
    {
        $model = Vocabulary::where('category', self::VOWEL_CATEGORY)
            ->where('is_active', true)
            ->inRandomOrder()
            ->first();

        return $model ? $this->mapModelToEntity($model) : null;
    }

    /**
     * Get vowels by difficulty level
     *
     * @return array<Vowel>
     */
    public function getByDifficulty(string $difficulty): array
    {
        $models = Vocabulary::where('category', self::VOWEL_CATEGORY)
            ->where('difficulty', $difficulty)
            ->where('is_active', true)
            ->get();

        return $this->mapModelsToEntities($models);
    }

    /**
     * Count active vowels
     */
    public function countActive(): int
    {
        return Vocabulary::where('category', self::VOWEL_CATEGORY)
            ->where('is_active', true)
            ->count();
    }

    /**
     * Map single Eloquent model to domain entity
     */
    private function mapModelToEntity(Vocabulary $model): Vowel
    {
        return new Vowel(
            $model->id,
            $model->spanish_word,
            $model->english_word,
            $model->pronunciation,
            $model->notes ?? $model->pronunciation, // Use notes as phonetic pronunciation
            $model->category,
            $model->example_sentence ?? '',
            $model->difficulty,
            $model->notes ?? '',
            $model->image_url,
            (bool) $model->is_active,
            (bool) $model->is_featured,
            $model->created_at->toIso8601String(),
            $model->updated_at->toIso8601String()
        );
    }

    /**
     * Map collection of Eloquent models to domain entities
     *
     * @param mixed $models
     * @return array<Vowel>
     */
    private function mapModelsToEntities($models): array
    {
        return $models->map(fn(Vocabulary $model) => $this->mapModelToEntity($model))->toArray();
    }
}

