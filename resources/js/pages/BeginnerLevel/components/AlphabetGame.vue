<template>
  <div class="vowel-game-container">
    <!-- Encabezado -->
    <div class="game-header">
      <h1>🔤 Alphabet Pronunciation Game</h1>
      <p>Type the pronunciation of the letter before time runs out!</p>
    </div>

    <!-- Estadísticas -->
    <div class="game-stats">
      <div class="stat">
        <span>Score:</span>
        <strong>{{ score }}/{{ totalVowels }}</strong>
      </div>
      <div class="stat">
        <span>Correct:</span>
        <strong class="correct">{{ correctCount }}</strong>
      </div>
      <div class="stat">
        <span>Wrong:</span>
        <strong class="wrong">{{ wrongCount }}</strong>
      </div>
    </div>

    <!-- Pantalla de carga inicial -->
    <div v-if="!gameStarted && !gameFinished" class="game-loading">
      <div class="loading-card">
        <h2>🔤 Ready to Practice?</h2>
        <p>Press the button below to start the Alphabet Pronunciation Game!</p>
        <button @click="startGame" class="btn-primary btn-large">
          🚀 Start Game
        </button>
      </div>
    </div>

    <!-- Juego -->
    <div v-else-if="gameStarted && !gameFinished" class="game-area">
      <!-- Vocal actual -->
      <div class="vowel-display">
        <div class="letter" :class="{ shake: isWrong }">
          {{ currentVowel.letter }}
        </div>
      </div>

      <!-- Timer -->
      <div class="timer-container">
        <div class="timer" :class="{ warning: timeLeft <= 2, danger: timeLeft <= 1 }">
          <div class="timer-fill" :style="{ width: (timeLeft / TIME_LIMIT) * 100 + '%' }"></div>
          <div class="timer-text">{{ timeLeft }}s</div>
        </div>
      </div>

      <!-- Input -->
      <div class="input-container">
        <input
          v-model="userAnswer"
          type="text"
          placeholder="Type the pronunciation (e.g., 'ay')"
          @keydown.enter="checkAnswer"
          :disabled="isChecking"
          autofocus
          class="answer-input"
        />
        <button
          @click="checkAnswer"
          :disabled="isChecking || userAnswer.trim() === ''"
          class="submit-btn"
        >
          Submit
        </button>
      </div>

      <!-- Ayuda -->
      <div class="hint-button">
        <button @click="showHint = !showHint" class="hint-btn">
          💡 {{ showHint ? 'Hide Hint' : 'Show Hint' }}
        </button>
        <div v-if="showHint" class="hint">
          <p><strong>Pronunciation:</strong> {{ currentVowel.pronunciation }}</p>
          <p><strong>Phonetic:</strong> {{ currentVowel.pronunciationPhonetic }}</p>
          <p><strong>Example:</strong> {{ currentVowel.exampleWord }}</p>
        </div>
      </div>

      <!-- Mensaje de feedback -->
      <transition name="fade">
        <div v-if="feedbackMessage" class="feedback" :class="feedbackClass">
          {{ feedbackMessage }}
        </div>
      </transition>
    </div>

    <!-- Pantalla de fin -->
    <div v-else class="game-finished">
      <div class="result-card">
        <h2 v-if="correctCount >= 4">🎉 Excellent!</h2>
        <h2 v-else-if="correctCount >= 2">👍 Good Job!</h2>
        <h2 v-else>💪 Try Again!</h2>

        <div class="final-score">
          <p>Final Score: <strong>{{ correctCount }}/{{ totalVowels }}</strong></p>
          <p>Accuracy: <strong>{{ accuracy }}%</strong></p>
        </div>

        <div class="result-details">
          <h3>Results by Vowel:</h3>
          <div class="vowel-results">
            <div
              v-for="(result, index) in vowelResults"
              :key="index"
              class="result-item"
              :class="{ correct: result.isCorrect, wrong: !result.isCorrect }"
            >
              <span class="vowel-letter">{{ result.vowel.letter }}</span>
              <span class="result-status">{{ result.isCorrect ? '✓' : '✗' }}</span>
            </div>
          </div>
        </div>

        <div class="action-buttons">
          <button @click="restartGame" class="btn-primary">
            🔄 Play Again
          </button>
          <button @click="goHome" class="btn-secondary">
            🏠 Go Home
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { useApi } from '@/composables/useApi';

