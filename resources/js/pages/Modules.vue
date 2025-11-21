<template>
  <div class="py-12">
    <div class="mb-8">
      <h1 class="text-4xl font-bold text-indigo-600">Módulos de Aprendizaje</h1>
      <p class="text-gray-600 mt-2">Selecciona un módulo para comenzar a aprender</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div 
        v-for="module in modules" 
        :key="module.id"
        class="bg-white rounded-lg shadow-md hover:shadow-lg transition p-6"
      >
        <div class="mb-4">
          <span class="text-4xl">{{ module.icon }}</span>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ module.name }}</h3>
        <p class="text-gray-600 text-sm mb-4">{{ module.description }}</p>
        
        <div class="mb-4">
          <div class="bg-gray-200 rounded-full h-2">
            <div 
              class="bg-indigo-600 h-2 rounded-full transition-all"
              :style="{ width: module.progress + '%' }"
            ></div>
          </div>
          <p class="text-xs text-gray-600 mt-1">{{ module.progress }}% completado</p>
        </div>

        <button 
          class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded transition"
        >
          Acceder
        </button>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Modules',
  data() {
    return {
      modules: [
        {
          id: 1,
          name: 'Nivel Principiante',
          icon: '🌱',
          description: 'Aprende las bases del inglés desde cero',
          progress: 0
        },
        {
          id: 2,
          name: 'Nivel Intermedio',
          icon: '📚',
          description: 'Mejora tus habilidades de comunicación',
          progress: 0
        },
        {
          id: 3,
          name: 'Nivel Avanzado',
          icon: '🚀',
          description: 'Domina conversaciones complejas',
          progress: 0
        },
        {
          id: 4,
          name: 'Vocabulario Profesional',
          icon: '💼',
          description: 'Vocabulario para el entorno laboral',
          progress: 0
        },
        {
          id: 5,
          name: 'Pronunciación',
          icon: '🎙️',
          description: 'Mejora tu pronunciación y fluidez',
          progress: 0
        },
        {
          id: 6,
          name: 'Escritura',
          icon: '✍️',
          description: 'Aprende a escribir correctamente',
          progress: 0
        }
      ]
    };
  }
};
</script>

<style scoped>
</style>

