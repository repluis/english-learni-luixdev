# 🎯 Convenciones de Código - English Learning LC

## 🌍 Regla Principal: TODO EN INGLÉS

**Todos los desarrollos deben ser 100% en inglés:**
- Variables
- Métodos
- Funciones
- Propiedades
- Clases
- Comentarios
- Documentación

---

## 📌 Convenciones por Sección

### 1️⃣ Backend - PHP/Laravel

#### Variables
```php
// ✅ CORRECTO
$userName = 'John Doe';
$userEmail = 'john@example.com';
$isActive = true;
$moduleCount = 5;
$learningProgress = 0.75;

// ❌ INCORRECTO
$nombre_usuario = 'John Doe';
$correo_usuario = 'john@example.com';
$activo = true;
$cantidad_modulos = 5;
$progreso_aprendizaje = 0.75;
```

#### Métodos y Funciones
```php
// ✅ CORRECTO
public function getUserById($userId)
public function calculateProgress($userId)
public function updateUserStatus($userId, $status)
public function getActiveModules()
private function validateEmail($email)

// ❌ INCORRECTO
public function obtenerUsuarioPorId($idUsuario)
public function calcularProgreso($idUsuario)
public function actualizarEstadoUsuario($idUsuario, $estado)
public function obtenerModulosActivos()
private function validarCorreo($correo)
```

#### Clases y Propiedades
```php
// ✅ CORRECTO
class UserController
class ModuleRepository
class LessonService
public $userName;
private $userEmail;
protected $moduleId;

// ❌ INCORRECTO
class ControladorUsuario
class RepositorioModulo
class ServicioLeccion
public $nombre_usuario;
private $correo_usuario;
protected $id_modulo;
```

#### Comentarios
```php
// ✅ CORRECTO
/**
 * Get user by ID
 * @param int $userId - The user ID
 * @return User|null - The user object or null if not found
 */
public function getUserById($userId)
{
    return User::find($userId);
}

// ✅ TAMBIÉN ACEPTABLE (comentarios cortos en español)
// Obtener usuario por ID
public function getUserById($userId)
{
    return User::find($userId);
}

// ❌ MEJOR EVITAR
public function obtenerUsuario($id)
{
    // Retorna el usuario
    return Usuario::find($id);
}
```

#### Enums y Constantes
```php
// ✅ CORRECTO
const STATUS_ACTIVE = 'active';
const STATUS_INACTIVE = 'inactive';
const DIFFICULTY_EASY = 'easy';
const DIFFICULTY_MEDIUM = 'medium';
const DIFFICULTY_HARD = 'hard';

enum UserStatus: string
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case SUSPENDED = 'suspended';
}

// ❌ INCORRECTO
const ESTADO_ACTIVO = 'activo';
const ESTADO_INACTIVO = 'inactivo';
const DIFICULTAD_FACIL = 'facil';
```

---

### 2️⃣ Frontend - Vue.js 3

#### Variables Reactivas
```javascript
// ✅ CORRECTO
const userName = ref('');
const userEmail = ref('');
const isLoading = ref(false);
const moduleList = ref([]);
const currentLesson = ref(null);
const completionPercentage = ref(0);

// ❌ INCORRECTO
const nombre_usuario = ref('');
const correo_usuario = ref('');
const cargando = ref(false);
const lista_modulos = ref([]);
const leccion_actual = ref(null);
const porcentaje_completacion = ref(0);
```

#### Métodos en Componentes
```javascript
// ✅ CORRECTO
const fetchUserProfile = async () => { ... }
const updateUserEmail = async (email) => { ... }
const getModulesByLevel = (level) => { ... }
const calculateProgress = () => { ... }
const validateForm = () => { ... }

// ❌ INCORRECTO
const obtenerPerfilUsuario = async () => { ... }
const actualizarCorreoUsuario = async (correo) => { ... }
const obtenerModulosPorNivel = (nivel) => { ... }
const calcularProgreso = () => { ... }
const validarFormulario = () => { ... }
```

#### Propiedades de Componentes
```javascript
// ✅ CORRECTO
const props = defineProps({
  moduleId: Number,
  userName: String,
  isCompleted: Boolean
});

const emit = defineEmits(['update-status', 'complete-lesson']);

// ❌ INCORRECTO
const props = defineProps({
  id_modulo: Number,
  nombre_usuario: String,
  completado: Boolean
});

const emit = defineEmits(['actualizar-estado', 'completar-leccion']);
```

