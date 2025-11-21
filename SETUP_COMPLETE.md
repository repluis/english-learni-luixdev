# ✅ Configuración Completa del Proyecto - English Learning LC

## 🎉 Estado: 100% LISTO PARA DESARROLLO

Tu proyecto **English Learning LC** está completamente configurado con todas las convenciones y estándares necesarios.

---

## 📚 Documentación Disponible

Lee estos archivos en orden para entender el proyecto:

### 1. **README.md**
- Descripción general del proyecto
- Stack tecnológico
- Instrucciones de inicio rápido
- Estructura de carpetas

### 2. **ARCHITECTURE.md**
- Explicación detallada de la arquitectura DDD
- Descripción de las 3 capas (Application, Domain, Infrastructure)
- Estructura completa del proyecto
- Principios de DDD

### 3. **PROJECT_CONFIG.md** ⭐ LEER PRIMERO
- **Idioma: TODO EN INGLÉS**
- Convenciones de nombrado para tablas, columnas, clases
- Estructura obligatoria de tablas (id, is_active, timestamps)
- Ejemplos correctos e incorrectos

### 4. **BOOLEAN_CONVENTIONS.md** ⭐ IMPORTANTE
- **Estados binarios SIEMPRE con true/false**
- Prefijos: `is_*` para predicados, `has_*` para posesión
- Ejemplos en PHP, Vue.js, Pinia
- Migraciones completas con booleanos

### 5. **CODE_CONVENTIONS.md**
- Convenciones de código por sección
- camelCase para variables, PascalCase para clases
- snake_case para BD
- Ejemplos reales

### 6. **database/migrations/MIGRATION_TEMPLATE.md**
- Template estándar para todas las migraciones
- Checklist antes de ejecutar
- 5 ejemplos completos
- Campos obligatorios

---

## 🔑 Configuración Clave

### ✅ Idioma
- **TODO en inglés**: variables, métodos, funciones, propiedades, comentarios
- Ejemplo: `getUserById()`, `is_active`, `user_email`

### ✅ Estados Binarios
- **Usar BOOLEAN, no strings**
- `is_active` (true/false), NO `status` ('active', 'inactive')
- `has_verified_email`, `is_completed`, `is_published`

### ✅ Estructura de Tablas
Toda tabla DEBE tener:
```php
$table->id();                              // Clave primaria
$table->boolean('is_active')->default(true); // Estado
$table->timestamps();                      // created_at, updated_at
```

### ✅ Convenciones de Nombres

| Elemento | Convención | Ejemplo |
|----------|-----------|---------|
| Variables | camelCase | `userName`, `isActive` |
| Métodos | camelCase | `getUserById()` |
| Clases | PascalCase | `UserController` |
| Tablas | Plural, lowercase | `modules`, `lessons` |
| Columnas | snake_case | `user_id`, `created_at` |
| Booleanos | is_/has_ + true/false | `is_active`, `has_email` |

---

## 🚀 Próximos Pasos

### 1. Configurar Base de Datos
```bash
# Copiar .env.example a .env
cp .env.example .env

# Configurar DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD
# Luego correr las migraciones cuando las tengas
php artisan migrate
```

### 2. Crear Primera Migración
```bash
php artisan make:migration create_modules_table
```

**Usar template** de `database/migrations/MIGRATION_TEMPLATE.md`:
```php
Schema::create('modules', function (Blueprint $table) {
    $table->id();
    $table->string('title')->unique();
    $table->text('description');
    $table->integer('level');
    $table->boolean('is_active')->default(true);      // ✅ Boolean
    $table->boolean('is_published')->default(false);  // ✅ Boolean
    $table->timestamps();
});
```

### 3. Crear Modelos Siguiendo DDD
```php
// En src/Domain/Entities/Module.php
class Module extends Model
{
    protected $casts = [
        'is_active' => 'boolean',
        'is_published' => 'boolean',
    ];
}
```

### 4. Crear Repositorios
```php
// En src/Domain/Repositories/ModuleRepository.php
interface ModuleRepository
{
    public function getAll(): Collection;
    public function getById(int $id): Module;
    public function store(ModuleDTO $dto): Module;
}
```

### 5. Iniciar Desarrollo
```bash
# Terminal 1 - Frontend
npm run dev

# Terminal 2 - Backend
php artisan serve
```

