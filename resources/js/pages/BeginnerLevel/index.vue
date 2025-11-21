<template>
  <div class="beginner-level-container">
    <div class="level-header">
      <h1>🎓 Beginner Level</h1>
      <p>Choose an activity to start learning</p>
    </div>

    <div class="activities-grid">
      <!-- Vowel Pronunciation Game -->
      <router-link to="/beginner/vowel-game" class="activity-card">
        <div class="activity-icon">🎤</div>
        <h3>Vowel Pronunciation</h3>
        <p>Practice pronouncing English vowels (A, E, I, O, U)</p>
        <span class="difficulty-badge beginner">Beginner</span>
      </router-link>

      <!-- Alphabet Game -->
      <router-link to="/beginner/alphabet-game" class="activity-card">
        <div class="activity-icon">🔤</div>
        <h3>Alphabet Pronunciation</h3>
        <p>Practice pronouncing English letters (B, C, D, F, ...)</p>
        <span class="difficulty-badge beginner">Beginner</span>
      </router-link>

      <div class="activity-card coming-soon">
        <div class="activity-icon">🎨</div>
        <h3>Colors Quiz</h3>
        <p>Learn and identify English color names</p>
        <span class="badge-soon">Coming Soon</span>
      </div>

      <div class="activity-card coming-soon">
        <div class="activity-icon">🔢</div>
        <h3>Numbers Game</h3>
        <p>Practice counting and numbers in English</p>
        <span class="badge-soon">Coming Soon</span>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useRouter } from 'vue-router';

const router = useRouter();
</script>

<style scoped>
.beginner-level-container {
  min-height: 100vh;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  padding: 40px 20px;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.level-header {
  text-align: center;
  color: white;
  margin-bottom: 50px;
}

.level-header h1 {
  font-size: 48px;
  margin: 0 0 10px 0;
  text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
}

.level-header p {
  font-size: 18px;
  opacity: 0.9;
  margin: 0;
}

.activities-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 25px;
  max-width: 1200px;
  margin: 0 auto;
}

.activity-card {
  background: white;
  border-radius: 12px;
  padding: 30px;
  text-align: center;
  box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
  transition: all 0.3s ease;
  text-decoration: none;
  color: inherit;
  cursor: pointer;
  position: relative;
  overflow: hidden;
}

.activity-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 12px 24px rgba(0, 0, 0, 0.25);
}

.activity-card.coming-soon {
  opacity: 0.7;
  cursor: not-allowed;
}

.activity-card.coming-soon:hover {
  transform: none;
  box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
}

.activity-icon {
  font-size: 60px;
  margin-bottom: 15px;
}

.activity-card h3 {
  font-size: 22px;
  margin: 15px 0 10px 0;
  color: #333;
}

.activity-card p {
  font-size: 14px;
  color: #666;
  margin: 0 0 15px 0;
  line-height: 1.5;
}

.difficulty-badge {
  display: inline-block;
  padding: 6px 12px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
  text-transform: uppercase;
}

.difficulty-badge.beginner {
  background: #4CAF50;
  color: white;
}

.badge-soon {
  display: inline-block;
  padding: 6px 12px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
  background: #FFC107;
  color: #333;
  text-transform: uppercase;
}

@media (max-width: 768px) {
  .level-header h1 {
    font-size: 36px;
  }

  .activities-grid {
    grid-template-columns: 1fr;
    gap: 20px;
  }
}
</style>

