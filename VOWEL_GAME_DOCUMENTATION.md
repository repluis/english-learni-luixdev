# 🎮 Vowel Pronunciation Game - Documentación Completa

## 📋 Descripción General

El **Vowel Pronunciation Game** es la primera actividad de aprendizaje del módulo "Vowels" en English Learning LC. Es un juego interactivo donde los estudiantes tienen **5 segundos** para escribir la pronunciación de cada vocal inglesa. Si no lo hacen en tiempo, pierden y deben reintentar.

---

## 📚 Estructura de Datos

### Tabla: `learning_categories`

Almacena las categorías de aprendizaje del módulo uno.

| Campo | Tipo | Descripción |
|-------|------|-------------|
| `id` | ID | Clave primaria |
| `name` | string | Nombre de categoría (Vowels, Alphabet, etc) |
| `description` | text | Descripción |
| `slug` | string | URL-friendly (vowels, alphabet, etc) |
| `icon` | string | Emoji o ícono |
| `order` | integer | Orden de aparición |
| `level` | string | beginner, intermediate, advanced |
| `total_items` | integer | Cantidad de ítems |
| `image_url` | text | Imagen de portada |
| `is_active` | boolean | Activa/Inactiva ✅ |
| `created_at` | timestamp | Fecha creación ✅ |
| `updated_at` | timestamp | Fecha actualización ✅ |

**Categorías Predefinidas:**
- Vowels 🔤 (5 vocales)
- Alphabet 🔡 (26 letras)
- Numbers 🔢 (20 números)
- Colors 🎨 (15 colores)
- Fruits 🍎 (20 frutas)
- Vegetables 🥕 (18 vegetales)
- Family 👨‍👩‍👧‍👦 (12 miembros)
- Body Parts 💪 (25 partes)
- Days of the Week 📅 (7 días)
- Months 📆 (12 meses)
- Seasons 🍂 (4 estaciones)
- Animals 🦁 (30 animales)
- Weather ⛅ (15 palabras)

### Tabla: `vowels`

Almacena las 5 vocales con pronunciación completa.

| Campo | Tipo | Ejemplo |
|-------|------|---------|
| `id` | ID | 1 |
| `letter` | string | A, E, I, O, U |
| `uppercase_letter` | string | A |
| `lowercase_letter` | string | a |
| `pronunciation` | string | /eɪ/ (IPA) |
| `pronunciation_phonetic` | string | ay (escrito) |
| `example_word` | text | apple |
| `example_sentence` | text | An apple is red. |
| `audio_url` | string | URL del audio |
| `order` | integer | 1-5 |
| `description` | text | Descripción |
| `is_active` | boolean | true ✅ |
| `created_at` | timestamp | ✅ |
| `updated_at` | timestamp | ✅ |

**Vocales de Ejemplo:**

```
A: ay    /eɪ/    - apple: An apple is red.
E: ee    /i:/    - elephant: The elephant is big.
I: eye   /aɪ/    - ice cream: I like ice cream.
O: oh    /oʊ/    - orange: The orange is sweet.
U: you   /juː/   - umbrella: I have an umbrella.
```

---

## 🎮 Mecánica del Juego

### Reglas:

1. **Tiempo Límite**: 5 segundos por vocal
2. **Objetivo**: Escribir la pronunciación fonética (ej: "ay", "ee", "eye")
3. **Puntuación**:
   - ✅ Respuesta correcta: +1 punto
   - ❌ Respuesta incorrecta: -1 punto
   - ⏱️ Tiempo agotado: -1 punto

4. **Retroalimentación Inmediata**:
   - Verde ✅: Respuesta correcta
   - Rojo ❌: Respuesta incorrecta
   - Amarillo ⏱️: Tiempo agotado

5. **Fin del Juego**:
   - Después de 5 vocales
   - Muestra puntuación final y exactitud en %

### Flow del Juego:

```
Inicio
  ↓
Mostrar Vocal (A)
  ↓
Timer: 5s ← 4s ← 3s ← 2s ← 1s
  ↓
Usuario escribe respuesta
  ↓
Verificar respuesta
  ↓
Feedback (correcto/incorrecto/tiempo agotado)
  ↓
Siguiente Vocal
  ↓ (Repetir 5 veces)
Fin del Juego → Mostrar Resultados
```

---

## 🏗️ Estructura de Archivos

### Backend

```
app/Models/
  ├── LearningCategory.php     # Modelo para categorías
  └── Vowel.php               # Modelo para vocales

database/migrations/
  ├── 2025_11_21_053844_create_learning_categories_table.php
  └── 2025_11_21_053900_create_vowels_table.php

database/seeders/
  ├── LearningCategorySeeder.php  # 13 categorías
  └── VowelSeeder.php             # 5 vocales
```

### Frontend

```
resources/js/
  ├── components/
  │   └── VowelGame.vue           # Componente principal del juego
  ├── pages/
  │   └── VowelGamePage.vue        # Página del juego
  ├── stores/
  │   └── vowelGameStore.js        # Store Pinia
  ├── composables/
  │   └── useVowelApi.js          # Hook para API
  └── router/
      └── index.js                # Router configurado
```

---

## 💻 Implementación Frontend

### Componente VowelGame.vue

**Funcionalidades:**
- ✅ Mostrar vocal actual
- ⏱️ Timer de 5 segundos
- 📝 Input para escribir pronunciación
- 💡 Botón de ayuda (hint)
- 📊 Estadísticas en tiempo real
- 🎉 Pantalla de resultados

**Props:** Ninguno (obtiene datos del backend)

**Emits:** 
- Navega a / al terminar

**Estados Clave:**
```javascript
vowels                // Array de vocales
currentVowelIndex    // Índice actual
userAnswer           // Respuesta del usuario
timeLeft             // Segundos restantes (5 - 0)
correctCount         // Vocales correctas
wrongCount           // Vocales incorrectas
gameFinished         // true cuando terminó
feedbackMessage      // Mensaje de feedback
```

### Store (Pinia)

```javascript
// useVowelGameStore()
state: {
  vowels, currentVowelIndex, score,
  correctCount, wrongCount, timeLeft,
  isPlaying, gameFinished, vowelResults
}

getters: {
  totalVowels, currentVowel, accuracy (%)
}

actions: {
  setVowels(newVowels)
  startGame()
  recordCorrectAnswer(vowel, userAnswer)
  recordWrongAnswer(vowel, userAnswer)
  nextVowel()
  endGame()
  resetGame()
}
```

### Composable (useVowelApi)

```javascript
const { get } = useApi();

// Fetch vocales
const vowels = await fetchVowels();
// GET /api/vowels

// Fetch vocal por ID
const vowel = await fetchVowelById(1);
// GET /api/vowels/1
```

---

## 📡 API Endpoints (Backend)

### GET /api/vowels

Obtener todas las vocales activas.

**Response:**
```json
[
  {
    "id": 1,
    "letter": "A",
    "uppercase_letter": "A",
    "lowercase_letter": "a",
    "pronunciation": "/eɪ/",
    "pronunciation_phonetic": "ay",
    "example_word": "apple",
    "example_sentence": "An apple is red.",
    "audio_url": null,
    "order": 1,
    "description": "The first vowel of the alphabet",
    "is_active": true,
    "created_at": "2025-11-21T05:39:00Z",
    "updated_at": "2025-11-21T05:39:00Z"
  },
  // ... más vocales
]
```

### GET /api/vowels/{id}

Obtener una vocal específica.

**Response:** Similar a arriba (un objeto)

### GET /api/learning-categories

Obtener todas las categorías.

**Response:**
```json
[
  {
    "id": 1,
    "name": "Vowels",
    "description": "Learn the five vowels...",
    "slug": "vowels",
    "icon": "🔤",
    "order": 1,
    "level": "beginner",
    "total_items": 5,
    "is_active": true
  },
  // ... más categorías
]
```

