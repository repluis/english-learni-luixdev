# 📚 Tabla Vocabulary - Documentación Completa

## 🎯 Propósito

La tabla `vocabulary` almacena palabras en inglés con sus traducciones al español, pronunciación, formas verbales, categorías y niveles de dificultad. Es la base para el módulo de aprendizaje de vocabulario.

---

## 📊 Estructura de la Tabla

### Campos Obligatorios (DDD)

| Campo | Tipo | Descripción |
|-------|------|-------------|
| `id` | ID | Clave primaria |
| `is_active` | boolean | Si la palabra está activa (true/false) |
| `created_at` | timestamp | Fecha de creación |
| `updated_at` | timestamp | Fecha de actualización |

### Campos de Palabras

| Campo | Tipo | Descripción | Ejemplo |
|-------|------|-------------|---------|
| `spanish_word` | string | Palabra en español (ÚNICO) | "ser/estar" |
| `english_word` | string | Traducción al inglés (ÚNICO) | "to be" |
| `pronunciation` | string | Pronunciación fonética | "/tə bi:/" |
| `category` | string | Categoría gramatical | "verb" |

### Campos de Formas Verbales

| Campo | Tipo | Descripción | Ejemplo |
|-------|------|-------------|---------|
| `infinitive_form` | string | Forma infinitiva | "to be" |
| `present_form` | string | Presente | "am, is, are" |
| `past_form` | string | Pasado | "was, were" |
| `future_form` | string | Futuro | "will be" |
| `present_continuous` | string | Presente continuo | "being" |
| `past_continuous` | string | Pasado continuo | "was/were being" |
| `present_perfect` | string | Presente perfecto | "have/has been" |
| `past_perfect` | string | Pasado perfecto | "had been" |

### Campos Adicionales

| Campo | Tipo | Descripción | Valores |
|-------|------|-------------|--------|
| `example_sentence` | text | Oración de ejemplo | "I am a student." |
| `difficulty` | string | Nivel de dificultad | "beginner", "intermediate", "advanced" |
| `notes` | text | Notas adicionales | "Most irregular verb..." |
| `image_url` | string | URL de imagen (opcional) | "https://..." |
| `is_featured` | boolean | Si está destacada | true/false |

---

## 🎭 Categorías Gramaticales

```php
'noun' => 'Noun',                   // Sustantivo
'verb' => 'Verb',                   // Verbo
'adjective' => 'Adjective',         // Adjetivo
'adverb' => 'Adverb',               // Adverbio
'preposition' => 'Preposition',     // Preposición
'conjunction' => 'Conjunction',     // Conjunción
'pronoun' => 'Pronoun',             // Pronombre
'article' => 'Article',             // Artículo
```

---

## 📈 Niveles de Dificultad

```php
'beginner' => 'Beginner'            // Principiante
'intermediate' => 'Intermediate'    // Intermedio
'advanced' => 'Advanced'            // Avanzado
```

---

## 💻 Uso en PHP

### Obtener Palabras Activas

```php
$activeWords = Vocabulary::active()->get();
```

### Obtener por Categoría

```php
$verbs = Vocabulary::byCategory('verb')->get();
$nouns = Vocabulary::byCategory('noun')->get();
```

### Obtener por Dificultad

```php
$beginnerWords = Vocabulary::byDifficulty('beginner')->get();
```

### Palabras Destacadas

```php
$featured = Vocabulary::featured()->active()->get();
```

### Buscar Palabra

```php
$results = Vocabulary::searchWord('book')->get();
// Busca en spanish_word y english_word
```

### Obtener Formas Verbales

```php
$vocabulary = Vocabulary::where('english_word', 'to be')->first();
$verbForms = $vocabulary->getVerbForms();
// Retorna array con todas las formas
```

### Verificar Categoría

