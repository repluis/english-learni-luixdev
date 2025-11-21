# 📋 Template de Migraciones - English Learning LC

## Estructura Obligatoria

Todas las migraciones deben seguir este patrón:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    
    /**
     * Run the migrations.
     * Ejecutar las migraciones
     */
    public function up(): void
    {
        Schema::create('table_name', function (Blueprint $table) {
            
            // 1. ID Primario (OBLIGATORIO)
            $table->id();
            
            // 2. Campos específicos del negocio
            // Usar nombres en INGLÉS
            $table->string('name');
            $table->text('description');
            $table->integer('order')->default(0);
            
            // 3. Relaciones (Foreign Keys)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('module_id')->constrained('modules')->onDelete('cascade');
            
            // 4. Estado (OBLIGATORIO)
            $table->string('status')->default('active');
            // Valores posibles: 'active', 'inactive', 'archived', 'deleted', 'pending', 'completed'
            
            // 5. Auditoría (OBLIGATORIO)
            $table->timestamps();
            // Automáticamente crea: created_at, updated_at
            
            // 6. Índices (si es necesario)
            $table->index(['user_id', 'status']);
            $table->unique('email');
        });
    }

    /**
     * Reverse the migrations.
     * Revertir las migraciones
     */
    public function down(): void
    {
        Schema::dropIfExists('table_name');
    }
};
```

## 🔑 Campos Obligatorios en TODAS las Tablas

| Campo | Tipo | Descripción | Ejemplos |
|-------|------|-------------|----------|
| `id` | `id()` | Clave primaria | Automático |
| `is_active` | `boolean` | Si el registro está activo | `true`, `false` |
| `created_at` | `timestamps()` | Fecha de creación | 2025-11-21 12:00:00 |
| `updated_at` | `timestamps()` | Fecha de última actualización | 2025-11-21 13:30:00 |

**IMPORTANTE**: Los estados BINARIOS se manejan con booleanos, NO con strings.
- `is_active` (boolean) ← Usar ESTO
- `status` (string: 'active', 'inactive') ← NO usar esto

## 📝 Tipos de Datos Comunes

```php
// Texto
$table->string('title');                    // Hasta 255 caracteres
$table->text('description');                // Texto largo
$table->longText('content');                // Texto muy largo

// Números
$table->integer('order');                   // Números enteros
$table->decimal('price', 8, 2);             // Decimales
$table->float('rating');                    // Números flotantes

// Booleanos (✅ PREFERIDO PARA ESTADOS BINARIOS)
$table->boolean('is_active')->default(true);              // Activo/Inactivo
$table->boolean('has_verified_email')->default(false);    // Verificado
$table->boolean('is_completed')->default(false);          // Completado
$table->boolean('has_premium_access')->default(false);    // Acceso

// Fechas
$table->date('birth_date');                 // Solo fecha
$table->time('start_time');                 // Solo hora
$table->timestamp('published_at');          // Fecha y hora

// Relaciones
$table->foreignId('user_id');               // ID foráneo
$table->unsignedBigInteger('module_id');    // ID sin signo
```

## ✅ Checklist Antes de Ejecutar Migración

- [ ] ¿Todos los nombres están en inglés?
- [ ] ¿La tabla tiene `id()` como clave primaria?
- [ ] ¿La tabla tiene campo `status` con valor por defecto?
- [ ] ¿La tabla tiene `timestamps()` para auditoría?
- [ ] ¿Las claves foráneas tienen nombres correctos? (`{tabla}_id`)
- [ ] ¿Se definieron los `onDelete()` para integridad referencial?
- [ ] ¿Se han incluido índices donde sea apropiado?
- [ ] ¿No hay caracteres especiales o acentos en nombres?
- [ ] ¿Los tipos de datos son los apropiados?

## 📚 Ejemplos de Migraciones Completas

### Ejemplo 1: Tabla de Módulos
```php
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            
            // Contenido
            $table->string('title')->unique();
            $table->text('description');
            $table->integer('level'); // 1, 2, 3 = Beginner, Intermediate, Advanced
            $table->integer('order')->default(0);
            
            // Booleanos (✅ NO strings)
            $table->boolean('is_active')->default(true);
            $table->boolean('is_published')->default(false);
            $table->boolean('is_premium')->default(false);
            
            // Auditoría
            $table->timestamps();
            
            // Índices
            $table->index(['is_active', 'is_published']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};
