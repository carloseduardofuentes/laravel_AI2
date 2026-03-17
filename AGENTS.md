# AGENTS.md - Developer Guidelines for This Laravel Project

## Overview

This is a Laravel 10.x application with PHP 8.1+, using Vite/Tailwind for frontend, Breeze for authentication, and PHPUnit for testing.

---

## 1. Build, Lint, and Test Commands

### Running Tests

```bash
# Run all tests
php artisan test

# Run PHPUnit directly (all tests)
./vendor/bin/phpunit

# Run all tests with coverage
./vendor/bin/phpunit --coverage

# Run a specific test file
./vendor/bin/phpunit tests/Feature/ProfileTest.php

# Run a specific test method
./vendor/bin/phpunit --filter=testMethodName

# Run specific test suite
./vendor/bin/phpunit --testsuite=Feature
./vendor/bin/phpunit --testsuite=Unit

# Run tests matching a pattern
./vendor/bin/phpunit --filter=Authentication
```

### Code Style (Laravel Pint)

```bash
# Fix code style issues
./vendor/bin/pint

# Run in verbose mode
./vendor/bin/pint -v

# Test without fixing (check only)
./vendor/bin/pint --test
```

### Frontend Build

```bash
# Install npm dependencies
npm install

# Development server with hot reload
npm run dev

# Production build
npm run build
```

### Laravel Commands

```bash
# Clear caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Run migrations
php artisan migrate

# Create migrations
php artisan make:migration create_table_name

# Create controllers
php artisan make:controller ControllerName

# Create models
php artisan make:model ModelName

# Create requests (form validation)
php artisan make:request RequestName

# Create test
php artisan make:test FeatureTestName
```

---

## 2. Code Style Guidelines

### General Principles

- Follow PSR-12 (PHP Standard Recommendation)
- Use Laravel Pint to automatically fix style issues before committing
- Keep methods short and focused (single responsibility)
- Use meaningful names for variables, methods, and classes

### Naming Conventions

| Element | Convention | Example |
|---------|------------|---------|
| Controllers | PascalCase, singular | `UserController`, `ProfileController` |
| Models | PascalCase, singular | `User`, `Post` |
| Migrations | Snake_case, descriptive | `create_users_table`, `add_email_to_users` |
| Methods | camelCase | `getUser()`, `updateProfile()` |
| Variables | camelCase | `$userName`, `$isActive` |
| Constants | UPPER_SNAKE_CASE | `MAX_RETRY_COUNT` |
| Traits | PascalCase, suffix `able/able` | `Authenticatable` |
| Interfaces | PascalCase, suffix `able/Interface` | `RepositoryInterface` |
| Test Classes | PascalCase, suffix `Test` | `UserAuthenticationTest` |

### PHP Formatting

```php
// Use strict types
<?php

declare(strict_types=1);

namespace App\Http\Controllers;

// Import ordering: PHP internal > Composer packages > Laravel packages > App classes
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Http\Requests\UpdateProfileRequest;

// Opening brace on new line for classes/functions
class ProfileController extends Controller
{
    // Use typed properties
    private User $user;

    // Constructor property promotion (PHP 8+)
    public function __construct(
        private readonly UserService $userService
    ) {}

    // Return types are required
    public function show(int $id): Response
    {
        // ...
    }

    // Use nullsafe operator (?->) when appropriate
    // Use early returns to reduce nesting
    public function update(UpdateProfileRequest $request, int $id): RedirectResponse
    {
        if (!$this->userService->exists($id)) {
            return redirect('/users')->with('error', 'User not found');
        }

        $this->userService->update($id, $request->validated());

        return redirect('/users')->with('success', 'Profile updated');
    }
}
```

### Imports and Namespaces

- Use explicit class imports (no `use` statements at file level when possible)
- Group imports by type (PHP, Laravel, App)
- Use FQCN (Fully Qualified Class Names) for static calls: `::class`
- Use `app()` helper or dependency injection over facades when possible

```php
// Good
use App\Models\User;
use Illuminate\Http\Request;

public function store(Request $request): Model
{
    return User::create($request->validated());
}

// Facade usage (acceptable for simple cases)
use Illuminate\Support\Facades\Cache;

$data = Cache::remember('key', 3600, function () {
    return $this->repository->get();
});
```

### Types and Type Hints

- Use strict types: `declare(strict_types=1);`
- Add return types to all methods
- Use union types (PHP 8+): `int|string|null`
- Use typed properties
- Use `never` return type for methods that throw or exit

```php
// Property types
private array $items = [];
private ?User $user = null;

// Return types
public function getId(): int
public function getName(): ?string
public function process(): never

// Union types (PHP 8+)
public function getStatus(): int|string
```

### Error Handling

- Use Laravel's built-in exception handling
- Use `try/catch` sparingly, let exceptions propagate
- Use `report()` helper for logging exceptions
- Return appropriate HTTP response codes
- Use form requests for validation

```php
// In controllers - use Form Requests for validation
public function store(CreateUserRequest $request): RedirectResponse
{
    User::create($request->validated());

    return redirect('/users')->with('success', 'User created');
}

// Custom exception handling
try {
    $this->service->process($data);
} catch (ProcessException $e) {
    report($e);
    return response()->json(['error' => $e->getMessage()], 422);
}
```

### Database and Eloquent

- Use Eloquent relationships over raw queries when possible
- Define relationships with explicit return types
- Use scopes for reusable query logic
- Use migrations for schema changes
- Never hardcode connection names

```php
// Model with relationships
class User extends Authenticatable
{
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function activePosts(): HasMany
    {
        return $this->posts()->where('status', 'active');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }
}
```

### Controllers

- Use dependency injection in constructors
- Use Form Request classes for validation
- Keep controllers thin - delegate logic to services
- Use resource classes for API responses

```php
class PostController extends Controller
{
    public function __construct(
        private PostService $postService
    ) {}

    public function index(): JsonResponse
    {
        return response()->json(
            PostResource::collection($this->postService->getAll())
        );
    }
}
```

### Testing Guidelines

- Follow AAA pattern: Arrange, Act, Assert
- Use descriptive test names: `test_user_can_create_post`
- Test one thing per test method
- Use factories for test data
- Use `assertDatabaseHas` for database assertions

```php
public function test_user_can_create_post(): void
{
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->post('/posts', ['title' => 'Test Post', 'content' => 'Content']);

    $response->assertRedirect('/posts');
    $this->assertDatabaseHas('posts', ['title' => 'Test Post']);
}
```

---

## 3. Project Structure

```
app/
├── Http/
│   ├── Controllers/    # API/Web controllers
│   ├── Middleware/     # HTTP middleware
│   └── Requests/       # Form request validation
├── Models/             # Eloquent models
├── Providers/          # Service providers
├── Services/           # Business logic
└── Exceptions/         # Custom exceptions

tests/
├── Feature/            # Integration tests
└── Unit/              # Unit tests
```

---

## 4. Environment

- Copy `.env.example` to `.env` for local development
- Never commit `.env` files with secrets
- Use `config()` helper for configuration values
- Use `.env` for environment-specific settings

---

## 5. Git Conventions

- Use meaningful commit messages
- Run Pint before committing: `./vendor/bin/pint`
- Run tests before pushing: `./vendor/bin/phpunit`
- Create feature branches for new features
- Use present tense for commit messages: "Add user authentication"
