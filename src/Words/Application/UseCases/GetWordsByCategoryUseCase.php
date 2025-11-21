<?php

declare(strict_types=1);

namespace Words\Application\UseCases;

use Words\Application\DTOs\WordDTO;
use Words\Domain\Exceptions\WordException;
use Words\Domain\Repositories\WordRepositoryInterface;

/**
 * GetWordsByCategoryUseCase
 * Retrieve words filtered by category
 */
final class GetWordsByCategoryUseCase
{
    public function __construct(
        private WordRepositoryInterface $wordRepository
    ) {
    }

    /**
     * Execute the use case
     * @param string $category
     * @return array<WordDTO>
     */
    public function execute(string $category): array
    {
        if (empty($category)) {
            throw WordException::invalidCategory($category);
        }

        $words = $this->wordRepository->getByCategory($category);

        return array_map(
            fn($word) => $this->mapToDTO($word),
            $words
        );
    }

    private function mapToDTO($word): WordDTO
    {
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
}

