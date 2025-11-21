# English Learning LC - Arquitectura DDD

## Estructura del Proyecto

Este proyecto implementa una arquitectura **Domain-Driven Design (DDD)** con **Vue.js** en el frontend y **Laravel** en el backend.

### 📁 Estructura de Carpetas

```
src/
├── Application/           # Capa de Aplicación
│   ├── DTOs/             # Data Transfer Objects
│   ├── Services/         # Lógica de aplicación
│   └── UseCases/         # Casos de uso
├── Domain/               # Capa de Dominio (Lógica de Negocio)
│   ├── Entities/         # Entidades del dominio
│   ├── Exceptions/       # Excepciones del dominio
│   └── Repositories/     # Interfaces de repositorios
└── Infrastructure/       # Capa de Infraestructura
    ├── Http/             # Controladores, rutas, middleware
    ├── Providers/        # Service providers de Laravel
    └── Repositories/     # Implementación de repositorios

resources/js/
├── components/           # Componentes Vue.js reutilizables
├── pages/               # Páginas/Vistas principales
├── layouts/             # Layouts de Vue
├── stores/              # Stores de Pinia (state management)
├── services/            # Servicios HTTP
├── composables/         # Composables (lógica reutilizable)
├── utils/               # Utilidades
├── router/              # Configuración de rutas (Vue Router)
├── App.vue              # Componente raíz
├── app.js               # Entry point
└── bootstrap.js         # Configuración inicial (axios, etc.)
```

## 🏗️ Capas DDD

### 1. **Domain (Dominio)**
Contiene la lógica de negocio pura e independiente de tecnologías externas.

- **Entities**: Representan los objetos de negocio (ej: Módulo, Usuario, Lección)
- **Exceptions**: Excepciones específicas del negocio
- **Repositories**: Interfaces que definen cómo se persisten las entidades

### 2. **Application (Aplicación)**
Coordina la lógica de negocio y comunica con infraestructura.

- **DTOs**: Objetos para transferencia de datos entre capas
- **Services**: Orquestan casos de uso complejos
- **UseCases**: Implementan la lógica específica de cada funcionalidad

### 3. **Infrastructure (Infraestructura)**
Detalles técnicos y frameworks específicos.

- **Http**: Controladores, rutas y middleware de Laravel
- **Repositories**: Implementación concreta de persistencia
- **Providers**: Inyección de dependencias de Laravel

## 🎨 Frontend - Vue.js

### Componentes
Componentes reutilizables como botones, formularios, etc.

### Pages (Páginas)
Componentes principales que representan rutas:
- `Home.vue` - Página de inicio
- `Modules.vue` - Página de módulos

### Stores (Pinia)
Gestión centralizada de estado:
- `moduleStore.js` - Estado de módulos

### Composables
Lógica compartida reutilizable:
- `useApi.js` - Funciones para peticiones HTTP

### Router
- Configuración de rutas de la aplicación

## 🚀 Stack Tecnológico

### Backend
- **Laravel** - Framework PHP
- **PHP** - Lenguaje
- **Composer** - Gestor de dependencias

### Frontend
- **Vue 3** - Framework JavaScript
- **Vite** - Bundler
- **Tailwind CSS** - Utilidades CSS
- **Pinia** - State Management
- **Vue Router** - Enrutamiento
- **Axios** - Cliente HTTP

## 📝 Principios DDD

1. **Separation of Concerns**: Cada capa tiene responsabilidades claras
2. **Dependency Inversion**: Las capas superiores no dependen de inferiores
3. **Aggregates**: Entidades agrupadas en agregados coherentes
4. **Domain Events**: Eventos que ocurren en el negocio
5. **Value Objects**: Objetos sin identidad, solo con valor

## 🔄 Flujo de Datos

```
Frontend (Vue.js)
       ↓
HTTP Request → Infrastructure/Http (Controller)
       ↓
Application Layer (UseCase/Service)
       ↓
Domain Layer (Entities/Business Logic)
       ↓
Infrastructure Layer (Repository)
       ↓
Database
       ↓
HTTP Response ← Infrastructure/Http (JsonResponse)
       ↓
Frontend (Update State/UI)
```

## 📦 Instalación y Setup

### Backend
```bash
composer install
php artisan serve
```

### Frontend
```bash
npm install
npm run dev
```

## 🎓 Módulos de Aprendizaje

El proyecto está diseñado para aprender inglés a través de módulos progresivos:

1. **Nivel Principiante** - Bases fundamentales
2. **Nivel Intermedio** - Comunicación
3. **Nivel Avanzado** - Dominio completo
4. **Vocabulario Profesional** - Contexto laboral
5. **Pronunciación** - Fluidez
6. **Escritura** - Corrección y estilo

## 🔗 Enlaces Útiles

- [DDD Official - Eric Evans](https://www.domainlanguage.com/)
- [Vue 3 Documentation](https://vuejs.org/)
- [Laravel Documentation](https://laravel.com/docs)
- [Tailwind CSS](https://tailwindcss.com/)

