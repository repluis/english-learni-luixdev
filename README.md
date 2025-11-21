# English Learning LC 🎓

Una plataforma moderna para aprender inglés con arquitectura **Domain-Driven Design (DDD)** y **Vue.js 3**.

## 📋 Descripción del Proyecto

Este proyecto implementa un sistema de aprendizaje de inglés modular y progresivo, usando:
- **Backend**: Laravel + DDD
- **Frontend**: Vue.js 3 + Vite + Tailwind CSS
- **Base de Datos**: MySQL/PostgreSQL (configurable)

## 🏗️ Estructura del Proyecto

### Backend (src/)

```
src/
├── Application/              # Capa de Aplicación
│   ├── DTOs/                # Data Transfer Objects
│   │   └── (DTOs para transferir datos entre capas)
│   ├── Services/            # Servicios de aplicación
│   │   └── (Orquestar lógica de aplicación)
│   └── UseCases/            # Casos de uso
│       └── (Implementar funcionalidades específicas)
│
├── Domain/                   # Capa de Dominio (Lógica Pura del Negocio)
│   ├── Entities/            # Entidades del dominio
│   │   └── (Module, Lesson, User, etc.)
│   ├── Exceptions/          # Excepciones del dominio
│   │   └── (DomainException, InvalidModule, etc.)
│   └── Repositories/        # Interfaces de repositorios
│       └── (ModuleRepository, LessonRepository, etc.)
│
└── Infrastructure/           # Capa de Infraestructura (Detalles Técnicos)
    ├── Http/                # HTTP & Rutas
    │   └── Controllers/     # Controladores Laravel
    ├── Providers/           # Service Providers
    │   └── (Inyección de dependencias)
    └── Repositories/        # Implementación de Repositorios
        └── (Acceso a base de datos)
```

### Frontend (resources/js/)

```
resources/js/
├── components/              # Componentes Vue.js Reutilizables
│   └── (Botones, Formularios, Cards, etc.)
│
├── pages/                   # Páginas/Vistas Principales
│   ├── Home.vue            # Página de inicio
│   └── Modules.vue         # Página de módulos
│
├── layouts/                # Layouts de la Aplicación
│   └── (Estructura común)
│
├── stores/                 # Pinia Stores (State Management)
│   └── moduleStore.js      # Store de módulos
│
├── composables/            # Composables (Lógica Reutilizable)
│   └── useApi.js           # Hook para peticiones HTTP
│
├── router/                 # Vue Router
│   └── index.js            # Configuración de rutas
│
├── services/               # Servicios (Opcional)
│   └── (Servicios específicos)
│
├── utils/                  # Utilidades
│   └── (Funciones auxiliares)
│
├── App.vue                 # Componente Raíz
├── app.js                  # Entry Point
└── bootstrap.js            # Configuración Inicial (Axios, etc.)
```

## 🚀 Inicio Rápido

### Requisitos Previos

- PHP >= 8.1
- Node.js >= 18
- Composer
- npm o yarn

### Instalación Backend

```bash
# Instalar dependencias PHP
composer install

# Configurar ambiente
cp .env.example .env
php artisan key:generate

# Ejecutar migraciones (cuando las tengas)
php artisan migrate

# Iniciar servidor
php artisan serve
```

### Instalación Frontend

```bash
# Instalar dependencias Node
npm install

# Ejecutar servidor de desarrollo (Vite)
npm run dev

# Para producción
npm run build
```

## 📚 Módulos de Aprendizaje

El proyecto ofrece los siguientes módulos de aprendizaje:

1. **🌱 Nivel Principiante** - Bases fundamentales del inglés
2. **📖 Nivel Intermedio** - Comunicación en contextos cotidianos
3. **🚀 Nivel Avanzado** - Dominio completo del idioma
4. **💼 Vocabulario Profesional** - Contexto laboral y negocios
5. **🎙️ Pronunciación** - Fluidez y correcta pronunciación
6. **✍️ Escritura** - Gramática y estilo de escritura

## 🏛️ Principios de Arquitectura DDD

### Capas

1. **Domain (Dominio)**
   - Lógica pura del negocio
   - Independiente de frameworks
   - Contiene reglas de negocio críticas

2. **Application (Aplicación)**
   - Orquesta el dominio
   - Gestiona transacciones
   - Coordina servicios

3. **Infrastructure (Infraestructura)**
   - Detalles técnicos
   - Framework específico (Laravel)
   - Acceso a datos

### Beneficios

✅ Código mantenible y escalable
✅ Fácil de testear
✅ Separación de responsabilidades
✅ Independencia tecnológica del dominio
✅ Fácil colaboración en equipo

## 🔧 Stack Tecnológico

### Backend
- **Laravel** - Framework web PHP
- **PHP 8.1+** - Lenguaje
- **Composer** - Gestor de dependencias

### Frontend
- **Vue.js 3** - Framework JavaScript reactivo
- **Vite** - Bundler moderno
- **Tailwind CSS** - Framework CSS utility-first
- **Pinia** - State management
- **Vue Router** - Enrutamiento SPA
- **Axios** - Cliente HTTP

### Desarrollo
- **Node.js** - Runtime JavaScript
- **npm** - Gestor de paquetes

## 📦 Dependencias NPM

```json
{
  "devDependencies": {
    "@tailwindcss/vite": "^4.0.0",
    "@vitejs/plugin-vue": "^6.0.2",
    "axios": "^1.11.0",
    "laravel-vite-plugin": "^2.0.0",
    "pinia": "^2.x.x",
    "tailwindcss": "^4.0.0",
    "vite": "^7.0.7",
    "vue": "^3.x.x",
    "vue-router": "^4.x.x"
  }
}
```

## 🔄 Flujo de Datos

```
Frontend (Vue.js UI)
        ↓
    HTTP Request
        ↓
Infrastructure/Http (Laravel Controller)
        ↓
Application Layer (UseCase/Service)
        ↓
Domain Layer (Business Logic/Entities)
        ↓
Infrastructure/Repository (Database)
        ↓
    HTTP Response
        ↓
Frontend (Update UI/State)
```

## 📝 Convenciones de Código

### Nombres de Carpetas
- Snake case para carpetas: `src/`, `resources/`
- PascalCase para componentes: `Home.vue`, `modules/`

### Nombres de Archivos
- Componentes Vue: `PascalCase.vue` (ej: `Home.vue`)
- Services/Stores: `camelCase.js` (ej: `moduleStore.js`)
- Controladores: `PascalCase` (ej: `ModuleController.php`)

## 🧪 Testing

```bash
# Ejecutar tests PHP
php artisan test

# Ejecutar tests Vue
npm run test
```

## 📚 Recursos Útiles

- [DDD - Eric Evans](https://www.domainlanguage.com/)
- [Vue 3 Docs](https://vuejs.org/)
- [Laravel Docs](https://laravel.com/docs)
- [Tailwind CSS](https://tailwindcss.com/)
- [Pinia](https://pinia.vuejs.org/)

## 🤝 Contribución

Las contribuciones son bienvenidas. Por favor:

1. Fork el proyecto
2. Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

## 📄 Licencia

Este proyecto está bajo la licencia MIT.

## 👨‍💻 Autor

**Antonio Contreras**
- GitHub: [@antoc]
- Email: tu-email@example.com

---

**Última actualización**: Noviembre 2025
**Versión**: 1.0.0 - Arquitectura DDD + Vue.js Inicial
