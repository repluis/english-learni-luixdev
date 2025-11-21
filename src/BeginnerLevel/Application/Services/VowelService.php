<?php

declare(strict_types=1);

namespace BeginnerLevel\Application\Services;

use BeginnerLevel\Application\DTOs\VowelDTO;
use BeginnerLevel\Application\UseCases\GetRandomVowelUseCase;
use BeginnerLevel\Application\UseCases\GetVowelsByDifficultyUseCase;
use BeginnerLevel\Domain\Exceptions\VowelException;

/**
 * VowelService
 *
 * Application service that orchestrates vowel-related operations.
 * Acts as a facade for use cases.
 */
final class VowelService
{
    public function __construct(
        private GetVowelsByDifficultyUseCase $getVowelsByDifficultyUseCase,
        private GetRandomVowelUseCase $getRandomVowelUseCase
    ) {
    }

    /**
     * Get vowels by difficulty level
     *
     * @param string $difficulty
     * @return array<VowelDTO>
     * @throws VowelException
     */
    public function getVowelsByDifficulty(string $difficulty): array
    {
        return $this->getVowelsByDifficultyUseCase->execute($difficulty);
    }

    /**
     * Get a random vowel for practice
     *
     * @return VowelDTO
     * @throws VowelException
     */
    public function getRandomVowel(): VowelDTO
    {
        return $this->getRandomVowelUseCase->execute();
    }

    /**
     * Get beginner level vowels (convenience method)
     *
     * @return array<VowelDTO>
     * @throws VowelException
     */
    public function getBeginnerVowels(): array
    {
        return $this->getVowelsByDifficulty('beginner');
    }
}

