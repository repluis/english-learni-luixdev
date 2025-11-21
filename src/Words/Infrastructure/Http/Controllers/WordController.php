<?php

declare(strict_types=1);

namespace Words\Infrastructure\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Words\Application\Services\WordService;
use Words\Domain\Exceptions\WordException;

/**
 * WordController
 * HTTP endpoints for word operations
 */
final class WordController extends Controller
{
    public function __construct(
        private WordService $wordService
    ) {
    }

    /**
     * Get words by category
     * GET /api/words/category/{category}
     */
    public function getByCategory(string $category): JsonResponse
    {
        try {
            $words = $this->wordService->getWordsByCategory($category);
            return response()->json([
                'success' => true,
                'data' => array_map(fn($word) => $word->toFrontendArray(), $words),
                'count' => count($words),
            ]);
        } catch (WordException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Get all categories
     * GET /api/words/categories
     */
    public function getAllCategories(): JsonResponse
    {
        try {
            $categories = $this->wordService->getAllCategories();
            return response()->json([
                'success' => true,
                'data' => $categories,
                'count' => count($categories),
            ]);
        } catch (WordException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Get word by ID
     * GET /api/words/{id}
     */
    public function show(int $id): JsonResponse
    {
        try {
            $word = $this->wordService->getWordById($id);
            return response()->json([
                'success' => true,
                'data' => $word->toFrontendArray(),
            ]);
        } catch (WordException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }

    /**
     * Search words
     * GET /api/words/search?keyword={keyword}
     */
    public function search(Request $request): JsonResponse
    {
        try {
            $keyword = $request->query('keyword', '');
            $words = $this->wordService->searchWords($keyword);
            return response()->json([
                'success' => true,
                'data' => array_map(fn($word) => $word->toFrontendArray(), $words),
                'count' => count($words),
            ]);
        } catch (WordException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Get featured words
     * GET /api/words/featured
     */
    public function getFeatured(): JsonResponse
    {
        try {
            $words = $this->wordService->getFeaturedWords();
            return response()->json([
                'success' => true,
                'data' => array_map(fn($word) => $word->toFrontendArray(), $words),
                'count' => count($words),
            ]);
        } catch (WordException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Get all active words
     * GET /api/words
     */
    public function index(): JsonResponse
    {
        try {
            $words = $this->wordService->getAllActiveWords();
            return response()->json([
                'success' => true,
                'data' => array_map(fn($word) => $word->toFrontendArray(), $words),
                'count' => count($words),
            ]);
        } catch (WordException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Create new word
     * POST /api/words
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $data = $request->validate([
                'spanish_word' => 'required|string',
                'english_word' => 'required|string',
                'pronunciation' => 'nullable|string',
                'category' => 'required|string',
                'difficulty' => 'required|string',
                'example_sentence' => 'nullable|string',
                'notes' => 'nullable|string',
                'image_url' => 'nullable|string',
                'is_featured' => 'nullable|boolean',
            ]);

            $word = $this->wordService->createWord($data);
            return response()->json([
                'success' => true,
                'data' => $word->toFrontendArray(),
                'message' => 'Word created successfully',
            ], 201);
        } catch (WordException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Deactivate word (soft delete)
     * DELETE /api/words/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->wordService->deactivateWord($id);
            return response()->json([
                'success' => true,
                'message' => 'Word deactivated successfully',
            ]);
        } catch (WordException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }
}