#### Computed Properties
```javascript
// ✅ CORRECTO
const completedLessons = computed(() => {
  return lessons.value.filter(lesson => lesson.isCompleted);
});

const totalProgress = computed(() => {
  return (completedLessons.value.length / lessons.value.length) * 100;
});

// ❌ INCORRECTO
const leccionesCompletadas = computed(() => {
  return lecciones.value.filter(leccion => leccion.completada);
});

const progresoTotal = computed(() => {
  return (leccionesCompletadas.value.length / lecciones.value.length) * 100;
});
```

#### Watchers
```javascript
// ✅ CORRECTO
watch(
  () => props.moduleId,
  (newModuleId) => {
    fetchModuleDetails(newModuleId);
  }
);

watch(isLoading, (newValue) => {
  if (!newValue) {
    console.log('Loading completed');
  }
});

// ❌ INCORRECTO
watch(
  () => props.id_modulo,
  (nuevoIdModulo) => {
    obtenerDetallesModulo(nuevoIdModulo);
  }
);
```

---

### 3️⃣ Bases de Datos

#### Nombres de Tablas
```sql
/* ✅ CORRECTO - Plural en inglés */
modules
lessons
users
user_progress
learning_exercises
module_categories

/* ❌ INCORRECTO */
modulos
lecciones
usuarios
progreso_usuarios
ejercicios_aprendizaje
categorias_modulos
```

#### Nombres de Columnas
```sql
/* ✅ CORRECTO - Singular en inglés, snake_case */
id
user_id
module_id
title
description
status
created_at
updated_at
is_completed
completed_at

/* ❌ INCORRECTO */
id_usuario
id_modulo
titulo
descripcion
estado
fecha_creacion
fecha_actualizacion
completado
fecha_completacion
```

#### Valores de Enum/Status
```sql
/* ✅ CORRECTO */
INSERT INTO modules (title, status) VALUES ('Module 1', 'active');
INSERT INTO user_progress (status) VALUES ('in_progress');
INSERT INTO exercises (difficulty) VALUES ('medium');

/* ❌ INCORRECTO */
INSERT INTO modulos (titulo, estado) VALUES ('Módulo 1', 'activo');
INSERT INTO progreso_usuarios (estado) VALUES ('en_progreso');
INSERT INTO ejercicios (dificultad) VALUES ('medio');
```

---

### 4️⃣ Archivos y Carpetas

#### Modelos/Entidades
```
✅ CORRECTO
app/Models/User.php
app/Models/Module.php
app/Models/Lesson.php
app/Models/UserProgress.php

❌ INCORRECTO
app/Models/Usuario.php
app/Models/Modulo.php
app/Models/Leccion.php
app/Models/ProgressoUsuario.php
```

#### Controladores
```
✅ CORRECTO
app/Http/Controllers/UserController.php
app/Http/Controllers/ModuleController.php
app/Http/Controllers/LessonController.php

❌ INCORRECTO
app/Http/Controllers/UsuarioController.php
app/Http/Controllers/ModuloController.php
app/Http/Controllers/LeccionController.php
```

#### Componentes Vue
```
✅ CORRECTO
resources/js/components/ModuleCard.vue
resources/js/components/LessonList.vue
resources/js/components/UserProfile.vue

❌ INCORRECTO
resources/js/components/tarjeta_modulo.vue
resources/js/components/lista_lecciones.vue
resources/js/components/perfil_usuario.vue
```

#### Stores (Pinia)
```
✅ CORRECTO
resources/js/stores/userStore.js
resources/js/stores/moduleStore.js
resources/js/stores/lessonStore.js

❌ INCORRECTO
resources/js/stores/almacenamientoUsuario.js
resources/js/stores/almacenamientoModulo.js
resources/js/stores/almacenamientoLeccion.js
```

---

## 🔤 Casos de Nombres

### camelCase
```
✅ CORRECTO PARA:
- Variables: userName, userEmail
- Métodos: getUserById(), calculateProgress()
- Funciones: fetchData(), validateEmail()
- Propiedades: moduleTitle, lessonDescription
```

### snake_case
```
✅ CORRECTO PARA:
- Columnas de BD: user_id, module_title, is_completed
- Constantes: STATUS_ACTIVE, DIFFICULTY_EASY
- Archivos de configuración: database_config.php
- Funciones helper: get_user_name(), format_date()
```

### PascalCase
```
✅ CORRECTO PARA:
- Clases: UserController, ModuleService
- Componentes Vue: ModuleCard.vue, UserProfile.vue
- Interfaces: UserInterface, ModuleInterface
- Enums: UserStatus, ModuleDifficulty
```

