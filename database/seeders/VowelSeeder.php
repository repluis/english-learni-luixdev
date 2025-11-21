<?php

namespace Database\Seeders;

use App\Models\Vowel;
use Illuminate\Database\Seeder;

class VowelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vowels = [
            [
                'letter' => 'A',
                'uppercase_letter' => 'A',
                'lowercase_letter' => 'a',
                'pronunciation' => '/eɪ/',
                'pronunciation_phonetic' => 'ay',
                'example_word' => 'apple',
                'example_sentence' => 'An apple is red.',
                'order' => 1,
                'description' => 'The first vowel of the alphabet',
            ],
            [
                'letter' => 'E',
                'uppercase_letter' => 'E',
                'lowercase_letter' => 'e',
                'pronunciation' => '/i:/',
                'pronunciation_phonetic' => 'ee',
                'example_word' => 'elephant',
                'example_sentence' => 'The elephant is big.',
                'order' => 2,
                'description' => 'The second vowel of the alphabet',
            ],
            [
                'letter' => 'I',
                'uppercase_letter' => 'I',
                'lowercase_letter' => 'i',
                'pronunciation' => '/aɪ/',
                'pronunciation_phonetic' => 'eye',
                'example_word' => 'ice cream',
                'example_sentence' => 'I like ice cream.',
                'order' => 3,
                'description' => 'The third vowel of the alphabet',
            ],
            [
                'letter' => 'O',
                'uppercase_letter' => 'O',
                'lowercase_letter' => 'o',
                'pronunciation' => '/oʊ/',
                'pronunciation_phonetic' => 'oh',
                'example_word' => 'orange',
                'example_sentence' => 'The orange is sweet.',
                'order' => 4,
                'description' => 'The fourth vowel of the alphabet',
            ],
            [
                'letter' => 'U',
                'uppercase_letter' => 'U',
                'lowercase_letter' => 'u',
                'pronunciation' => '/juː/',
                'pronunciation_phonetic' => 'you',
                'example_word' => 'umbrella',
                'example_sentence' => 'I have an umbrella.',
                'order' => 5,
                'description' => 'The fifth vowel of the alphabet',
            ],
        ];

        foreach ($vowels as $vowel) {
            Vowel::create([
                ...$vowel,
                'is_active' => true,
            ]);
        }
    }
}
