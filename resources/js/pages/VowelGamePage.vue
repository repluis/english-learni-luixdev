<template>
  <div class="vowel-game-page">
    <VowelGame />
  </div>
</template>

<script setup>
import VowelGame from '../components/VowelGame.vue';
</script>

<style scoped>
.vowel-game-page {
  min-height: 100vh;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  padding: 20px 0;
}
</style>