---

## 🚀 Configuración e Instalación

### 1. Ejecutar Migraciones

```bash
php artisan migrate
```

### 2. Ejecutar Seeders

```bash
# Cargar todas las categorías y vocales
php artisan db:seed --class=LearningCategorySeeder
php artisan db:seed --class=VowelSeeder

# O ejecutar todos los seeders
php artisan db:seed
```

### 3. Crear Controlador API (Backend)

```php
// app/Http/Controllers/Api/VowelController.php
<?php
namespace App\Http\Controllers\Api;

use App\Models\Vowel;
use Illuminate\Http\JsonResponse;

class VowelController extends Controller
{
    public function index(): JsonResponse
    {
        $vowels = Vowel::active()->ordered()->get();
        return response()->json($vowels);
    }

    public function show($id): JsonResponse
    {
        $vowel = Vowel::findOrFail($id);
        return response()->json($vowel);
    }
}
```

### 4. Crear Rutas API

```php
// routes/api.php
use App\Http\Controllers\Api\VowelController;

Route::get('/vowels', [VowelController::class, 'index']);
Route::get('/vowels/{id}', [VowelController::class, 'show']);
```

---

## 🎮 Cómo Jugar

### Desde el Frontend:

1. Navega a `/game/vowels`
2. Lee la vocal mostrada (ej: **A**)
3. Escribe su pronunciación (ej: **ay**)
4. Presiona "Submit" o Enter
5. Verás feedback inmediato
6. Pasa a la siguiente vocal
7. Después de 5 vocales, verás tu puntuación

### Puntuación:

- **Exactitud**: (Correctas / Total) × 100%
- **Score**: Cantidad de respuestas correctas
- **Resultado Final**: Excelente (4-5), Bueno (2-3), Intenta Nuevamente (0-1)

---

## 🎨 Estilos y UI

### Colores Principales:

```css
Primary: #0066cc (Azul)
Success: #4caf50 (Verde)
Error: #f44336 (Rojo)
Warning: #ff9800 (Naranja)
Background: Linear gradient (Púrpura)
```

### Animaciones:

- **slideIn**: Aparición suave de vocal
- **shake**: Vibración al error
- **fadeIn**: Entrada de feedback
- **Timer**: Barra que se reduce

---

## ✅ Convenciones Aplicadas

✅ **TODO EN INGLÉS**
- Nombres de componentes: VowelGame.vue
- Variables: currentVowel, timeLeft, correctCount
- Métodos: checkAnswer(), nextVowel(), endGame()

✅ **BOOLEANOS PARA ESTADOS**
- is_active (tabla)
- gameFinished, isChecking

✅ **ESTRUCTURA DDD**
- Models en app/Models/
- API endpoints retornan datos formateados
- Lógica de negocio en componentes/stores

✅ **Campos Obligatorios**
- id, is_active, created_at, updated_at

✅ **snake_case EN BD**
- pronunciation_phonetic, example_sentence

---

## 📝 Próximos Pasos

1. ✅ Crear tabla de categorías de aprendizaje
2. ✅ Crear tabla de vocales
3. ✅ Crear componente del juego
4. ✅ Crear store Pinia
5. ⏭️ Crear controlador API
6. ⏭️ Crear rutas API
7. ⏭️ Crear tabla de progreso del usuario
8. ⏭️ Agregar tracking de puntuaciones

---

## 🐛 Troubleshooting

### El juego no carga:

1. Verificar API endpoint: `GET /api/vowels`
2. Verificar CORS si es necesario
3. Revisar console del navegador

### Timer no funciona:

1. Verificar que el setInterval se ejecute
2. Revisar console para errores

### Respuestas no se validan:

1. Verificar que `pronunciation_phonetic` sea exacto
2. Considerar case-insensitive en validación

---

**Tabla creada y configurada siguiendo todas las convenciones del proyecto** ✅

