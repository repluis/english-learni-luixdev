# Configuración General del Proyecto - English Learning LC

## 🌍 Idioma del Código

**Toda el código del proyecto debe estar en INGLÉS:**

- ✅ Variables
- ✅ Métodos
- ✅ Funciones
- ✅ Clases
- ✅ Propiedades
- ✅ Comentarios (preferiblemente)
- ✅ Nombres de campos en BD
- ✅ Nombres de tablas

**Ejemplo:**
```php
// ✅ CORRECTO
public function getUsersByStatus($status)
{
    return User::where('status', $status)->get();
}

// ❌ INCORRECTO
public function obtenerUsuariosPorEstatus($estatus)
{
    return Usuario::where('estatus', $estatus)->get();
}
```

## 📊 Estructura de Tablas y Migraciones

Todas las tablas DEBEN incluir los siguientes campos:

### Campos Obligatorios en Todas las Tablas:

```php
// ID primario
$table->id();

// Campos de auditoría
$table->timestamps();  // created_at, updated_at

// Estado
$table->string('status')->default('active');
// Valores: 'active', 'inactive', 'deleted', etc.
```

### Estructura Completa de Tabla Estándar:

```php
Schema::create('modules', function (Blueprint $table) {
    // ID
    $table->id();
    
    // Campos específicos del negocio
    $table->string('name');
    $table->text('description');
    $table->integer('level');
    $table->integer('order')->default(0);
    
    // Estado
    $table->string('status')->default('active');
    // Valores: 'active', 'inactive', 'archived', 'deleted'
    
    // Auditoría
    $table->timestamps();
    // Crea: created_at, updated_at automáticamente
    
    // Soft deletes (opcional, si se usa)
    // $table->softDeletes();
});
```

## 📝 Convenciones de Nombrado

### Tablas:
- **Plural en inglés**
- Snake case
- Ejemplo: `modules`, `lessons`, `user_progress`, `learning_modules`

```php
// ✅ CORRECTO
Schema::create('learning_modules', function (Blueprint $table) { ... })

// ❌ INCORRECTO
Schema::create('modulos_aprendizaje', function (Blueprint $table) { ... })
```

### Columnas:
- **Singular en inglés**
- Snake case
- Ejemplo: `title`, `description`, `user_id`, `module_id`

```php
// ✅ CORRECTO
$table->string('title');
$table->text('description');
$table->unsignedBigInteger('user_id');

// ❌ INCORRECTO
$table->string('titulo');
$table->text('descripcion');
$table->unsignedBigInteger('id_usuario');
```

### Claves Foráneas:
- `{tabla_singular}_id`
- Ejemplo: `user_id`, `module_id`, `lesson_id`

```php
// ✅ CORRECTO
$table->foreignId('user_id')->constrained('users');
$table->foreignId('module_id')->constrained('modules');

// ❌ INCORRECTO
$table->foreignId('usuario_id')->constrained('usuarios');
$table->foreignId('id_modulo')->constrained('modulos');
```

### Booleanos:
- **Usar SIEMPRE booleanos, NO strings**
- Prefijo `is_` para predicados: `is_active`, `is_published`, `is_completed`
- Prefijo `has_` para posesión: `has_verified_email`, `has_premium_access`
- Valores: `true` o `false` (no strings como 'active', 'inactive')

```php
// ✅ CORRECTO - Usar BOOLEAN
$table->boolean('is_active')->default(true);
$table->boolean('has_verified_email')->default(false);
$table->boolean('is_published')->default(false);
$table->boolean('is_completed')->default(false);

// ❌ INCORRECTO - NO usar strings
$table->string('status')->default('active');
$table->enum('state', ['active', 'inactive']);
$table->string('email_verified')->default('no');
```

PostgreSQL soporta natively `boolean`, así que aprovechamos esto para:
- ✅ Mejor rendimiento
- ✅ Datos más pequeños
- ✅ Seguridad (solo 2 valores)
- ✅ Código más limpio

Ver: `BOOLEAN_CONVENTIONS.md` para detalles completos

## 🗂️ Nombrado de Archivos

### Modelos/Entidades:
- PascalCase
- Singular
- Ejemplo: `User`, `Module`, `Lesson`, `UserProgress`

```php
// ✅ CORRECTO
app/Models/User.php
app/Models/Module.php
app/Models/LearningProgress.php

// ❌ INCORRECTO
app/Modelos/usuario.php
app/Models/Modulos.php
```

### Controladores:
- PascalCase
- Singular + "Controller"
- Ejemplo: `UserController`, `ModuleController`, `LessonController`

```php
// ✅ CORRECTO
app/Http/Controllers/UserController.php
app/Http/Controllers/ModuleController.php

// ❌ INCORRECTO
app/Http/Controllers/UsuarioController.php
app/Http/Controllers/ModulosController.php
```

### Migraciones:
- Snake case
- Verb + table name
- Ejemplo: `create_modules_table.php`, `add_status_to_users_table.php`

```php
// ✅ CORRECTO
database/migrations/2025_11_21_000000_create_modules_table.php
database/migrations/2025_11_21_000001_create_lessons_table.php
database/migrations/2025_11_21_000002_add_status_to_modules_table.php

// ❌ INCORRECTO
database/migrations/2025_11_21_000000_crear_modulos_tabla.php
database/migrations/2025_11_21_000001_crear_lecciones_tabla.php
```

### Componentes Vue.js:
- PascalCase
- Singular
- Ejemplo: `ModuleCard.vue`, `LessonList.vue`, `UserProfile.vue`