---

## 📝 Ejemplo: Crear Tabla de Usuarios

### 1. Migración
```php
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            
            // Datos personales
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            
            // Booleanos (✅ NUEVO ESTÁNDAR)
            $table->boolean('is_active')->default(true);
            $table->boolean('has_verified_email')->default(false);
            $table->boolean('is_suspended')->default(false);
            $table->boolean('has_premium_access')->default(false);
            
            // Auditoría
            $table->timestamps();
            
            // Índices
            $table->index(['is_active', 'has_verified_email']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
```

### 2. Modelo
```php
<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'has_verified_email' => 'boolean',
        'is_suspended' => 'boolean',
        'has_premium_access' => 'boolean',
    ];
}
```

### 3. Controlador
```php
<?php
namespace App\Http\Controllers;

use App\Models\User;

class UserController extends Controller
{
    public function getActiveUsers()
    {
        return User::where('is_active', true)->get();
    }

    public function activateUser($userId)
    {
        $user = User::find($userId);
        $user->update(['is_active' => true]);
        return response()->json($user);
    }
}
```

### 4. Componente Vue.js
```vue
<template>
  <div>
    <button v-if="!user.isActive" @click="activate">
      Activate User
    </button>
    <button v-else @click="deactivate">
      Deactivate User
    </button>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useApi } from '@/composables/useApi';

const props = defineProps({ userId: Number });
const user = ref({ isActive: false });
const { put } = useApi();

const activate = async () => {
  await put(`/api/users/${props.userId}`, { is_active: true });
  user.value.isActive = true;
};

const deactivate = async () => {
  await put(`/api/users/${props.userId}`, { is_active: false });
  user.value.isActive = false;
};
</script>
```

---

## 🎯 Checklist Antes de Cada Desarrollo

- [ ] ¿Todo está en inglés? (variables, métodos, nombres de tablas)
- [ ] ¿Los estados binarios usan booleanos? (true/false, no strings)
- [ ] ¿Toda tabla tiene `id`, `is_active`, `timestamps()`?
- [ ] ¿Siguen los nombres el patrón correcto? (`is_*`, `has_*`, `camelCase`, `PascalCase`)
- [ ] ¿No hay caracteres especiales o acentos?
- [ ] ¿Las relaciones tienen `onDelete()`?
- [ ] ¿Incluir índices donde sea necesario?

---

## 📊 Git Commits Realizados

```
165e850 🔵 Convenciones Booleanas - Usar boolean para Estados
7103760 🎓 Commit Inicial: Arquitectura DDD + Vue.js 3
```

---

## 💡 Ventajas de Esta Configuración

✅ **Código consistente** - Todos siguen las mismas reglas
✅ **Fácil de mantener** - Nombres claros y convenciones
✅ **Mejor rendimiento** - Booleanos optimizados en PostgreSQL
✅ **Seguridad** - Menos errores de typo y validación
✅ **Escalabilidad** - DDD permite crecer sin confusiones
✅ **Colaboración** - Otros devs entienden el código fácilmente

---

## 🔗 Documentación Rápida

### Crear Migración
```bash
php artisan make:migration create_MODULE_table
```

### Ejecutar Migraciones
```bash
php artisan migrate
```

### Crear Modelo
```bash
php artisan make:model ModelName -m
```

### Crear Controlador
```bash
php artisan make:controller ControllerName
```

### Iniciar Desarrollo
```bash
npm run dev          # Terminal 1 - Frontend
php artisan serve    # Terminal 2 - Backend
```

---

## 📞 Resumen

**Tu proyecto está 100% listo. Puedes empezar a desarrollar siguiendo estas reglas:**

1. ✅ **TODO EN INGLÉS**
2. ✅ **BOOLEANOS PARA ESTADOS** (true/false, no strings)
3. ✅ **CONVENCIONES CONSISTENTES** (camelCase, PascalCase, snake_case)
4. ✅ **ESTRUCTURA DDD** (Application, Domain, Infrastructure)
5. ✅ **TABLAS CON id, is_active, timestamps**

---

**¡Feliz desarrollo! 🚀**

Proyecto: **English Learning LC**
Versión: **1.0.0**
Fecha: **Noviembre 2025**

