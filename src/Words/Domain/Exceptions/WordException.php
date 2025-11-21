<?php

declare(strict_types=1);

namespace Words\Domain\Exceptions;

use Exception;

/**
 * WordException
 * Base exception for Word domain errors
 */
class WordException extends Exception
{
    public static function notFound(int $id): self
    {
        return new self("Word with ID {$id} not found.");
    }

    public static function invalidCategory(string $category): self
    {
        return new self("Invalid category: {$category}");
    }

    public static function invalidDifficulty(string $difficulty): self
    {
        return new self("Invalid difficulty level: {$difficulty}");
    }

    public static function wordAlreadyExists(string $word): self
    {
        return new self("Word '{$word}' already exists in the system.");
    }

    public static function emptySearchTerm(): self
    {
        return new self("Search term cannot be empty.");
    }

    public static function invalidWordData(): self
    {
        return new self("Invalid word data provided.");
    }
}