// ==================== CONSTANTES ====================
const TIME_LIMIT = 5; // 5 segundos

// ==================== ESTADO ====================
const vowels = ref([]);
const currentVowelIndex = ref(0);
const userAnswer = ref('');
const score = ref(0);
const correctCount = ref(0);
const wrongCount = ref(0);
const timeLeft = ref(TIME_LIMIT);
const isChecking = ref(false);
const gameFinished = ref(false);
const gameStarted = ref(false);
const showHint = ref(false);
const feedbackMessage = ref('');
const feedbackClass = ref('');
const isWrong = ref(false);
const vowelResults = ref([]);
let timerInterval = null;

const { get } = useApi();

// ==================== COMPUTED ====================
const totalVowels = computed(() => vowels.value.length);

const currentVowel = computed(() => vowels.value[currentVowelIndex.value] || {});

const accuracy = computed(() => {
  if (totalVowels.value === 0) return 0;
  return Math.round((correctCount.value / totalVowels.value) * 100);
});

// ==================== MÉTODOS ====================
const startGame = async () => {
  gameStarted.value = true;
  gameFinished.value = false;
  currentVowelIndex.value = 0;
  score.value = 0;
  correctCount.value = 0;
  wrongCount.value = 0;
  vowelResults.value = [];
  userAnswer.value = '';
  feedbackMessage.value = '';
  
  await fetchVowels();
};

const fetchVowels = async () => {
  try {
    // Obtener letras del alfabeto del módulo BeginnerLevel
    // Nota: useApi ya tiene baseURL='/api', así que solo pasamos la ruta relativa
    const response = await get('/words/category/alphabet');
    
    console.log('API Response:', response);
    
    // La respuesta viene como { data: [...] } o como array directo
    let alphabetArray = Array.isArray(response) ? response : (response.data || []);
    
    console.log('Alphabet Array:', alphabetArray);
    console.log('Array length:', alphabetArray.length);
    
    if (!Array.isArray(alphabetArray) || alphabetArray.length === 0) {
      console.error('No alphabet letters received');
      feedbackMessage.value = 'No alphabet letters loaded. Please try again.';
      feedbackClass.value = 'error';
      return;
    }
    
    vowels.value = alphabetArray.map((letter, index) => {
      // El DTO devuelve 'hint' en lugar de 'notes'
      const phonetic = letter.hint || extractPhonetic(letter.pronunciation);
      console.log(`Letter ${index}:`, {
        letter: letter.englishWord.split(' ').pop().toUpperCase(),
        phonetic: phonetic,
        hint: letter.hint
      });
      
      return {
        id: letter.id,
        letter: letter.englishWord.split(' ').pop().toUpperCase(),
        pronunciation: letter.pronunciation,
        pronunciationPhonetic: phonetic,
        exampleWord: letter.exampleSentence.split(' ')[0],
        exampleSentence: letter.exampleSentence,
        audioUrl: letter.audioUrl,
        order: letter.id,
      };
    });
    
    console.log('Processed vowels:', vowels.value);
    
    if (vowels.value.length > 0) {
      startTimer();
    } else {
      feedbackMessage.value = 'Error processing vowels';
      feedbackClass.value = 'error';
    }
  } catch (error) {
    console.error('Error fetching vowels:', error);
    feedbackMessage.value = `Error: ${error.message || 'Failed to load vowels'}`;
    feedbackClass.value = 'error';
  }
};

