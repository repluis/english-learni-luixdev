<?php

declare(strict_types=1);

namespace Words\Application\UseCases;

use Words\Application\DTOs\WordDTO;
use Words\Domain\Entities\Word;
use Words\Domain\Exceptions\WordException;
use Words\Domain\Repositories\WordRepositoryInterface;

/**
 * CreateWordUseCase
 * Create a new word in the system
 */
final class CreateWordUseCase
{
    public function __construct(
        private WordRepositoryInterface $wordRepository
    ) {
    }

    /**
     * Execute the use case
     * @param array<string, mixed> $data
     */
    public function execute(array $data): WordDTO
    {
        // Validate required fields
        if (empty($data['english_word']) || empty($data['spanish_word'])) {
            throw WordException::invalidWordData();
        }

        // Check if word already exists
        $existing = $this->wordRepository->getByEnglishWord($data['english_word']);
        if ($existing) {
            throw WordException::wordAlreadyExists($data['english_word']);
        }

        // Create entity
        $word = new Word(
            0,
            $data['spanish_word'],
            $data['english_word'],
            $data['pronunciation'] ?? '',
            $data['category'] ?? 'noun',
            $data['difficulty'] ?? 'beginner',
            $data['example_sentence'] ?? '',
            $data['notes'] ?? '',
            $data['image_url'] ?? null,
            $data['is_active'] ?? true,
            $data['is_featured'] ?? false
        );

        // Persist
        $saved = $this->wordRepository->create($word);

        return $this->mapToDTO($saved);
    }

    private function mapToDTO(Word $word): WordDTO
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