```

### Ejemplo 2: Tabla de Lecciones
```php
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            
            // Relación
            $table->foreignId('module_id')
                  ->constrained('modules')
                  ->onDelete('cascade');
            
            // Contenido
            $table->string('title');
            $table->text('description');
            $table->longText('content');
            $table->integer('order')->default(0);
            $table->integer('duration_minutes')->nullable();
            
            // Booleanos (✅ NO strings)
            $table->boolean('is_active')->default(true);
            $table->boolean('is_published')->default(false);
            $table->boolean('requires_completion')->default(true);
            $table->boolean('has_video')->default(false);
            
            // Auditoría
            $table->timestamps();
            
            // Índices
            $table->index(['module_id', 'is_active', 'is_published']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};
```

### Ejemplo 3: Tabla de Progreso de Usuarios
```php
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('user_progress', function (Blueprint $table) {
            $table->id();
            
            // Relaciones
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');
            $table->foreignId('lesson_id')
                  ->constrained('lessons')
                  ->onDelete('cascade');
            
            // Datos de progreso
            $table->integer('attempts')->default(0);
            $table->integer('score')->nullable(); // 0-100
            $table->timestamp('completed_at')->nullable();
            
            // Booleanos (✅ NO strings)
            $table->boolean('is_completed')->default(false);
            $table->boolean('has_attempted')->default(false);
            $table->boolean('is_passed')->default(false);
            
            // Auditoría
            $table->timestamps();
            
            // Índices
            $table->unique(['user_id', 'lesson_id']);
            $table->index(['is_completed', 'is_passed']);
            $table->index('completed_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_progress');
    }
};
```

### Ejemplo 4: Tabla de Ejercicios
```php
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('exercises', function (Blueprint $table) {
            $table->id();
            
            // Relación
            $table->foreignId('lesson_id')
                  ->constrained('lessons')
                  ->onDelete('cascade');
            
            // Datos del ejercicio
            $table->string('title');
            $table->text('description');
            $table->text('instruction');
            $table->enum('type', ['multiple_choice', 'fill_blank', 'essay', 'listening']);
            $table->integer('order')->default(0);
            $table->integer('points')->default(10);
            
            // Dificultad
            $table->enum('difficulty', ['easy', 'medium', 'hard'])->default('medium');
            
            // Estado
            $table->string('status')->default('active');
            
            // Auditoría
            $table->timestamps();
            
            // Índices
            $table->index(['lesson_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exercises');
    }
};
```

### Ejemplo 5: Agregar Columna a Tabla Existente
```php
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('modules', function (Blueprint $table) {
            $table->string('category')->default('general')->after('title');
            $table->text('objectives')->nullable()->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('modules', function (Blueprint $table) {
            $table->dropColumn(['category', 'objectives']);
        });
    }
};
```

## 🚀 Comandos Útiles

```bash
# Crear nueva migración
php artisan make:migration create_table_name_table

# Crear modelo con migración
php artisan make:model ModelName -m

# Ejecutar todas las migraciones
php artisan migrate

# Revertir última migración
php artisan migrate:rollback

# Revertir todas las migraciones
php artisan migrate:reset

# Revertir y volver a ejecutar
php artisan migrate:refresh

# Ver estado de migraciones
php artisan migrate:status
```

## 📝 Valores Estándar para "Status"

Según el tipo de tabla:

**Para la mayoría de tablas:**
- `active` - Activo
- `inactive` - Inactivo
- `archived` - Archivado

**Para progreso de usuario:**
- `in_progress` - En progreso
- `completed` - Completado
- `abandoned` - Abandonado

**Para contenido:**
- `draft` - Borrador
- `published` - Publicado
- `archived` - Archivado

**Para usuarios:**
- `active` - Activo
- `suspended` - Suspendido
- `deleted` - Eliminado

## 🎯 Recuerda

✅ **SIEMPRE en inglés**
✅ **SIEMPRE incluir `status`**
✅ **SIEMPRE incluir `timestamps()`**
✅ **SIEMPRE usar snake_case para columnas**
✅ **SIEMPRE definir `onDelete()` en relaciones**
✅ **SIEMPRE revisar antes de ejecutar**

