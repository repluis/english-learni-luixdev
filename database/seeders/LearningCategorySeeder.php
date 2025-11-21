<?php

namespace Database\Seeders;

use App\Models\LearningCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LearningCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Vowels',
                'description' => 'Learn the five vowels and their pronunciation',
                'slug' => 'vowels',
                'icon' => '🔤',
                'order' => 1,
                'level' => 'beginner',
                'total_items' => 5,
            ],
            [
                'name' => 'Alphabet',
                'description' => 'Master all 26 letters of the English alphabet',
                'slug' => 'alphabet',
                'icon' => '🔡',
                'order' => 2,
                'level' => 'beginner',
                'total_items' => 26,
            ],
            [
                'name' => 'Numbers',
                'description' => 'Learn numbers from 0 to infinity',
                'slug' => 'numbers',
                'icon' => '🔢',
                'order' => 3,
                'level' => 'beginner',
                'total_items' => 20,
            ],
            [
                'name' => 'Colors',
                'description' => 'Learn common colors in English',
                'slug' => 'colors',
                'icon' => '🎨',
                'order' => 4,
                'level' => 'beginner',
                'total_items' => 15,
            ],
            [
                'name' => 'Fruits',
                'description' => 'Learn names of fruits in English',
                'slug' => 'fruits',
                'icon' => '🍎',
                'order' => 5,
                'level' => 'beginner',
                'total_items' => 20,
            ],
            [
                'name' => 'Vegetables',
                'description' => 'Learn names of vegetables in English',
                'slug' => 'vegetables',
                'icon' => '🥕',
                'order' => 6,
                'level' => 'beginner',
                'total_items' => 18,
            ],
            [
                'name' => 'Family',
                'description' => 'Learn family relationships and members',
                'slug' => 'family',
                'icon' => '👨‍👩‍👧‍👦',
                'order' => 7,
                'level' => 'beginner',
                'total_items' => 12,
            ],
            [
                'name' => 'Body Parts',
                'description' => 'Learn parts of the human body',
                'slug' => 'body-parts',
                'icon' => '💪',
                'order' => 8,
                'level' => 'beginner',
                'total_items' => 25,
            ],
            [
                'name' => 'Days of the Week',
                'description' => 'Learn the seven days of the week',
                'slug' => 'days-of-the-week',
                'icon' => '📅',
                'order' => 9,
                'level' => 'beginner',
                'total_items' => 7,
            ],
            [
                'name' => 'Months',
                'description' => 'Learn the twelve months of the year',
                'slug' => 'months',
                'icon' => '📆',
                'order' => 10,
                'level' => 'beginner',
                'total_items' => 12,
            ],
            [
                'name' => 'Seasons',
                'description' => 'Learn the four seasons',
                'slug' => 'seasons',
                'icon' => '🍂',
                'order' => 11,
                'level' => 'beginner',
                'total_items' => 4,
            ],
            [
                'name' => 'Animals',
                'description' => 'Learn names of various animals',
                'slug' => 'animals',
                'icon' => '🦁',
                'order' => 12,
                'level' => 'beginner',
                'total_items' => 30,
            ],
            [
                'name' => 'Weather',
                'description' => 'Learn weather-related vocabulary',
                'slug' => 'weather',
                'icon' => '⛅',
                'order' => 13,
                'level' => 'beginner',
                'total_items' => 15,
            ],
        ];

        foreach ($categories as $category) {
            LearningCategory::create([
                ...$category,
                'is_active' => true,
            ]);
        }
    }
}