```php
if ($vocabulary->isVerb()) {
    // Es un verbo
}

if ($vocabulary->isNoun()) {
    // Es un sustantivo
}

if ($vocabulary->isAdjective()) {
    // Es un adjetivo
}
```

---

## 🎨 Uso en Vue.js

### Obtener Datos del Backend

```javascript
import { useApi } from '@/composables/useApi';

const { get } = useApi();

const vocabulary = ref(null);

const fetchWord = async (wordId) => {
  vocabulary.value = await get(`/api/vocabulary/${wordId}`);
};
```

### Mostrar Palabra

```vue
<template>
  <div class="vocabulary-card" v-if="vocabulary && vocabulary.isActive">
    <!-- Palabra en español -->
    <h2 class="spanish">{{ vocabulary.spanishWord }}</h2>
    
    <!-- Traducción -->
    <h3 class="english">{{ vocabulary.englishWord }}</h3>
    
    <!-- Pronunciación -->
    <p class="pronunciation">
      📢 {{ vocabulary.pronunciation }}
    </p>
    
    <!-- Categoría -->
    <span class="category">{{ vocabulary.category }}</span>
    
    <!-- Nivel de dificultad -->
    <span class="difficulty" :class="vocabulary.difficulty">
      {{ vocabulary.difficulty }}
    </span>
    
    <!-- Ejemplo -->
    <p class="example" v-if="vocabulary.exampleSentence">
      📝 {{ vocabulary.exampleSentence }}
    </p>
    
    <!-- Formas verbales (si es verbo) -->
    <div v-if="vocabulary.category === 'verb'" class="verb-forms">
      <h4>Verb Forms:</h4>
      <ul>
        <li><strong>Infinitive:</strong> {{ vocabulary.infinitiveForm }}</li>
        <li><strong>Present:</strong> {{ vocabulary.presentForm }}</li>
        <li><strong>Past:</strong> {{ vocabulary.pastForm }}</li>
        <li><strong>Future:</strong> {{ vocabulary.futureForm }}</li>
      </ul>
    </div>
    
    <!-- Destacada -->
    <span v-if="vocabulary.isFeatured" class="featured">
      ⭐ Featured
    </span>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useApi } from '@/composables/useApi';

const props = defineProps({
  wordId: Number
});

const vocabulary = ref(null);
const { get } = useApi();

onMounted(async () => {
  vocabulary.value = await get(`/api/vocabulary/${props.wordId}`);
});
</script>

<style scoped>
.vocabulary-card {
  padding: 20px;
  border-radius: 8px;
  background: #f9f9f9;
  border: 1px solid #ddd;
}

.spanish {
  font-size: 24px;
  color: #333;
}

.english {
  font-size: 20px;
  color: #0066cc;
}

.pronunciation {
  color: #666;
  font-style: italic;
}

.category {
  display: inline-block;
  padding: 4px 8px;
  background: #e0e0e0;
  border-radius: 4px;
  font-size: 12px;
}

.difficulty {
  display: inline-block;
  padding: 4px 8px;
  border-radius: 4px;
  font-size: 12px;
  margin-left: 8px;
}

.difficulty.beginner {
  background: #90EE90;
  color: #333;
}

.difficulty.intermediate {
  background: #FFD700;
  color: #333;
}

.difficulty.advanced {
  background: #FF6B6B;
  color: white;
}

.example {
  background: white;
  padding: 10px;
  border-left: 3px solid #0066cc;
  margin-top: 10px;
}

.verb-forms {
  margin-top: 15px;
  padding: 10px;
  background: white;
  border-radius: 4px;
}

.featured {
  display: block;
  margin-top: 10px;
  color: #FFD700;
  font-weight: bold;
}
</style>
```

---

## 🗂️ Pinia Store para Vocabulario

