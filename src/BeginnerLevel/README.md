# BeginnerLevel Module

## 📚 Overview

The **BeginnerLevel** module is the first learning level in the English Learning Platform. It implements Domain-Driven Design (DDD) architecture with complete separation of concerns.

Currently implements:
- 🎤 **Vowel Pronunciation Game** - Interactive game to practice English vowel pronunciation

## 🏗️ Architecture

This module follows a strict DDD (Domain-Driven Design) architecture with three main layers:

### 1. **Domain Layer** (`src/BeginnerLevel/Domain/`)

Represents the core business logic and entities, independent from any framework or database.

```
Domain/
├── Entities/
│   └── Vowel.php              # Core Vowel entity with business logic
├── Repositories/
│   └── VowelRepositoryInterface.php  # Contract for data persistence
└── Exceptions/
    └── VowelException.php      # Domain-specific exceptions
```

**Key Files:**
- **`Entities/Vowel.php`**: Encapsulates vowel data and business rules
  - Properties: id, spanishWord, englishWord, pronunciation, category, difficulty, etc.
  - Methods: `isValidForPractice()`, `getHint()`

- **`Repositories/VowelRepositoryInterface.php`**: Defines repository contract
  - Methods: `getAllActive()`, `getFeatured()`, `getById()`, `getRandomForPractice()`, etc.

- **`Exceptions/VowelException.php`**: Custom exceptions
  - `notFound()`, `invalidDifficulty()`, `noVowelsAvailable()`, `invalidPronunciation()`

### 2. **Application Layer** (`src/BeginnerLevel/Application/`)

Orchestrates use cases and coordinates between the domain and infrastructure layers.

```
Application/
├── DTOs/
│   └── VowelDTO.php           # Data Transfer Object
├── Services/
│   └── VowelService.php        # Application service (facade)
└── UseCases/
    ├── GetVowelsByDifficultyUseCase.php
    └── GetRandomVowelUseCase.php
```

**Key Files:**
- **`DTOs/VowelDTO.php`**: Transfers vowel data between layers
  - Methods: `fromArray()`, `toArray()`, `toFrontendArray()`

- **`Services/VowelService.php`**: Orchestrates use cases
  - Methods: `getVowelsByDifficulty()`, `getRandomVowel()`, `getBeginnerVowels()`

- **`UseCases/`**: Encapsulate specific business operations
  - `GetVowelsByDifficultyUseCase`: Fetch vowels by difficulty
  - `GetRandomVowelUseCase`: Get random vowel for practice

### 3. **Infrastructure Layer** (`src/BeginnerLevel/Infrastructure/`)

Handles external concerns like HTTP requests, database access, and dependency injection.

```
Infrastructure/
├── Http/
│   ├── Controllers/
│   │   └── VowelController.php  # HTTP endpoints
│   └── routes/
│       └── api.php              # API route definitions
├── Repositories/
│   └── EloquentVowelRepository.php  # Concrete repository implementation
└── Providers/
    └── BeginnerLevelServiceProvider.php  # Service registration
```

**Key Files:**
- **`Http/Controllers/VowelController.php`**: HTTP API endpoints
  - Endpoints: `GET /api/beginner/vowels`, `GET /api/beginner/vowels/random`

- **`Repositories/EloquentVowelRepository.php`**: Eloquent ORM implementation
  - Maps between Eloquent models and domain entities

- **`Providers/BeginnerLevelServiceProvider.php`**: Service container registration
  - Binds interfaces to implementations
  - Registers use cases and services

## 🔌 API Endpoints

### Vowel Endpoints

**Get all beginner vowels:**
```http
GET /api/beginner/vowels
```