```
// ✅ CORRECTO
resources/js/components/ModuleCard.vue
resources/js/components/LessonList.vue
resources/js/pages/UserProfile.vue

// ❌ INCORRECTO
resources/js/components/tarjeta_modulo.vue
resources/js/components/lista_lecciones.vue
resources/js/pages/perfil_usuario.vue
```

### Stores (Pinia):
- camelCase
- Sufijo "Store"
- Ejemplo: `moduleStore.js`, `userStore.js`, `lessonStore.js`

```
// ✅ CORRECTO
resources/js/stores/moduleStore.js
resources/js/stores/userStore.js
resources/js/stores/progressStore.js

// ❌ INCORRECTO
resources/js/stores/almacenamientoModulo.js
resources/js/stores/almacenamientoUsuario.js
```

## 🔄 Flujo de Migraciones

### Paso 1: Crear Migración
```bash
php artisan make:migration create_modules_table
```

### Paso 2: Estructura Base de Migración

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('modules', function (Blueprint $table) {
            // ID
            $table->id();
            
            // Datos específicos del negocio (EN INGLÉS)
            $table->string('title')->unique();
            $table->text('description');
            $table->integer('level'); // 1, 2, 3, etc.
            $table->integer('order')->default(0);
            
            // Estado (OBLIGATORIO)
            $table->string('status')->default('active');
            
            // Auditoría (OBLIGATORIO)
            $table->timestamps();
            // Genera: created_at, updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};
```

### Paso 3: Ejecutar Migración
```bash
php artisan migrate
```

## 📋 Checklist para Nuevas Migraciones

Al crear una nueva migración, verifica:

- ✅ Nombre de tabla: plural en inglés
- ✅ Nombres de columnas: inglés, snake_case
- ✅ Campo `id()` como clave primaria
- ✅ Campo `status` con valor por defecto
- ✅ `timestamps()` para auditoría
- ✅ Claves foráneas con nombres correctos
- ✅ Sin caracteres especiales o acentos
- ✅ Tipos de datos apropiados

## 🎯 Ejemplos de Tablas Completas

### Tabla de Módulos:
```php
Schema::create('modules', function (Blueprint $table) {
    $table->id();
    $table->string('title')->unique();
    $table->text('description');
    $table->integer('level'); // Beginner, Intermediate, Advanced
    $table->integer('order')->default(0);
    $table->string('status')->default('active'); // active, inactive, archived
    $table->timestamps();
});
```

### Tabla de Lecciones:
```php
Schema::create('lessons', function (Blueprint $table) {
    $table->id();
    $table->foreignId('module_id')->constrained('modules')->onDelete('cascade');
    $table->string('title');
    $table->text('content');
    $table->integer('order')->default(0);
    $table->string('status')->default('active');
    $table->timestamps();
});
```

### Tabla de Progreso de Usuarios:
```php
Schema::create('user_progress', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
    $table->foreignId('lesson_id')->constrained('lessons')->onDelete('cascade');
    $table->boolean('is_completed')->default(false);
    $table->integer('score')->nullable();
    $table->string('status')->default('in_progress'); // in_progress, completed, abandoned
    $table->timestamps();
});
```

## 🚀 Aplicar a Nuevos Desarrollos

Cuando solicites desarrollo:

1. **Especifica**: "Crear migración para tabla de comentarios"
2. **Se generará con**:
   - Tabla: `comments` (plural en inglés)
   - Columnas: `title`, `content`, `user_id`, `status`
   - Auditoría: `created_at`, `updated_at`
   - Todo en inglés

## 📚 Variables y Funciones - Ejemplos

### Funciones en Controllers:
```php
// ✅ CORRECTO
public function getModulesByLevel(int $level)
{
    return Module::where('level', $level)
                  ->where('status', 'active')
                  ->get();
}

public function updateModuleStatus($moduleId, $status)
{
    return Module::find($moduleId)->update(['status' => $status]);
}

// ❌ INCORRECTO
public function obtenerModulosPorNivel(int $nivel)
{
    return Modulo::where('nivel', $nivel)
                  ->where('estado', 'activo')
                  ->get();
}
```

### Variables en Vue.js:
```javascript
// ✅ CORRECTO
const moduleList = ref([]);
const isLoading = ref(false);
const currentModule = ref(null);
const completedLessons = computed(() => {
    return moduleList.value.filter(m => m.status === 'completed');
});

// ❌ INCORRECTO
const listaModulos = ref([]);
const cargando = ref(false);
const moduloActual = ref(null);
const leccionesCompletadas = computed(() => {
    return listaModulos.value.filter(m => m.estado === 'completado');
});
```

## ✅ Resumen de Reglas

| Elemento | Idioma | Ejemplo |
|----------|--------|---------|
| Variables | Inglés | `userName`, `isActive` |
| Funciones | Inglés | `getUserById()`, `updateStatus()` |
| Métodos | Inglés | `getModules()`, `saveProgress()` |
| Tablas | Inglés (Plural) | `modules`, `lessons`, `users` |
| Columnas | Inglés (Singular) | `user_id`, `module_title` |
| Estado | Inglés | `active`, `inactive`, `completed` |
| Migraciones | Inglés | `create_modules_table.php` |
| Componentes | Inglés (PascalCase) | `ModuleCard.vue` |
| Stores | Inglés (camelCase) | `moduleStore.js` |

---

**Este documento es la guía estándar para todos los desarrollos del proyecto.**