```javascript
import { defineStore } from 'pinia';
import { useApi } from '@/composables/useApi';

export const useVocabularyStore = defineStore('vocabulary', {
  state: () => ({
    vocabulary: [],
    currentWord: null,
    filters: {
      category: null,
      difficulty: null,
      searchTerm: ''
    },
    loading: false
  }),

  getters: {
    filteredVocabulary: (state) => {
      return state.vocabulary.filter(word => {
        if (state.filters.category && word.category !== state.filters.category) {
          return false;
        }
        if (state.filters.difficulty && word.difficulty !== state.filters.difficulty) {
          return false;
        }
        if (state.filters.searchTerm) {
          return word.spanishWord.includes(state.filters.searchTerm) ||
                 word.englishWord.includes(state.filters.searchTerm);
        }
        return true;
      });
    },

    verbsOnly: (state) => {
      return state.vocabulary.filter(w => w.category === 'verb');
    },

    nounsOnly: (state) => {
      return state.vocabulary.filter(w => w.category === 'noun');
    }
  },

  actions: {
    async fetchVocabulary() {
      const { get } = useApi();
      this.loading = true;
      try {
        this.vocabulary = await get('/api/vocabulary');
      } finally {
        this.loading = false;
      }
    },

    setFilter(filterName, value) {
      this.filters[filterName] = value;
    },

    setCurrentWord(word) {
      this.currentWord = word;
    },

    async addVocabulary(data) {
      const { post } = useApi();
      const newWord = await post('/api/vocabulary', data);
      this.vocabulary.push(newWord);
    },

    async updateVocabulary(wordId, data) {
      const { put } = useApi();
      const updated = await put(`/api/vocabulary/${wordId}`, data);
      const index = this.vocabulary.findIndex(w => w.id === wordId);
      if (index !== -1) {
        this.vocabulary[index] = updated;
      }
    }
  }
});
```

---

## 🚀 Ejecutar la Migración y Seeder

```bash
# Ejecutar la migración
php artisan migrate

# Ejecutar el seeder con datos de ejemplo
php artisan db:seed --class=VocabularySeeder

# O ejecutar todos los seeders
php artisan db:seed
```

---

## 📝 Consultas SQL Útiles

### Obtener todas las palabras activas

```sql
SELECT * FROM vocabulary WHERE is_active = true;
```

### Obtener verbos por dificultad

```sql
SELECT * FROM vocabulary 
WHERE category = 'verb' AND difficulty = 'beginner' AND is_active = true;
```

### Búsqueda de palabras

```sql
SELECT * FROM vocabulary 
WHERE spanish_word LIKE '%ser%' OR english_word LIKE '%be%' 
AND is_active = true;
```

### Palabras destacadas

```sql
SELECT * FROM vocabulary 
WHERE is_featured = true AND is_active = true 
ORDER BY created_at DESC;
```

---

## 🔄 Relacionar con Otras Tablas

### Progreso del Usuario con Vocabulario

```php
// User → UserProgress → Vocabulary
$user->progress()
     ->where('vocabulary_id', 123)
     ->get();
```

Tabla `user_vocabulary_progress`:
```php
$table->id();
$table->foreignId('user_id')->constrained('users');
$table->foreignId('vocabulary_id')->constrained('vocabulary');
$table->boolean('is_learned')->default(false);
$table->integer('repetitions')->default(0);
$table->timestamps();
```

---

## ✅ Checklist de Campos

Tabla `vocabulary`:
- [x] id (clave primaria)
- [x] spanish_word (único)
- [x] english_word (único)
- [x] pronunciation
- [x] category
- [x] infinitive_form, present_form, past_form, future_form
- [x] present_continuous, past_continuous, present_perfect, past_perfect
- [x] example_sentence
- [x] difficulty
- [x] notes
- [x] image_url
- [x] is_active (booleano obligatorio) ✅
- [x] is_featured (booleano)
- [x] created_at, updated_at (auditoría) ✅
- [x] Índices para búsqueda rápida

---

**Tabla creada siguiendo todas las convenciones del proyecto English Learning LC** ✅