Response:
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "englishWord": "A",
      "spanishWord": "A (vocal)",
      "pronunciation": "ay",
      "hint": "/eɪ/",
      "exampleSentence": "Apple starts with A.",
      "difficulty": "beginner"
    },
    ...
  ],
  "count": 5
}
```

**Get vowel by difficulty:**
```http
GET /api/beginner/vowels/difficulty/{difficulty}
```

Parameters:
- `difficulty` (string): `beginner`, `intermediate`, or `advanced`

**Get random vowel for practice:**
```http
GET /api/beginner/vowels/random
```

Response:
```json
{
  "success": true,
  "data": {
    "id": 2,
    "englishWord": "E",
    "spanishWord": "E (vocal)",
    "pronunciation": "ee",
    "hint": "/i:/",
    "exampleSentence": "Elephant starts with E.",
    "difficulty": "beginner"
  }
}
```

## 🔄 Data Flow

### Request Flow

```
HTTP Request
    ↓
VowelController (Infrastructure)
    ↓
VowelService (Application)
    ↓
UseCase (Application)
    ↓
VowelRepositoryInterface (Domain)
    ↓
EloquentVowelRepository (Infrastructure)
    ↓
Eloquent Model → Database
    ↓
Vowel Entity (Domain)
    ↓
VowelDTO (Application)
    ↓
JSON Response
```

## 📦 Dependency Injection

Dependencies are managed through the `BeginnerLevelServiceProvider`:

```php
// Service Provider registration
$this->app->singleton(VowelRepositoryInterface::class, EloquentVowelRepository::class);
$this->app->singleton(GetVowelsByDifficultyUseCase::class, ...);
$this->app->singleton(GetRandomVowelUseCase::class, ...);
$this->app->singleton(VowelService::class, ...);
```

This ensures:
- Loose coupling between layers
- Easy testing with mock implementations
- Clear dependency relationships

## 🧪 Testing

To test a specific use case:

```php
// Example test
$repository = $this->app->make(VowelRepositoryInterface::class);
$useCase = new GetRandomVowelUseCase($repository);
$dto = $useCase->execute();
```

## 📋 Database Schema

The vowels are stored in the `vocabulary` table with:

| Field | Type | Notes |
|-------|------|-------|
| `id` | INT | Primary key |
| `spanish_word` | VARCHAR | e.g., "A (vocal)" |
| `english_word` | VARCHAR | e.g., "A" |
| `pronunciation` | VARCHAR | e.g., "ay" |
| `category` | VARCHAR | Always "vowels" |
| `difficulty` | VARCHAR | "beginner", "intermediate", "advanced" |
| `notes` | TEXT | Phonetic pronunciation e.g., "/eɪ/" |
| `is_active` | BOOLEAN | true/false |
| `is_featured` | BOOLEAN | true/false |
| `created_at` | TIMESTAMP | Auto-set |
| `updated_at` | TIMESTAMP | Auto-set |

## 🚀 Usage Example

### From Frontend (Vue.js)

```javascript
// Fetch all beginner vowels
const response = await axios.get('/api/beginner/vowels');
const vowels = response.data.data;

// Get random vowel
const randomResponse = await axios.get('/api/beginner/vowels/random');
const randomVowel = randomResponse.data.data;
```

### From Controller/Service

```php
$vowelService = app(VowelService::class);

// Get vowels by difficulty
$beginnerVowels = $vowelService->getBeginnerVowels();

// Get random vowel
$randomVowel = $vowelService->getRandomVowel();
```

## 📈 Extending the Module

To add new functionality:

1. **Create a new Entity** in `Domain/Entities/`
2. **Define a Repository Interface** in `Domain/Repositories/`
3. **Create UseCases** in `Application/UseCases/`
4. **Implement the Repository** in `Infrastructure/Repositories/`
5. **Create a Service** in `Application/Services/`
6. **Add Controller Methods** in `Infrastructure/Http/Controllers/`
7. **Define Routes** in `Infrastructure/Http/routes/api.php`
8. **Register in ServiceProvider**

## 🎯 Best Practices

✅ **Always use the Repository interface**, never access Eloquent directly from the service layer
✅ **Map entities to DTOs** before sending to the frontend
✅ **Keep business logic in entities**, not in controllers
✅ **Use UseCases** for orchestrating complex operations
✅ **Handle exceptions at the controller level** and return appropriate HTTP responses
✅ **Follow the English naming convention** for all code

## 📝 Notes

- All code uses **English** naming conventions
- All responses follow **REST API standards**
- Error handling includes meaningful messages
- The module is designed to be **modular and reusable**

