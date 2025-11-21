<?php

declare(strict_types=1);

namespace BeginnerLevel\Domain\Exceptions;

use Exception;

/**
 * VowelException
 *
 * Base exception for Vowel domain errors.
 */
class VowelException extends Exception
{
    public static function notFound(int $id): self
    {
        return new self("Vowel with ID {$id} not found.");
    }

    public static function invalidDifficulty(string $difficulty): self
    {
        return new self("Invalid difficulty level: {$difficulty}");
    }

    public static function noVowelsAvailable(): self
    {
        return new self("No vowels available for practice.");
    }

    public static function invalidPronunciation(string $pronunciation): self
    {
        return new self("Invalid pronunciation format: {$pronunciation}");
    }
}

