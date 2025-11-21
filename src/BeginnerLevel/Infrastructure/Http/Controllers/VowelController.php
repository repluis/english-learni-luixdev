<?php

declare(strict_types=1);

namespace BeginnerLevel\Infrastructure\Http\Controllers;

use App\Http\Controllers\Controller;
use BeginnerLevel\Application\Services\VowelService;
use BeginnerLevel\Domain\Exceptions\VowelException;
use Illuminate\Http\JsonResponse;

/**
 * VowelController
 *
 * HTTP controller for vowel-related endpoints.
 * Handles requests and returns JSON responses.
 */
final class VowelController extends Controller
{
    public function __construct(
        private VowelService $vowelService
    ) {
    }

    /**
     * Get all vowels by difficulty level
     *
     * GET /api/beginner/vowels/difficulty/{difficulty}
     */
    public function getByDifficulty(string $difficulty): JsonResponse
    {
        try {
            $vowels = $this->vowelService->getVowelsByDifficulty($difficulty);

            return response()->json([
                'success' => true,
                'data' => array_map(fn($vowel) => $vowel->toFrontendArray(), $vowels),
                'count' => count($vowels),
            ]);
        } catch (VowelException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Get a random vowel for practice
     *
     * GET /api/beginner/vowels/random
     */
    public function getRandomVowel(): JsonResponse
    {
        try {
            $vowel = $this->vowelService->getRandomVowel();

            return response()->json([
                'success' => true,
                'data' => $vowel->toFrontendArray(),
            ]);
        } catch (VowelException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Get all beginner vowels
     *
     * GET /api/beginner/vowels
     */
    public function getAllBeginnerVowels(): JsonResponse
    {
        try {
            $vowels = $this->vowelService->getBeginnerVowels();

            return response()->json([
                'success' => true,
                'data' => array_map(fn($vowel) => $vowel->toFrontendArray(), $vowels),
                'count' => count($vowels),
            ]);
        } catch (VowelException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}

