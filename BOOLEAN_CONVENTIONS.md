# 🔵 Convenciones de Booleanos - English Learning LC

## 📌 Regla Principal: USAR BOOLEANOS, NO STRINGS

**Todas las variables de estado binario deben ser booleanas (true/false), no strings.**

PostgreSQL soporta natively el tipo `boolean`, así que debemos aprovecharlo.

---

## ✅ Tipos de Campos BOOLEANOS

### 1. Estados Activos/Inactivos

```php
// ✅ CORRECTO - Usar BOOLEAN
$table->boolean('is_active')->default(true);
$table->boolean('is_published')->default(false);
$table->boolean('is_visible')->default(true);

// ❌ INCORRECTO - NO usar strings
$table->string('status')->default('active');
$table->string('estado')->default('activo');
$table->enum('estado', ['activo', 'inactivo']);
```

### 2. Campos Completados/Pendientes

```php
// ✅ CORRECTO
$table->boolean('is_completed')->default(false);
$table->boolean('has_completed')->default(false);
$table->boolean('is_finished')->default(false);

// ❌ INCORRECTO
$table->string('status')->default('pending');
$table->enum('estado', ['pendiente', 'completado']);
```

### 3. Flags de Información

```php
// ✅ CORRECTO
$table->boolean('has_verified_email')->default(false);
$table->boolean('has_premium_access')->default(false);
$table->boolean('is_suspended')->default(false);
$table->boolean('has_notifications_enabled')->default(true);

// ❌ INCORRECTO
$table->string('email_verified')->default('no');
$table->string('premium_status')->default('inactive');
$table->string('access_level')->default('suspended');
```

---

## 🎯 Tabla Completa con Booleanos

```php
Schema::create('users', function (Blueprint $table) {
    $table->id();
    
    // Datos personales
    $table->string('name');
    $table->string('email')->unique();
    
    // Booleanos binarios
    $table->boolean('is_active')->default(true);
    $table->boolean('has_verified_email')->default(false);
    $table->boolean('is_suspended')->default(false);
    $table->boolean('has_two_factor_enabled')->default(false);
    $table->boolean('has_premium_access')->default(false);
    $table->boolean('has_notifications_enabled')->default(true);
    
    // Auditoría
    $table->timestamps();
    
    // Índices
    $table->index(['is_active', 'has_verified_email']);
});
```

---

## 🔄 Tabla de Progreso del Usuario

```php
Schema::create('user_progress', function (Blueprint $table) {
    $table->id();
    
    // Relaciones
    $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
    $table->foreignId('lesson_id')->constrained('lessons')->onDelete('cascade');
    
    // Datos de progreso
    $table->boolean('is_completed')->default(false);
    $table->integer('attempts')->default(0);
    $table->integer('score')->nullable(); // 0-100
    
    // Flags adicionales
    $table->boolean('has_attempted')->default(false);
    $table->boolean('is_passed')->default(false);
    
    // Auditoría
    $table->timestamps();
    
    // Índices
    $table->unique(['user_id', 'lesson_id']);
    $table->index(['is_completed', 'is_passed']);
});
```

---

## 💻 Uso en Código PHP

### Modelos

```php
// ✅ CORRECTO
class User extends Model {
    protected $casts = [
        'is_active' => 'boolean',
        'has_verified_email' => 'boolean',
        'has_premium_access' => 'boolean',
        'has_notifications_enabled' => 'boolean',
    ];
}

// Consultas
$activeUsers = User::where('is_active', true)->get();
$verifiedUsers = User::where('has_verified_email', true)->get();
$suspendedUsers = User::where('is_suspended', true)->get();
```

### Controladores

```php
// ✅ CORRECTO
public function activateUser($userId) {
    $user = User::find($userId);
    $user->update(['is_active' => true]);
    return response()->json(['message' => 'User activated']);
}

public function deactivateUser($userId) {
    $user = User::find($userId);
    $user->update(['is_active' => false]);
    return response()->json(['message' => 'User deactivated']);
}

public function toggleNotifications($userId) {
    $user = User::find($userId);
    $user->update(['has_notifications_enabled' => !$user->has_notifications_enabled]);
    return response()->json(['message' => 'Notifications toggled']);
}

// Validación booleana
public function verifyEmail($userId) {
    $user = User::find($userId);
    
    if ($user->has_verified_email) {
        return response()->json(['error' => 'Email already verified'], 400);
    }
    
    $user->update(['has_verified_email' => true]);
    return response()->json(['message' => 'Email verified']);
}
```

---

## 🎨 Uso en Vue.js

