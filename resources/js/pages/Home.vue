<template>
  <div class="py-12">
    <div class="max-w-3xl mx-auto">
      <div class="bg-white rounded-lg shadow-lg p-8">
        <h1 class="text-4xl font-bold text-indigo-600 mb-4">Bienvenido a English Learning</h1>
        <p class="text-gray-700 text-lg mb-6">
          Una plataforma moderna para aprender inglés de forma interactiva y progresiva.
        </p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 my-8">
          <div class="bg-gradient-to-br from-blue-400 to-blue-600 rounded-lg p-6 text-white">
            <h3 class="text-2xl font-bold mb-2">📚 Módulos</h3>
            <p>Aprende en módulos estructurados y organizados</p>
          </div>
          
          <div class="bg-gradient-to-br from-purple-400 to-purple-600 rounded-lg p-6 text-white">
            <h3 class="text-2xl font-bold mb-2">🎯 Progreso</h3>
            <p>Sigue tu avance en cada lección</p>
          </div>
          
          <div class="bg-gradient-to-br from-pink-400 to-pink-600 rounded-lg p-6 text-white">
            <h3 class="text-2xl font-bold mb-2">⭐ Logros</h3>
            <p>Desbloquea logros y certificados</p>
          </div>
        </div>

        <div class="text-center">
          <router-link 
            to="/modules"
            class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-lg transition transform hover:scale-105"
          >
            Comenzar a Aprender →
          </router-link>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Home'
};
</script>

<style scoped>
</style>

