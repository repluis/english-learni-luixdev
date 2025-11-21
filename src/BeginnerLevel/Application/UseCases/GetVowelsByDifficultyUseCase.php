<?php

declare(strict_types=1);

namespace BeginnerLevel\Application\UseCases;

use BeginnerLevel\Application\DTOs\VowelDTO;
use BeginnerLevel\Domain\Exceptions\VowelException;
use BeginnerLevel\Domain\Repositories\VowelRepositoryInterface;

/**
 * GetVowelsByDifficultyUseCase
 *
 * Use case to retrieve vowels by difficulty level.
 */
final class GetVowelsByDifficultyUseCase
{
    public function __construct(
        private VowelRepositoryInterface $vowelRepository
    ) {
    }

    /**
     * Execute the use case
     *
     * @param string $difficulty
     * @return array<VowelDTO>
     * @throws VowelException
     */
    public function execute(string $difficulty): array
    {
        $validDifficulties = ['beginner', 'intermediate', 'advanced'];

        if (!in_array($difficulty, $validDifficulties, true)) {
            throw VowelException::invalidDifficulty($difficulty);
        }

        $vowels = $this->vowelRepository->getByDifficulty($difficulty);

        if (empty($vowels)) {
            throw VowelException::noVowelsAvailable();
        }

        return array_map(
            fn($vowel) => $this->mapVowelToDTO($vowel),
            $vowels
        );
    }

    /**
     * Map domain entity to DTO
     */
    private function mapVowelToDTO($vowel): VowelDTO
    {
        return new VowelDTO(
            $vowel->getId(),
            $vowel->getSpanishWord(),
            $vowel->getEnglishWord(),
            $vowel->getPronunciation(),
            $vowel->getPhoneticPronunciation(),
            $vowel->getCategory(),
            $vowel->getExampleSentence(),
            $vowel->getDifficulty(),
            $vowel->getNotes(),
            $vowel->getImageUrl(),
            $vowel->isActive(),
            $vowel->isFeatured(),
            $vowel->getCreatedAt(),
            $vowel->getUpdatedAt()
        );
    }
}