// Helper para extraer pronunciación fonética del texto de notas
// Extrae el valor después de "Phonetic: " (ej: "Phonetic: ay | ...")
const extractPhonetic = (text) => {
  if (!text || typeof text !== 'string') return 'ay'; // Default fallback
  
  try {
    // Intenta extraer después de "Phonetic: " (ej: "Phonetic: ay | First vowel")
    const phoneticMatch = text.match(/Phonetic:\s*([a-zA-Z]+)/i);
    if (phoneticMatch && phoneticMatch[1]) {
      return phoneticMatch[1].trim().toLowerCase();
    }
    
    // Si es un formato fonético /.../, extrae y simplifica
    const foneticFormatMatch = text.match(/\/([^\/]+)\//);
    if (foneticFormatMatch && foneticFormatMatch[1]) {
      const phonetic = foneticFormatMatch[1];
      // Extrae solo letras (remove unicode phonetic symbols)
      const simplified = phonetic.replace(/[^a-z]/gi, '').toLowerCase();
      if (simplified) return simplified;
    }
    
    // Si es solo letras simples (como "ay", "ee", "eye")
    const simpleMatch = text.match(/^([a-z]+)/i);
    if (simpleMatch && simpleMatch[1]) {
      return simpleMatch[1].toLowerCase();
    }
    
    return 'ay'; // Default
  } catch (e) {
    return 'ay'; // Default fallback
  }
};

const startTimer = () => {
  timeLeft.value = TIME_LIMIT;
  if (timerInterval) clearInterval(timerInterval);
  
  timerInterval = setInterval(() => {
    timeLeft.value--;
    if (timeLeft.value <= 0) {
      handleTimeUp();
    }
  }, 1000);
};

const handleTimeUp = () => {
  clearInterval(timerInterval);
  isWrong.value = true;
  wrongCount.value++;
  feedbackMessage.value = `⏱️ Time up! The answer was: ${currentVowel.value.pronunciationPhonetic}`;
  feedbackClass.value = 'wrong';
  isChecking.value = true;

  vowelResults.value.push({
    vowel: currentVowel.value,
    userAnswer: userAnswer.value,
    isCorrect: false,
  });

  setTimeout(() => {
    nextVowel();
  }, 2000);
};

const checkAnswer = () => {
  if (isChecking.value) return;
  if (userAnswer.value.trim() === '') {
    feedbackMessage.value = '⚠️ Please type an answer!';
    feedbackClass.value = 'warning';
    return;
  }

  clearInterval(timerInterval);
  isChecking.value = true;

  const answer = userAnswer.value.toLowerCase().trim();
  const correctAnswer = (currentVowel.value?.pronunciationPhonetic || 'ay').toLowerCase();

  console.log('Answer:', answer, 'Correct:', correctAnswer);

  if (answer === correctAnswer) {
    correctCount.value++;
    score.value++;
    feedbackMessage.value = '✅ Correct!';
    feedbackClass.value = 'correct';
    
    vowelResults.value.push({
      vowel: currentVowel.value,
      userAnswer: answer,
      isCorrect: true,
    });
  } else {
    wrongCount.value++;
    isWrong.value = true;
    feedbackMessage.value = `❌ Wrong! The correct pronunciation is: ${correctAnswer}`;
    feedbackClass.value = 'wrong';

    vowelResults.value.push({
      vowel: currentVowel.value,
      userAnswer: answer,
      isCorrect: false,
    });
  }

  setTimeout(() => {
    nextVowel();
  }, 2000);
};

const nextVowel = () => {
  isWrong.value = false;
  showHint.value = false;
  userAnswer.value = '';
  feedbackMessage.value = '';
  isChecking.value = false;  // Habilitar el input
  
  currentVowelIndex.value++;

  if (currentVowelIndex.value >= totalVowels.value) {
    endGame();
  } else {
    startTimer();
    // Enfocar el input para que el usuario pueda escribir inmediatamente
    setTimeout(() => {
      const inputElement = document.querySelector('.answer-input');
      if (inputElement) {
        inputElement.focus();
      }
    }, 100);
  }
};

const endGame = () => {
  clearInterval(timerInterval);
  gameFinished.value = true;
};

const restartGame = () => {
  currentVowelIndex.value = 0;
  userAnswer.value = '';
  score.value = 0;
  correctCount.value = 0;
  wrongCount.value = 0;
  timeLeft.value = TIME_LIMIT;
  isChecking.value = false;
  gameFinished.value = false;
  showHint.value = false;
  feedbackMessage.value = '';
  vowelResults.value = [];
  
  // Mezclar vocales aleatoriamente
  vowels.value = vowels.value.sort(() => Math.random() - 0.5);
  startTimer();
};

const goHome = () => {
  // Navegar a la página de inicio
  window.location.href = '/';
};

// ==================== LIFECYCLE ====================
onMounted(() => {
  // No hacer nada en mount - esperar que el usuario haga clic en "Start Game"
  console.log('VowelGame mounted');
});

onUnmounted(() => {
  if (timerInterval) {
    clearInterval(timerInterval);
  }
});
</script>

<style scoped>
.vowel-game-container {
  max-width: 600px;
  margin: 0 auto;
  padding: 20px;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Pantalla de carga inicial */
.game-loading {
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 400px;
}

.loading-card {
  text-align: center;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  padding: 40px;
  border-radius: 15px;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
}

.loading-card h2 {
  font-size: 28px;
  margin-bottom: 15px;
}

.loading-card p {
  font-size: 16px;
  margin-bottom: 30px;
  opacity: 0.9;
}

.btn-large {
  padding: 15px 40px;
  font-size: 18px;
}

.game-header {
  text-align: center;
  margin-bottom: 30px;
}

.game-header h1 {
  font-size: 32px;
  color: #0066cc;
  margin: 0 0 10px 0;
}

.game-header p {
  color: #666;
  font-size: 16px;
}

/* Estadísticas */
.game-stats {
  display: flex;
  justify-content: space-around;
  margin-bottom: 30px;
  gap: 15px;
}

.stat {
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 15px;
  background: #f0f0f0;
  border-radius: 8px;
  flex: 1;
}

.stat span {
  color: #666;
  font-size: 14px;
  margin-bottom: 5px;
}

.stat strong {
  font-size: 24px;
  color: #0066cc;
}

.stat .correct {
  color: #4caf50;
}

.stat .wrong {
  color: #f44336;
}

/* Área del juego */
.game-area {
  background: white;
  border-radius: 12px;
  padding: 40px 20px;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

/* Visualización de vocal */
.vowel-display {
  text-align: center;
  margin-bottom: 30px;
}

.letter {
  font-size: 120px;
  font-weight: bold;
  color: #0066cc;
  text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
  animation: slideIn 0.3s ease-out;
}

.letter.shake {
  animation: shake 0.5s;
}

@keyframes slideIn {
  from {
    opacity: 0;
    transform: scale(0.5);
  }
  to {
    opacity: 1;
    transform: scale(1);
  }
}

@keyframes shake {
  0%, 100% {
    transform: translateX(0);
  }
  25% {
    transform: translateX(-10px);
  }
  75% {
    transform: translateX(10px);
  }
}

/* Timer */
.timer-container {
  margin-bottom: 30px;
}

.timer {
  position: relative;
  height: 40px;
  background: #f0f0f0;
  border-radius: 20px;
  overflow: hidden;
  display: flex;
  align-items: center;
  justify-content: center;
}

.timer.warning .timer-fill {
  background: #ff9800;
}

.timer.danger .timer-fill {
  background: #f44336;
}

.timer-fill {
  position: absolute;
  left: 0;
  top: 0;
  height: 100%;
  background: #4caf50;
  transition: width 1s linear;
  z-index: 0;
}

.timer-text {
  font-size: 18px;
  font-weight: bold;
  color: #000;
  position: relative;
  z-index: 1;
}

/* Input */
.input-container {
  display: flex;
  gap: 10px;
  margin-bottom: 20px;
}

.answer-input {
  flex: 1;
  padding: 12px 16px;
  border: 2px solid #ddd;
  border-radius: 8px;
  font-size: 16px;
  transition: border-color 0.3s;
}

.answer-input:focus {
  outline: none;
  border-color: #0066cc;
}

.answer-input:disabled {
  background: #f0f0f0;
  cursor: not-allowed;
}

.submit-btn {
  padding: 12px 24px;
  background: #0066cc;
  color: white;
  border: none;
  border-radius: 8px;
  font-size: 16px;
  font-weight: bold;
  cursor: pointer;
  transition: background 0.3s;
}

.submit-btn:hover:not(:disabled) {
  background: #0052a3;
}

.submit-btn:disabled {
  background: #ccc;
  cursor: not-allowed;
}

/* Hint */
.hint-button {
  text-align: center;
  margin-bottom: 20px;
}

.hint-btn {
  padding: 8px 16px;
  background: #f0f0f0;
  border: 1px solid #ddd;
  border-radius: 6px;
  cursor: pointer;
  transition: background 0.3s;
}

.hint-btn:hover {
  background: #e0e0e0;
}

.hint {
  background: #fffacd;
  border: 1px solid #ffd700;
  border-radius: 8px;
  padding: 15px;
  margin-top: 10px;
  text-align: left;
}

.hint p {
  margin: 8px 0;
  color: #666;
}

.hint strong {
  color: #333;
}

/* Feedback */
.feedback {
  padding: 15px;
  border-radius: 8px;
  text-align: center;
  font-weight: bold;
  font-size: 16px;
  animation: fadeIn 0.3s;
}

.feedback.correct {
  background: #c8e6c9;
  color: #2e7d32;
}

.feedback.wrong {
  background: #ffcdd2;
  color: #c62828;
}

.feedback.warning {
  background: #fff3cd;
  color: #856404;
}

.feedback.error {
  background: #ffcdd2;
  color: #c62828;
}

@keyframes fadeIn {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}

/* Pantalla de fin */
.game-finished {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 600px;
}

.result-card {
  background: white;
  border-radius: 12px;
  padding: 40px;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
  text-align: center;
  max-width: 500px;
  width: 100%;
}

.result-card h2 {
  font-size: 36px;
  color: #0066cc;
  margin-bottom: 20px;
}

.final-score {
  margin: 30px 0;
}

.final-score p {
  font-size: 18px;
  color: #666;
  margin: 10px 0;
}

.final-score strong {
  color: #0066cc;
  font-size: 24px;
}

.result-details {
  margin: 30px 0;
  text-align: left;
}

.result-details h3 {
  color: #333;
  margin-bottom: 15px;
}

.vowel-results {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: 10px;
  margin-bottom: 20px;
}

.result-item {
  padding: 15px;
  border-radius: 8px;
  text-align: center;
  border: 2px solid #ddd;
}

.result-item.correct {
  background: #c8e6c9;
  border-color: #4caf50;
  color: #2e7d32;
}

.result-item.wrong {
  background: #ffcdd2;
  border-color: #f44336;
  color: #c62828;
}

.vowel-letter {
  font-weight: bold;
  font-size: 20px;
  display: block;
  margin-bottom: 5px;
}

.result-status {
  font-size: 24px;
}

.action-buttons {
  display: flex;
  gap: 10px;
  margin-top: 20px;
}

.btn-primary,
.btn-secondary {
  flex: 1;
  padding: 12px;
  border: none;
  border-radius: 8px;
  font-size: 16px;
  font-weight: bold;
  cursor: pointer;
  transition: background 0.3s;
}

.btn-primary {
  background: #0066cc;
  color: white;
}

.btn-primary:hover {
  background: #0052a3;
}

.btn-secondary {
  background: #f0f0f0;
  color: #333;
}

.btn-secondary:hover {
  background: #e0e0e0;
}

/* Transiciones */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>

