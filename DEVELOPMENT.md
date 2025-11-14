# Relaticle CRM - Development Guidelines

## Project Overview

Relaticle is a Next-Generation Open-Source CRM built with:
- **Backend**: Laravel 12, PHP 8.4
- **Frontend**: Filament 4, Livewire 3, Alpine.js
- **Database**: PostgreSQL 15+
- **Queue**: Laravel Horizon with Redis
- **Asset Bundling**: Vite

## Architecture

### Multi-Panel Structure

The application has two Filament panels:

1. **App Panel** (`app/Filament/`) - Main tenant-based CRM interface
   - Multi-tenant architecture using Laravel Jetstream Teams
   - Resources: Companies, People, Opportunities, Notes, Tasks
   - Domain: `app.{domain}`
   - Panel ID: `app`

2. **System Admin Panel** (`app-modules/SystemAdmin/`) - System administration
   - Manages teams, users, and system-level resources
   - Path: `/sysadmin` or custom domain
   - Panel ID: `sysadmin`
   - Guard: `sysadmin`

### Module Structure

Custom modules are located in `app-modules/`:
- `SystemAdmin/` - System administration functionality
- `Documentation/` - Documentation system
- `OnboardSeed/` - Onboarding data seeding

Each module follows PSR-4 autoloading with namespace `Relaticle\{ModuleName}\`.

## Development Workflow

### Initial Setup

```bash
# Clone and install
git clone https://github.com/Relaticle/relaticle.git
cd relaticle && composer app-install

# Install frontend dependencies
npm install

# Run development server
composer dev
```

### Development Commands

```bash
# Start all services (recommended)
composer dev

# Run tests
composer test              # Full test suite
composer test:pest        # Pest tests only
composer test:types       # PHPStan type checking
composer test:arch        # Architecture tests

# Code quality
composer lint             # Format code (Rector + Pint)
composer test:lint        # Check formatting
composer test:refactor    # Check refactoring rules

# Database
php artisan migrate
php artisan db:seed
php artisan relaticle:onboard-seed  # Seed with demo data
```

## Coding Standards

### PHP Standards

- **PHP Version**: 8.4+
- **Strict Types**: Always declare `strict_types=1` at the top of files
- **Type Hints**: Use strict type hints for all parameters and return types
- **PSR-12**: Follow PSR-12 coding standard
- **Laravel Pint**: Automatic formatting with `composer lint`

### Filament Best Practices

1. **Resource Organization**
   - Form schemas in separate classes when complex (`Forms/{ResourceName}Form.php`)
   - Table columns in resource class for simplicity
   - Infolists in separate classes when needed

2. **Custom Fields Integration**
   - Use `CustomFieldsPlugin` for dynamic field management
   - Leverage `Relaticle\CustomFields` package for CRM entities

3. **Multi-tenancy**
   - Always consider tenant scope in queries
   - Use `ApplyTenantScopes` middleware
   - Test with multiple teams

### Code Organization

```
app/
├── Actions/           # Jetstream/Fortify actions
├── Console/           # Artisan commands
├── Filament/          # App panel resources
│   ├── Resources/     # CRUD resources
│   ├── Pages/         # Custom pages
│   └── Exports/       # Export definitions
├── Http/              # Controllers, middleware
├── Models/            # Eloquent models
└── Providers/         # Service providers

app-modules/
└── {ModuleName}/
    └── src/
        ├── Filament/  # Module-specific resources
        ├── Models/    # Module models
        └── {ModuleName}ServiceProvider.php
```

## Database Guidelines

### Migration Best Practices

- Use descriptive migration names
- Always provide `down()` methods
- Use foreign key constraints
- Index frequently queried columns
- **IMPORTANT**: Never modify existing migrations that have been deployed to production

### Model Conventions

- Use `fillable` or `guarded` properties
- Define relationships clearly
- Use casts for JSON, dates, and enums
- Implement soft deletes where appropriate
- Use scopes for common queries

```php
<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