### Componentes

```vue
<template>
  <div class="user-card">
    <!-- Mostrar booleano -->
    <p v-if="user.isActive" class="text-green">Active</p>
    <p v-else class="text-red">Inactive</p>
    
    <!-- Toggle booleano -->
    <button @click="toggleActive">
      {{ user.isActive ? 'Deactivate' : 'Activate' }}
    </button>
    
    <!-- Checkbox vinculado a booleano -->
    <input 
      type="checkbox" 
      v-model="user.hasNotificationsEnabled"
      @change="saveNotificationPreference"
    >
    
    <!-- Mostrar icons basado en booleano -->
    <span v-if="user.hasVerifiedEmail" class="icon-verified">✓</span>
    <span v-else class="icon-unverified">✗</span>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useApi } from '@/composables/useApi';

const props = defineProps({
  userId: Number
});

const user = ref({
  id: 1,
  name: 'John Doe',
  isActive: true,
  hasVerifiedEmail: true,
  hasNotificationsEnabled: true,
  hasPremiumAccess: false
});

const { put } = useApi();

const toggleActive = async () => {
  const newStatus = !user.value.isActive;
  await put(`/api/users/${props.userId}`, {
    is_active: newStatus
  });
  user.value.isActive = newStatus;
};

const saveNotificationPreference = async () => {
  await put(`/api/users/${props.userId}/notifications`, {
    has_notifications_enabled: user.value.hasNotificationsEnabled
  });
};
</script>
```

### Store (Pinia)

```javascript
import { defineStore } from 'pinia';

export const useUserStore = defineStore('user', {
  state: () => ({
    users: [],
    filters: {
      showActiveOnly: true,
      showVerifiedOnly: false,
      showPremiumOnly: false
    }
  }),

  getters: {
    // Filtrar usuarios activos
    activeUsers: (state) => {
      return state.users.filter(user => user.isActive === true);
    },

    // Filtrar usuarios verificados
    verifiedUsers: (state) => {
      return state.users.filter(user => user.hasVerifiedEmail === true);
    },

    // Filtrar usuarios premium
    premiumUsers: (state) => {
      return state.users.filter(user => user.hasPremiumAccess === true);
    },

    // Filtrar según filtros
    filteredUsers: (state) => {
      return state.users.filter(user => {
        if (state.filters.showActiveOnly && !user.isActive) return false;
        if (state.filters.showVerifiedOnly && !user.hasVerifiedEmail) return false;
        if (state.filters.showPremiumOnly && !user.hasPremiumAccess) return false;
        return true;
      });
    }
  },

  actions: {
    // Toggle booleano
    toggleUserActive(userId) {
      const user = this.users.find(u => u.id === userId);
      if (user) {
        user.isActive = !user.isActive;
      }
    },

    // Set booleano específico
    setUserNotifications(userId, enabled) {
      const user = this.users.find(u => u.id === userId);
      if (user) {
        user.hasNotificationsEnabled = enabled;
      }
    },

    // Batch update de booleanos
    bulkToggleActive(userIds, status) {
      userIds.forEach(userId => {
        const user = this.users.find(u => u.id === userId);
        if (user) {
          user.isActive = status;
        }
      });
    }
  }
});
```

---

## 📊 Migraciones Ejemplo

### Tabla de Módulos

```php
Schema::create('modules', function (Blueprint $table) {
    $table->id();
    
    // Contenido
    $table->string('title')->unique();
    $table->text('description');
    $table->integer('level');
    
    // Booleanos
    $table->boolean('is_active')->default(true);
    $table->boolean('is_published')->default(false);
    $table->boolean('is_premium')->default(false);
    $table->boolean('has_exercises')->default(false);
    
    // Auditoría
    $table->timestamps();
    
    // Índices
    $table->index(['is_active', 'is_published']);
});
```

### Tabla de Lecciones

```php
Schema::create('lessons', function (Blueprint $table) {
    $table->id();
    
    // Relación
    $table->foreignId('module_id')->constrained('modules')->onDelete('cascade');
    
    // Contenido
    $table->string('title');
    $table->text('content');
    
    // Booleanos
    $table->boolean('is_active')->default(true);
    $table->boolean('is_published')->default(false);
    $table->boolean('requires_completion')->default(true);
    $table->boolean('has_video')->default(false);
    
    // Auditoría
    $table->timestamps();
});
```

### Tabla de Ejercicios

