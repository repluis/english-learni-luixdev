<?php

declare(strict_types=1);

namespace Words\Application\UseCases;

use Words\Domain\Exceptions\WordException;
use Words\Domain\Repositories\WordRepositoryInterface;

/**
 * DeactivateWordUseCase
 * Deactivate (soft delete) a word
 */
final class DeactivateWordUseCase
{
    public function __construct(
        private WordRepositoryInterface $wordRepository
    ) {
    }

    /**
     * Execute the use case
     * @param int $wordId
     */
    public function execute(int $wordId): bool
    {
        if ($wordId <= 0) {
            throw WordException::invalidWordData();
        }

        $word = $this->wordRepository->getById($wordId);
        if (!$word) {
            throw WordException::notFound($wordId);
        }

        return $this->wordRepository->deactivate($wordId);
    }
}

