<template>
  <div class="home-container">
    <!-- Hero Section -->
    <div class="hero-section">
      <div class="max-w-5xl mx-auto">
        <h1 class="hero-title">🌍 English Learning Platform</h1>
        <p class="hero-subtitle">Learn English through interactive games and activities</p>
      </div>
    </div>

    <!-- Features Section -->
    <div class="features-section">
      <div class="max-w-5xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div class="feature-card">
            <div class="feature-icon">📚</div>
            <h3>Structured Levels</h3>
            <p>Learn in organized levels from beginner to advanced</p>
          </div>
          
          <div class="feature-card">
            <div class="feature-icon">🎮</div>
            <h3>Interactive Games</h3>
            <p>Practice with engaging games and activities</p>
          </div>
          
          <div class="feature-card">
            <div class="feature-icon">📊</div>
            <h3>Track Progress</h3>
            <p>Monitor your learning progress and achievements</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Levels Section -->
    <div class="levels-section">
      <div class="max-w-5xl mx-auto">
        <h2 class="section-title">Choose Your Level</h2>
        
        <div class="levels-grid">
          <!-- Beginner Level -->
          <router-link to="/beginner" class="level-card beginner-card">
            <div class="level-header">
              <span class="level-badge">Level 1</span>
              <span class="level-status active">Active</span>
            </div>
            <div class="level-content">
              <h3>🎓 Beginner</h3>
              <p>Perfect for those starting their English journey</p>
              <ul class="level-features">
                <li>✓ Vowel Pronunciation</li>
                <li>✓ Alphabet Basics</li>
                <li>✓ Simple Words</li>
              </ul>
            </div>
            <div class="level-footer">
              <span class="cta-text">Start Learning →</span>
            </div>
          </router-link>

          <!-- Intermediate Level (Coming Soon) -->
          <div class="level-card coming-soon-card">
            <div class="level-header">
              <span class="level-badge">Level 2</span>
              <span class="level-status soon">Coming Soon</span>
            </div>
            <div class="level-content">
              <h3>🌟 Intermediate</h3>
              <p>Build on your English foundation</p>
              <ul class="level-features">
                <li>○ Conversations</li>
                <li>○ Phrasal Verbs</li>
                <li>○ Grammar Exercises</li>
              </ul>
            </div>
            <div class="level-footer">
              <span class="cta-text">Coming Soon</span>
            </div>
          </div>

          <!-- Advanced Level (Coming Soon) -->
          <div class="level-card coming-soon-card">
            <div class="level-header">
              <span class="level-badge">Level 3</span>
              <span class="level-status soon">Coming Soon</span>
            </div>
            <div class="level-content">
              <h3>🚀 Advanced</h3>
              <p>Master advanced English skills</p>
              <ul class="level-features">
                <li>○ Business English</li>
                <li>○ Literary Analysis</li>
                <li>○ Advanced Conversations</li>
              </ul>
            </div>
            <div class="level-footer">
              <span class="cta-text">Coming Soon</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useRouter } from 'vue-router';

const router = useRouter();
</script>

<style scoped>
.home-container {
  min-height: 100vh;
  background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
}

/* Hero Section */
.hero-section {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  padding: 80px 20px;
  text-align: center;
}

.hero-title {
  font-size: 48px;
  font-weight: bold;
  margin: 0 0 20px 0;
  text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
}

.hero-subtitle {
  font-size: 20px;
  opacity: 0.95;
  margin: 0;
}

/* Features Section */
.features-section {
  padding: 60px 20px;
  background: white;
  margin: 30px 0;
}

.feature-card {
  background: #f8f9fa;
  border-radius: 12px;
  padding: 30px;
  text-align: center;
  transition: all 0.3s ease;
  border: 2px solid transparent;
}

.feature-card:hover {
  transform: translateY(-5px);
  border-color: #667eea;
  box-shadow: 0 8px 16px rgba(102, 126, 234, 0.1);
}

.feature-icon {
  font-size: 48px;
  margin-bottom: 15px;
}

.feature-card h3 {
  font-size: 20px;
  color: #333;
  margin: 15px 0 10px 0;
}

.feature-card p {
  color: #666;
  font-size: 14px;
}

/* Levels Section */
.levels-section {
  padding: 60px 20px;
}

.section-title {
  text-align: center;
  font-size: 36px;
  color: #333;
  margin: 0 0 40px 0;
  font-weight: bold;
}

.levels-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 25px;
  max-width: 1200px;
  margin: 0 auto;
}

/* Level Card */
.level-card {
  background: white;
  border-radius: 15px;
  overflow: hidden;
  box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
  transition: all 0.3s ease;
  text-decoration: none;
  color: inherit;
  display: flex;
  flex-direction: column;
  height: 100%;
  cursor: pointer;
  border: 3px solid transparent;
}

.level-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 16px 32px rgba(0, 0, 0, 0.15);
  border-color: #667eea;
}

.beginner-card {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
}

.beginner-card:hover {
  border-color: #fff;
}

.coming-soon-card {
  opacity: 0.7;
  cursor: not-allowed;
}

.coming-soon-card:hover {
  transform: none;
  border-color: transparent;
}

.level-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15px 20px;
  background: rgba(0, 0, 0, 0.1);
  border-bottom: 2px solid rgba(0, 0, 0, 0.1);
}

.level-badge {
  background: rgba(255, 255, 255, 0.25);
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
  text-transform: uppercase;
}

.level-status {
  font-size: 12px;
  font-weight: 600;
  text-transform: uppercase;
  padding: 4px 12px;
  border-radius: 20px;
}

.level-status.active {
  background: #4CAF50;
  color: white;
}

.level-status.soon {
  background: #FFC107;
  color: #333;
}

.level-content {
  padding: 25px;
  flex: 1;
}

.level-content h3 {
  font-size: 24px;
  margin: 0 0 10px 0;
  font-weight: bold;
}

.level-content p {
  font-size: 14px;
  opacity: 0.9;
  margin: 0 0 20px 0;
}

.level-features {
  list-style: none;
  padding: 0;
  margin: 0;
}

.level-features li {
  padding: 6px 0;
  font-size: 14px;
  opacity: 0.85;
}

.level-footer {
  padding: 15px 25px;
  background: rgba(0, 0, 0, 0.05);
  border-top: 2px solid rgba(0, 0, 0, 0.05);
  text-align: right;
}

.cta-text {
  font-weight: 600;
  font-size: 14px;
}

@media (max-width: 768px) {
  .hero-title {
    font-size: 32px;
  }

  .hero-subtitle {
    font-size: 16px;
  }

  .section-title {
    font-size: 24px;
  }

  .levels-grid {
    grid-template-columns: 1fr;
    gap: 20px;
  }
}
</style>

