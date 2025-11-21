<?php

declare(strict_types=1);

namespace Words\Infrastructure\Repositories;

use App\Models\Vocabulary;
use Words\Domain\Entities\Word;
use Words\Domain\Repositories\WordRepositoryInterface;

/**
 * EloquentWordRepository
 * Concrete implementation using Laravel's Eloquent ORM
 */
final class EloquentWordRepository implements WordRepositoryInterface
{
    /**
     * Get all active words
     * @return array<Word>
     */
    public function getAllActive(): array
    {
        $models = Vocabulary::where('is_active', true)->get();
        return $this->mapModelsToEntities($models);
    }

    /**
     * Get word by ID
     */
    public function getById(int $id): ?Word
    {
        $model = Vocabulary::find($id);
        return $model ? $this->mapModelToEntity($model) : null;
    }

    /**
     * Get word by English word
     */
    public function getByEnglishWord(string $word): ?Word
    {
        $model = Vocabulary::where('english_word', $word)->first();
        return $model ? $this->mapModelToEntity($model) : null;
    }

    /**
     * Get words by category
     * @return array<Word>
     */
    public function getByCategory(string $category): array
    {
        $models = Vocabulary::where('category', $category)
            ->where('is_active', true)
            ->get();
        return $this->mapModelsToEntities($models);
    }

    /**
     * Get words by difficulty
     * @return array<Word>
     */
    public function getByDifficulty(string $difficulty): array
    {
        $models = Vocabulary::where('difficulty', $difficulty)
            ->where('is_active', true)
            ->get();
        return $this->mapModelsToEntities($models);
    }

    /**
     * Get featured words
     * @return array<Word>
     */
    public function getFeatured(): array
    {
        $models = Vocabulary::where('is_active', true)
            ->where('is_featured', true)
            ->get();
        return $this->mapModelsToEntities($models);
    }

    /**
     * Search words by keyword
     * @return array<Word>
     */
    public function search(string $keyword): array
    {
        $models = Vocabulary::where('is_active', true)
            ->where(function($query) use ($keyword) {
                $query->where('english_word', 'like', "%{$keyword}%")
                      ->orWhere('spanish_word', 'like', "%{$keyword}%");
            })
            ->get();
        return $this->mapModelsToEntities($models);
    }

    /**
     * Get all categories
     * @return array<string>
     */
    public function getAllCategories(): array
    {
        return Vocabulary::select('category')
            ->distinct()
            ->where('is_active', true)
            ->pluck('category')
            ->toArray();
    }

    /**
     * Create new word
     */
    public function create(Word $word): Word
    {
        $model = Vocabulary::create([
            'spanish_word' => $word->getSpanishWord(),
            'english_word' => $word->getEnglishWord(),
            'pronunciation' => $word->getPronunciation(),
            'category' => $word->getCategory(),
            'difficulty' => $word->getDifficulty(),
            'example_sentence' => $word->getExampleSentence(),
            'notes' => $word->getNotes(),
            'image_url' => $word->getImageUrl(),
            'is_active' => $word->isActive(),
            'is_featured' => $word->isFeatured(),
        ]);

        return $this->mapModelToEntity($model);
    }

    /**
     * Update existing word
     */
    public function update(Word $word): Word
    {
        $model = Vocabulary::findOrFail($word->getId());
        $model->update([
            'spanish_word' => $word->getSpanishWord(),
            'english_word' => $word->getEnglishWord(),
            'pronunciation' => $word->getPronunciation(),
            'category' => $word->getCategory(),
            'difficulty' => $word->getDifficulty(),
            'example_sentence' => $word->getExampleSentence(),
            'notes' => $word->getNotes(),
            'image_url' => $word->getImageUrl(),
            'is_active' => $word->isActive(),
            'is_featured' => $word->isFeatured(),
        ]);

        return $this->mapModelToEntity($model);
    }

    /**
     * Deactivate word (soft delete)
     */
    public function deactivate(int $id): bool
    {
        $model = Vocabulary::findOrFail($id);
        return $model->update(['is_active' => false]);
    }

    /**
     * Count active words
     */
    public function countActive(): int
    {
        return Vocabulary::where('is_active', true)->count();
    }

    /**
     * Count by category
     */
    public function countByCategory(string $category): int
    {
        return Vocabulary::where('category', $category)
            ->where('is_active', true)
            ->count();
    }

    /**
     * Map Eloquent model to domain entity
     */
    private function mapModelToEntity(Vocabulary $model): Word
    {
        return new Word(
            $model->id,
            $model->spanish_word,
            $model->english_word,
            $model->pronunciation,
            $model->category,
            $model->difficulty,
            $model->example_sentence ?? '',
            $model->notes ?? '',
            $model->image_url,
            (bool) $model->is_active,
            (bool) $model->is_featured,
            $model->created_at->toIso8601String(),
            $model->updated_at->toIso8601String()
        );
    }

    /**
     * Map collection of models to entities
     * @return array<Word>
     */
    private function mapModelsToEntities($models): array
    {
        return $models->map(fn(Vocabulary $model) => $this->mapModelToEntity($model))->toArray();
    }
}