```php
Schema::create('exercises', function (Blueprint $table) {
    $table->id();
    
    // Relación
    $table->foreignId('lesson_id')->constrained('lessons')->onDelete('cascade');
    
    // Contenido
    $table->string('title');
    $table->text('description');
    
    // Booleanos
    $table->boolean('is_active')->default(true);
    $table->boolean('is_required')->default(true);
    $table->boolean('show_answer')->default(true);
    $table->boolean('is_graded')->default(true);
    
    // Auditoría
    $table->timestamps();
});
```

---

## 🗂️ Mapeo de Tipos

| Concepto | String (❌ VIEJO) | Boolean (✅ NUEVO) |
|----------|------------------|-------------------|
| Activo/Inactivo | `'active'`, `'inactive'` | `true`, `false` |
| Completado | `'completed'`, `'pending'` | `true`, `false` |
| Verificado | `'verified'`, `'unverified'` | `true`, `false` |
| Visible | `'visible'`, `'hidden'` | `true`, `false` |
| Premium | `'premium'`, `'free'` | `true`, `false` |
| Publicado | `'published'`, `'draft'` | `true`, `false` |

---

## 🔍 Consultas SQL

```sql
-- ✅ CORRECTO - Booleanos
SELECT * FROM users WHERE is_active = true;
SELECT * FROM users WHERE has_verified_email = false;
SELECT * FROM lessons WHERE is_published = true AND is_active = true;
SELECT * FROM user_progress WHERE is_completed = true;

-- ❌ INCORRECTO - Strings
SELECT * FROM users WHERE status = 'active';
SELECT * FROM users WHERE verification = 'verified';
SELECT * FROM lessons WHERE estado = 'publicado' AND estado = 'activo';
```

---

## 📋 Checklist para Migraciones

Al crear una nueva migración con booleanos:

- [ ] ¿Usé `boolean` en lugar de `string` o `enum`?
- [ ] ¿Asigné un `default()` apropiado? (`true` o `false`)
- [ ] ¿El nombre describe qué es `true`? (ej: `is_active`, `has_verified_email`)
- [ ] ¿No uso negaciones en nombres? (evitar `is_not_active`)
- [ ] ¿Agregué índices si los necesito?
- [ ] ¿Los nombres están en inglés?

---

## 🎯 Ventajas de Booleanos

✅ **Mejor rendimiento**: Menos datos en la BD
✅ **Más seguro**: Solo dos valores posibles
✅ **Más rápido**: Índices más pequeños
✅ **Más limpio**: Código más legible
✅ **Menos errores**: No hay strings inválidos
✅ **Mejor soporte**: PostgreSQL lo optimiza

---

## ⚠️ NO Mezclar Enfoques

```php
// ❌ MALO - Mezclar booleanos y strings
$table->boolean('is_active');        // ← Booleano
$table->string('status');            // ← String
$table->enum('verification_status'); // ← Enum

// ✅ BUENO - Consistente con booleanos
$table->boolean('is_active');
$table->boolean('has_verified_email');
$table->boolean('has_accepted_terms');
```

---

## 🚀 Ejemplo Completo: Tabla de Usuarios

```php
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('users', function (Blueprint $table) {
            // Identificación
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            
            // Booleanos - Estado del Usuario
            $table->boolean('is_active')->default(true);
            $table->boolean('is_suspended')->default(false);
            
            // Booleanos - Verificación
            $table->boolean('has_verified_email')->default(false);
            $table->timestamp('email_verified_at')->nullable();
            
            // Booleanos - Seguridad
            $table->boolean('has_two_factor_enabled')->default(false);
            
            // Booleanos - Preferencias
            $table->boolean('has_notifications_enabled')->default(true);
            $table->boolean('has_newsletter_enabled')->default(false);
            
            // Booleanos - Acceso
            $table->boolean('has_premium_access')->default(false);
            $table->boolean('has_admin_access')->default(false);
            
            // Auditoría
            $table->timestamps();
            $table->softDeletes();
            
            // Índices
            $table->index(['is_active', 'has_verified_email']);
            $table->index('has_premium_access');
        });
    }

    public function down(): void {
        Schema::dropIfExists('users');
    }
};
```

---

## 📝 Resumen Rápido

| Elemento | Tipo | Ejemplo |
|----------|------|---------|
| Estado Activo | boolean | `is_active` |
| Algo Completado | boolean | `is_completed` |
| Algo Verificado | boolean | `has_verified_email` |
| Flag Booleano | boolean | `has_notifications_enabled` |
| Consulta | SQL | `WHERE is_active = true` |
| Código PHP | Booleano | `$user->is_active === true` |
| Vue.js | Boolean | `v-if="user.isActive"` |

**¡TODO EN BOOLEANOS! 🔵**

