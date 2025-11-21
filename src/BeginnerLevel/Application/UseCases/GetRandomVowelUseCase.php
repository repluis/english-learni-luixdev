<?php

declare(strict_types=1);

namespace BeginnerLevel\Application\UseCases;

use BeginnerLevel\Application\DTOs\VowelDTO;
use BeginnerLevel\Domain\Exceptions\VowelException;
use BeginnerLevel\Domain\Repositories\VowelRepositoryInterface;

/**
 * GetRandomVowelUseCase
 *
 * Use case to retrieve a random vowel for practice.
 */
final class GetRandomVowelUseCase
{
    public function __construct(
        private VowelRepositoryInterface $vowelRepository
    ) {
    }

    /**
     * Execute the use case
     *
     * @return VowelDTO
     * @throws VowelException
     */
    public function execute(): VowelDTO
    {
        $vowel = $this->vowelRepository->getRandomForPractice();

        if ($vowel === null) {
            throw VowelException::noVowelsAvailable();
        }

        return $this->mapVowelToDTO($vowel);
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

