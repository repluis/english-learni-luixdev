<?php

declare(strict_types=1);

namespace Words\Application\UseCases;

use Words\Domain\Repositories\WordRepositoryInterface;

/**
 * GetAllCategoriesUseCase
 * Retrieve all available word categories
 */
final class GetAllCategoriesUseCase
{
    public function __construct(
        private WordRepositoryInterface $wordRepository
    ) {
    }

    /**
     * Execute the use case
     * @return array<string>
     */
    public function execute(): array
    {
        return $this->wordRepository->getAllCategories();
    }
}