### UPPER_SNAKE_CASE
```
✅ CORRECTO PARA:
- Constantes: MAX_ATTEMPTS, DEFAULT_LEVEL
- Enumeraciones: STATUS_ACTIVE, TYPE_EXERCISE
```

---

## 📋 Checklist para Cada Desarrollo

Antes de hacer un commit, verifica:

- [ ] ¿Todas las variables están en inglés?
- [ ] ¿Todos los métodos/funciones están en inglés?
- [ ] ¿Todos los nombres de clases están en PascalCase?
- [ ] ¿Todas las propiedades/variables están en camelCase?
- [ ] ¿Los nombres de tablas están en plural inglés?
- [ ] ¿Los nombres de columnas están en snake_case inglés?
- [ ] ¿Incluyen campos `status`, `created_at`, `updated_at`?
- [ ] ¿No hay caracteres especiales o acentos?
- [ ] ¿Los comentarios están en inglés (o al menos claros)?
- [ ] ¿Se siguió la estructura de carpetas?

---

## 📚 Ejemplos Reales

### Ejemplo 1: Completo (Módulo INCORRECTO → CORRECTO)

```php
// ❌ ANTES (INCORRECTO)
class ModuloControlador {
    public function obtenerModulos() {
        $modulos = Modulo::where('estado', 'activo')->get();
        return response()->json($modulos);
    }

    public function guardarModulo(Request $request) {
        $nombre = $request->input('nombre');
        $descripcion = $request->input('descripcion');
        $modulo = Modulo::create([
            'nombre' => $nombre,
            'descripcion' => $descripcion,
            'estado' => 'activo'
        ]);
        return response()->json($modulo);
    }
}

// ✅ DESPUÉS (CORRECTO)
class ModuleController {
    public function getModules() {
        $modules = Module::where('status', 'active')->get();
        return response()->json($modules);
    }

    public function storeModule(Request $request) {
        $title = $request->input('title');
        $description = $request->input('description');
        $module = Module::create([
            'title' => $title,
            'description' => $description,
            'status' => 'active'
        ]);
        return response()->json($module);
    }
}
```

### Ejemplo 2: Migración CORRECTA

```php
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique();
            $table->text('description');
            $table->integer('level');
            $table->string('status')->default('active');
            $table->timestamps();
            $table->index('status');
        });
    }

    public function down(): void {
        Schema::dropIfExists('modules');
    }
};
```

### Ejemplo 3: Componente Vue CORRECTO

```vue
<template>
  <div class="module-container">
    <h1>{{ module.title }}</h1>
    <p>{{ module.description }}</p>
    <button @click="completeModule">Complete</button>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useApi } from '@/composables/useApi';

const props = defineProps({
  moduleId: Number
});

const emit = defineEmits(['module-completed']);

const module = ref(null);
const isLoading = ref(false);

const isCompleted = computed(() => module.value?.status === 'completed');

const fetchModuleDetails = async () => {
  isLoading.value = true;
  try {
    const { get } = useApi();
    module.value = await get(`/api/modules/${props.moduleId}`);
  } finally {
    isLoading.value = false;
  }
};

const completeModule = async () => {
  const { put } = useApi();
  await put(`/api/modules/${props.moduleId}`, {
    status: 'completed'
  });
  emit('module-completed');
};

fetchModuleDetails();
</script>

<style scoped>
.module-container {
  padding: 20px;
}
</style>
```

---

## 🎯 Resumen Rápido

| Tipo | Convención | Ejemplo |
|------|-----------|---------|
| Variables | camelCase | `userName`, `isActive` |
| Constantes | UPPER_SNAKE_CASE | `MAX_ATTEMPTS`, `DEFAULT_LEVEL` |
| Funciones | camelCase | `getUserById()`, `calculateProgress()` |
| Métodos | camelCase | `fetchData()`, `updateStatus()` |
| Clases | PascalCase | `UserController`, `ModuleService` |
| Tablas | Plural lowercase | `modules`, `users`, `lessons` |
| Columnas | snake_case | `user_id`, `created_at`, `is_active` |
| Status | lowercase | `active`, `inactive`, `completed` |
| Componentes | PascalCase | `ModuleCard.vue`, `UserProfile.vue` |
| Stores | camelCase | `userStore.js`, `moduleStore.js` |

---

**¡Recuerda: TODO EN INGLÉS! 🌍**