final class Example extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'status'];

    protected $casts = [
        'status' => StatusEnum::class,
        'metadata' => 'array',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
```

## Testing

### Test Structure

```
tests/
├── Feature/          # Integration tests
├── Unit/             # Unit tests
└── Pest.php          # Pest configuration
```

### Writing Tests

- Use Pest for all new tests
- Test critical business logic thoroughly
- Use factories for test data
- Mock external services
- Test multi-tenant scenarios

```php
test('can create company', function () {
    $user = User::factory()->create();
    $team = Team::factory()->create(['user_id' => $user->id]);

    actingAs($user)
        ->post(route('companies.store'), [
            'name' => 'Test Company',
            'team_id' => $team->id,
        ])
        ->assertSuccessful();

    expect(Company::count())->toBe(1);
});
```

## Multi-Language Support

### Available Languages

The application supports multiple languages through Laravel's localization system:
- English (en) - Default
- Additional languages can be added in `lang/` directory

### Translation Files Structure

```
lang/
├── en/
│   ├── profile.php
│   ├── teams.php
│   └── crm.php
├── ar/
│   └── ...
└── vendor/
    └── custom-fields/
```

### Adding Translations

1. Create language directory: `lang/{locale}/`
2. Add translation files following existing structure
3. Use translation helpers in code:

```php
// In PHP
__('crm.companies.title')
trans('crm.companies.create')

// In Blade
{{ __('crm.companies.title') }}
@lang('crm.companies.create')

// In Filament
->label(__('crm.companies.fields.name'))
```

### Language Switching

Users can switch languages through:
- User profile settings (stored in user preferences)
- Browser language detection (automatic)

## Custom Fields System

The CRM uses `relaticle/custom-fields` package for dynamic field management:

- Add custom fields to entities without migrations
- Support for various field types (text, select, date, etc.)
- Fields are scoped per team
- UI available in Filament resources

## Performance Optimization

### Best Practices

1. **Eager Loading**: Always eager load relationships to avoid N+1 queries
2. **Caching**: Cache expensive queries using Laravel Cache
3. **Queue Jobs**: Move time-consuming tasks to queues
4. **Database Indexing**: Index foreign keys and frequently queried columns
5. **Asset Optimization**: Use Vite for bundling and tree-shaking

### Monitoring

- Laravel Horizon for queue monitoring
- Laravel Telescope for local debugging (if installed)
- Clockwork for request inspection

## Security

### Authentication & Authorization

- Multi-factor authentication via Jetstream
- Role-based access control per team
- Policy-based authorization for all resources
- API tokens via Sanctum

### Best Practices

- Validate all user input
- Use parameterized queries (Eloquent)
- Implement CSRF protection (enabled by default)
- Sanitize output in views
- Use HTTPS in production
- Keep dependencies updated

## Git Workflow

### Branch Strategy

- `main` - Production-ready code
- `develop` - Development branch (if used)
- `feature/*` - Feature branches
- `bugfix/*` - Bug fix branches
- `claude/*` - AI-assisted development branches

### Commit Messages

Follow conventional commits:

```
feat: add company export functionality
fix: resolve N+1 query in opportunities list
docs: update installation instructions
refactor: simplify user authentication flow
test: add tests for note creation
```

### Pull Request Guidelines

1. Ensure all tests pass
2. Update documentation if needed
3. Add tests for new features
4. Follow code style guidelines
5. Provide clear description of changes

## Deployment

### Production Checklist

- [ ] Run `composer install --no-dev --optimize-autoloader`
- [ ] Run `npm run build`
- [ ] Set `APP_ENV=production`
- [ ] Set `APP_DEBUG=false`
- [ ] Configure proper cache, session, and queue drivers
- [ ] Run `php artisan config:cache`
- [ ] Run `php artisan route:cache`
- [ ] Run `php artisan view:cache`
- [ ] Set up queue workers with Supervisor
- [ ] Configure cron for `php artisan schedule:run`
- [ ] Set up database backups
- [ ] Configure error monitoring (Sentry)

## Troubleshooting

### Common Issues

**Issue**: Filament pages not loading
- Clear cache: `php artisan filament:clear-cached-components`
- Check panel configuration in providers

**Issue**: Multi-tenancy not working
- Verify team middleware is applied
- Check user has access to team
- Review tenant scopes

**Issue**: Custom fields not appearing
- Check custom field definitions in database
- Verify team scope
- Clear cache

## Resources

- [Laravel Documentation](https://laravel.com/docs/12.x)
- [Filament Documentation](https://filamentphp.com/docs/4.x)
- [Relaticle Documentation](https://relaticle.com/documentation)
- [Project Roadmap](https://github.com/orgs/Relaticle/projects/1/views/1)

## Support

- GitHub Issues: https://github.com/Relaticle/relaticle/issues
- Discussions: https://github.com/Relaticle/relaticle/discussions
- Documentation: https://relaticle.com/documentation
