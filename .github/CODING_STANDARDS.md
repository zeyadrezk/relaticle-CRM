# Relaticle CRM - Coding Standards

## Table of Contents

1. [PHP Standards](#php-standards)
2. [Laravel Best Practices](#laravel-best-practices)
3. [Filament Conventions](#filament-conventions)
4. [JavaScript/TypeScript](#javascripttypescript)
5. [Database](#database)
6. [Testing](#testing)
7. [Security](#security)

## PHP Standards

### General Rules

- **PHP Version**: 8.4+
- **Strict Types**: Always declare at the top of every PHP file
- **PSR-12**: Follow PSR-12 coding standard
- **Type Hints**: Use strict type hints for all parameters and return types
- **Final Classes**: Prefer `final` classes unless inheritance is needed

### File Structure

```php
<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class Company extends Model
{
    // Constants
    public const STATUS_ACTIVE = 'active';

    // Properties
    protected $fillable = ['name'];

    // Methods
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
```

### Naming Conventions

```php
// Classes: PascalCase
class CompanyController {}

// Methods: camelCase
public function createCompany(): void {}

// Variables: camelCase
$companyName = 'Acme Corp';

// Constants: SCREAMING_SNAKE_CASE
public const MAX_UPLOAD_SIZE = 10;

// Database tables: snake_case, plural
companies, custom_field_values

// Database columns: snake_case
created_at, company_name

// Relationships: camelCase
public function teamMembers(): HasMany {}
```

### Type Declarations

Always use type declarations:

```php
// ✅ Good
public function create(string $name, int $userId): Company
{
    return Company::create(['name' => $name]);
}

// ❌ Bad
public function create($name, $userId)
{
    return Company::create(['name' => $name]);
}
```

### Null Safety

Use null-safe operators and proper type hints:

```php
// ✅ Good
public function getOwnerName(Company $company): ?string
{
    return $company->owner?->name;
}

// ❌ Bad
public function getOwnerName(Company $company)
{
    return $company->owner->name ?? null;
}
```

## Laravel Best Practices

### Controllers

Keep controllers thin - move logic to actions or services:

```php
// ✅ Good
final class CompanyController
{
    public function store(StoreCompanyRequest $request, CreateCompanyAction $action): RedirectResponse
    {
        $company = $action->execute($request->validated());

        return redirect()->route('companies.show', $company);
    }
}

// ❌ Bad
final class CompanyController
{
    public function store(Request $request): RedirectResponse
    {
        // 50 lines of business logic here...
    }
}
```

### Form Requests

Use Form Requests for validation:

```php
final class StoreCompanyRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:companies'],
        ];
    }
}
```

### Eloquent Models

#### Relationships

Define inverse relationships:

```php
// Company model
public function opportunities(): HasMany
{
    return $this->hasMany(Opportunity::class);
}

// Opportunity model
public function company(): BelongsTo
{
    return $this->belongsTo(Company::class);
}
```

#### Scopes

Use local scopes for reusable queries:

```php
// In model
public function scopeActive(Builder $query): void
{
    $query->where('status', 'active');
}

// Usage
Company::active()->get();
```

#### Casts

Use casts for type safety:

```php
protected $casts = [
    'email_verified_at' => 'datetime',
    'is_active' => 'boolean',
    'metadata' => 'array',
    'status' => CompanyStatus::class, // Enum
];
```

### Service Pattern

For complex business logic:

```php
final class CompanyService
{
    public function __construct(
        private readonly CompanyRepository $repository,
        private readonly NotificationService $notifications,
    ) {}

    public function createWithNotification(array $data): Company
    {
        $company = $this->repository->create($data);
        $this->notifications->notifyTeam($company);

        return $company;
    }
}
```

### Avoid N+1 Queries

Always eager load relationships:

```php
// ✅ Good
$companies = Company::with(['opportunities', 'people'])->get();

// ❌ Bad
$companies = Company::all(); // Then accessing $company->opportunities in loop
```

## Filament Conventions

### Resource Organization

```php
final class CompanyResource extends Resource
{
    protected static ?string $model = Company::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office';

    public static function form(Form $form): Form
    {
        return $form->schema(CompanyForm::make());
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('email')->searchable(),
            ])
            ->filters([
                SelectFilter::make('status'),
            ]);
    }
}
```

### Separate Complex Forms

For complex forms, extract to separate classes:

```php
// app/Filament/Resources/CompanyResource/Forms/CompanyForm.php
final class CompanyForm
{
    public static function make(): array
    {
        return [
            Section::make('Basic Information')
                ->schema([
                    TextInput::make('name')->required(),
                    TextInput::make('email')->email(),
                ]),
        ];
    }
}
```

### Translations

Always use translations:

```php
// ✅ Good
TextInput::make('name')
    ->label(__('crm.companies.fields.name'))
    ->placeholder(__('crm.companies.placeholders.name'))

// ❌ Bad
TextInput::make('name')
    ->label('Name')
    ->placeholder('Enter company name')
```

### Resource Pages

Follow naming conventions:

```php
// List page
final class ListCompanies extends ListRecords {}

// Create page
final class CreateCompany extends CreateRecord {}

// Edit page
final class EditCompany extends EditRecord {}

// View page
final class ViewCompany extends ViewRecord {}
```

## JavaScript/TypeScript

### Alpine.js Components

Keep Alpine components simple:

```html
<div x-data="{ open: false }">
    <button @click="open = !open">Toggle</button>
    <div x-show="open">Content</div>
</div>
```

### Vite Assets

Import assets properly:

```javascript
// resources/js/app.js
import './bootstrap';
import '../css/app.css';
```

## Database

### Migration Structure

```php
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('email')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['team_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
```

### Migration Guidelines

1. **Never modify existing migrations** that have been deployed
2. Create new migrations for changes
3. Always provide `down()` method
4. Use descriptive names
5. Index foreign keys and frequently queried columns
6. Use `constrained()` for foreign keys
7. Consider `cascadeOnDelete()` carefully

### Seeders

Use factories in seeders:

```php
final class CompanySeeder extends Seeder
{
    public function run(): void
    {
        Company::factory()
            ->count(50)
            ->create();
    }
}
```

## Testing

### Test Structure

```php
use function Pest\Laravel\{actingAs, assertDatabaseHas};

test('can create company', function () {
    $user = User::factory()->create();
    $team = Team::factory()->create();

    actingAs($user)
        ->post(route('companies.store'), [
            'name' => 'Test Company',
            'team_id' => $team->id,
        ])
        ->assertSuccessful();

    assertDatabaseHas('companies', [
        'name' => 'Test Company',
    ]);
});
```

### Test Naming

```php
// Feature tests: describe the behavior
test('user can create a company')
test('guest cannot access dashboard')

// Unit tests: describe the method
test('getFullName returns first and last name')
```

### What to Test

- ✅ Business logic
- ✅ Authorization rules
- ✅ Validation rules
- ✅ Database relationships
- ✅ API endpoints
- ❌ Framework features
- ❌ Third-party packages (unless integration)

## Security

### Input Validation

Always validate user input:

```php
$request->validate([
    'email' => ['required', 'email', 'max:255'],
    'name' => ['required', 'string', 'max:255'],
]);
```

### Mass Assignment Protection

Use `$fillable` or `$guarded`:

```php
protected $fillable = ['name', 'email'];
```

### Authorization

Use policies for all resources:

```php
public function update(User $user, Company $company): bool
{
    return $user->currentTeam->id === $company->team_id;
}
```

### SQL Injection Prevention

Use Eloquent or Query Builder (never raw queries with user input):

```php
// ✅ Good
Company::where('name', $userInput)->get();

// ❌ Bad
DB::select("SELECT * FROM companies WHERE name = '$userInput'");
```

### XSS Prevention

Blade escapes output by default:

```blade
{{-- ✅ Good - escaped --}}
{{ $company->name }}

{{-- ❌ Bad - unescaped --}}
{!! $company->name !!}
```

## Code Review Checklist

- [ ] Strict types declared
- [ ] Type hints on all parameters and return types
- [ ] Translations used instead of hardcoded strings
- [ ] No N+1 queries
- [ ] Proper authorization checks
- [ ] Input validation
- [ ] Tests added for new features
- [ ] Documentation updated
- [ ] No sensitive data in code
- [ ] Migration has down() method
- [ ] Following PSR-12 standards

## Tools

### Automatic Formatting

```bash
# Run Pint (PHP CS Fixer)
composer lint

# Run Rector (automated refactoring)
composer lint
```

### Static Analysis

```bash
# PHPStan
composer test:types

# Type coverage
composer test:type-coverage
```

### Code Quality

```bash
# Run all checks
composer test
```

## Resources

- [PSR-12 Coding Standard](https://www.php-fig.org/psr/psr-12/)
- [Laravel Best Practices](https://github.com/alexeymezenin/laravel-best-practices)
- [Filament Documentation](https://filamentphp.com/docs)
- [PHP The Right Way](https://phptherightway.com/)
