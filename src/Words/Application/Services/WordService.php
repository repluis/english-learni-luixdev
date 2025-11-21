<?php

declare(strict_types=1);

namespace Words\Application\Services;

use Words\Application\DTOs\WordDTO;
use Words\Application\UseCases\CreateWordUseCase;
use Words\Application\UseCases\DeactivateWordUseCase;
use Words\Application\UseCases\GetAllCategoriesUseCase;
use Words\Application\UseCases\GetWordsByCategoryUseCase;
use Words\Domain\Exceptions\WordException;
use Words\Domain\Repositories\WordRepositoryInterface;

/**
 * WordService
 * Application service that orchestrates word operations
 */
final class WordService
{
    public function __construct(
        private GetWordsByCategoryUseCase $getWordsByCategoryUseCase,
        private GetAllCategoriesUseCase $getAllCategoriesUseCase,
        private CreateWordUseCase $createWordUseCase,
        private DeactivateWordUseCase $deactivateWordUseCase,
        private WordRepositoryInterface $wordRepository
    ) {
    }

    /**
     * Get words by category
     * @param string $category
     * @return array<WordDTO>
     */
    public function getWordsByCategory(string $category): array
    {
        return $this->getWordsByCategoryUseCase->execute($category);
    }

    /**
     * Get all categories
     * @return array<string>
     */
    public function getAllCategories(): array
    {
        return $this->getAllCategoriesUseCase->execute();
    }

    /**
     * Get word by ID
     * @param int $id
     */
    public function getWordById(int $id): WordDTO
    {
        $word = $this->wordRepository->getById($id);
        if (!$word) {
            throw WordException::notFound($id);
        }

        return new WordDTO(
            $word->getId(),
            $word->getSpanishWord(),
            $word->getEnglishWord(),
            $word->getPronunciation(),
            $word->getCategory(),
            $word->getDifficulty(),
            $word->getExampleSentence(),
            $word->getNotes(),
            $word->getImageUrl(),
            $word->isActive(),
            $word->isFeatured(),
            $word->getCreatedAt(),
            $word->getUpdatedAt()
        );
    }

    /**
     * Search words
     * @param string $keyword
     * @return array<WordDTO>
     */
    public function searchWords(string $keyword): array
    {
        if (empty($keyword)) {
            throw WordException::emptySearchTerm();
        }

        $words = $this->wordRepository->search($keyword);
        
        return array_map(
            fn($word) => new WordDTO(
                $word->getId(),
                $word->getSpanishWord(),
                $word->getEnglishWord(),
                $word->getPronunciation(),
                $word->getCategory(),
                $word->getDifficulty(),
                $word->getExampleSentence(),
                $word->getNotes(),
                $word->getImageUrl(),
                $word->isActive(),
                $word->isFeatured(),
                $word->getCreatedAt(),
                $word->getUpdatedAt()
            ),
            $words
        );
    }

    /**
     * Create new word
     * @param array<string, mixed> $data
     */
    public function createWord(array $data): WordDTO
    {
        return $this->createWordUseCase->execute($data);
    }

    /**
     * Deactivate word (soft delete)
     * @param int $wordId
     */
    public function deactivateWord(int $wordId): bool
    {
        return $this->deactivateWordUseCase->execute($wordId);
    }

    /**
     * Get featured words
     * @return array<WordDTO>
     */
    public function getFeaturedWords(): array
    {
        $words = $this->wordRepository->getFeatured();
        
        return array_map(
            fn($word) => new WordDTO(
                $word->getId(),
                $word->getSpanishWord(),
                $word->getEnglishWord(),
                $word->getPronunciation(),
                $word->getCategory(),
                $word->getDifficulty(),
                $word->getExampleSentence(),
                $word->getNotes(),
                $word->getImageUrl(),
                $word->isActive(),
                $word->isFeatured(),
                $word->getCreatedAt(),
                $word->getUpdatedAt()
            ),
            $words
        );
    }

    /**
     * Get all active words
     * @return array<WordDTO>
     */
    public function getAllActiveWords(): array
    {
        $words = $this->wordRepository->getAllActive();
        
        return array_map(
            fn($word) => new WordDTO(
                $word->getId(),
                $word->getSpanishWord(),
                $word->getEnglishWord(),
                $word->getPronunciation(),
                $word->getCategory(),
                $word->getDifficulty(),
                $word->getExampleSentence(),
                $word->getNotes(),
                $word->getImageUrl(),
                $word->isActive(),
                $word->isFeatured(),
                $word->getCreatedAt(),
                $word->getUpdatedAt()
            ),
            $words
        );
    }
}

