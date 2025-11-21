<template>
  <div class="alphabet-game-page">
    <AlphabetGame />
  </div>
</template>

<script setup>
import AlphabetGame from './components/AlphabetGame.vue';
</script>

<style scoped>
.alphabet-game-page {
  min-height: 100vh;
  background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
  padding: 20px 0;
}
</style>

