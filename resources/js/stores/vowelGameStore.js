import { defineStore } from 'pinia';
import { ref, computed } from 'vue';

export const useVowelGameStore = defineStore('vowelGame', () => {
  // State
  const vowels = ref([]);
  const currentVowelIndex = ref(0);
  const score = ref(0);
  const correctCount = ref(0);
  const wrongCount = ref(0);
  const timeLeft = ref(5);
  const isPlaying = ref(false);
  const gameFinished = ref(false);
  const vowelResults = ref([]);

  // Getters
  const totalVowels = computed(() => vowels.value.length);
  
  const currentVowel = computed(() => 
    vowels.value[currentVowelIndex.value] || {}
  );

  const accuracy = computed(() => {
    if (totalVowels.value === 0) return 0;
    return Math.round((correctCount.value / totalVowels.value) * 100);
  });

  // Actions
  const setVowels = (newVowels) => {
    vowels.value = newVowels;
  };

  const startGame = () => {
    isPlaying.value = true;
    gameFinished.value = false;
    currentVowelIndex.value = 0;
    score.value = 0;
    correctCount.value = 0;
    wrongCount.value = 0;
    vowelResults.value = [];
  };

  const recordCorrectAnswer = (vowel, userAnswer) => {
    correctCount.value++;
    score.value++;
    vowelResults.value.push({
      vowel,
      userAnswer,
      isCorrect: true,
    });
  };

  const recordWrongAnswer = (vowel, userAnswer) => {
    wrongCount.value++;
    vowelResults.value.push({
      vowel,
      userAnswer,
      isCorrect: false,
    });
  };

  const nextVowel = () => {
    currentVowelIndex.value++;
    if (currentVowelIndex.value >= totalVowels.value) {
      endGame();
    }
  };

  const endGame = () => {
    isPlaying.value = false;
    gameFinished.value = true;
  };

  const resetGame = () => {
    currentVowelIndex.value = 0;
    score.value = 0;
    correctCount.value = 0;
    wrongCount.value = 0;
    timeLeft.value = 5;
    isPlaying.value = false;
    gameFinished.value = false;
    vowelResults.value = [];
  };

  return {
    // State
    vowels,
    currentVowelIndex,
    score,
    correctCount,
    wrongCount,
    timeLeft,
    isPlaying,
    gameFinished,
    vowelResults,

    // Getters
    totalVowels,
    currentVowel,
    accuracy,

    // Actions
    setVowels,
    startGame,
    recordCorrectAnswer,
    recordWrongAnswer,
    nextVowel,
    endGame,
    resetGame,
  };
});

