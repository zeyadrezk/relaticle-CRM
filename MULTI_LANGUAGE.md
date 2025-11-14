# Multi-Language Support

Relaticle CRM now supports multiple languages out of the box. This document explains how the multi-language system works and how to add new languages.

## Supported Languages

Currently supported languages:
- **English (en)** - Default
- **Arabic (ar)** - Including RTL support

## Features

- **Automatic Language Detection**: The system automatically detects the user's preferred language from their browser settings
- **Session-Based Persistence**: User's language choice is stored in the session (no database migrations needed)
- **Easy Language Switching**: Users can switch languages from the user menu in both App and SystemAdmin panels
- **RTL Support**: Full support for right-to-left languages like Arabic
- **Comprehensive Translations**: All CRM entities (Companies, People, Opportunities, Tasks, Notes) are fully translated

## Architecture

### Configuration

The language configuration is stored in `config/localization.php`:

```php
'supported_locales' => [
    'en' => [
        'name' => 'English',
        'native' => 'English',
        'flag' => '🇬🇧',
        'rtl' => false,
    ],
    'ar' => [
        'name' => 'Arabic',
        'native' => 'العربية',
        'flag' => '🇸🇦',
        'rtl' => true,
    ],
],
```

### Middleware

The `SetLocale` middleware (`app/Http/Middleware/SetLocale.php`) handles language detection and setting:

1. **URL Parameter**: Checks for `?locale=ar` in the URL
2. **Session**: Checks the user's previously selected language
3. **Browser Detection**: Auto-detects from `Accept-Language` header
4. **Fallback**: Uses the default locale from config

The middleware is automatically applied to both Filament panels.

### Language Switcher

The language switcher is available in the user menu of both panels:
- **Location**: User dropdown menu (top right)
- **Implementation**: `app/Filament/Actions/LanguageSwitcherAction.php`
- **UI Component**: `resources/views/filament/components/language-switcher.blade.php`

## Translation Files

Translation files are organized in the `lang/` directory:

```
lang/
├── en/
│   ├── crm.php          # CRM-specific translations
│   ├── profile.php      # User profile translations
│   └── teams.php        # Team management translations
└── ar/
    ├── crm.php          # Arabic CRM translations
    ├── profile.php      # Arabic profile translations
    └── teams.php        # Arabic team translations
```

### Translation File Structure

The `crm.php` file contains translations for all CRM entities:

```php
return [
    'navigation' => [
        'companies' => 'Companies',
        'people' => 'People',
        // ...
    ],
    'companies' => [
        'title' => 'Companies',
        'fields' => [
            'name' => 'Company Name',
            // ...
        ],
        'notifications' => [
            'created' => 'Company created successfully.',
            // ...
        ],
    ],
    // ...
];
```

## Adding a New Language

To add support for a new language:

### 1. Update Configuration

Add the new locale to `config/localization.php`:

```php
'supported_locales' => [
    'en' => [...],
    'ar' => [...],
    'fr' => [
        'name' => 'French',
        'native' => 'Français',
        'flag' => '🇫🇷',
        'rtl' => false,
    ],
],
```

### 2. Create Translation Files

Create a new directory in `lang/` and add translation files:

```bash
mkdir lang/fr
touch lang/fr/crm.php
touch lang/fr/profile.php
touch lang/fr/teams.php
```

### 3. Translate Content

Copy the English files and translate the values:

```php
// lang/fr/crm.php
<?php

declare(strict_types=1);

return [
    'navigation' => [
        'companies' => 'Entreprises',
        'people' => 'Personnes',
        // ...
    ],
    // ...
];
```

### 4. Test

The new language will automatically appear in the language switcher once the translation files are created.

## Using Translations in Code

### In PHP/Filament Resources

```php
// Using the translation helper
TextInput::make('name')
    ->label(__('crm.companies.fields.name'))
    ->placeholder(__('crm.companies.placeholders.name'));

// Using trans() function
$message = trans('crm.companies.notifications.created');
```

### In Blade Templates

```blade
{{-- Using the __ helper --}}
<h1>{{ __('crm.companies.title') }}</h1>

{{-- Using the @lang directive --}}
<p>@lang('crm.companies.description')</p>
```

### In Livewire Components

```php
public function mount(): void
{
    $this->title = __('crm.dashboard.welcome', ['name' => $user->name]);
}
```

## Translation Keys Organization

Translation keys follow a hierarchical structure:

```
{domain}.{entity}.{section}.{key}
```

Examples:
- `crm.companies.fields.name` - Company name field label
- `crm.opportunities.notifications.created` - Opportunity created notification
- `profile.sections.update_profile_information.title` - Profile section title

## Best Practices

### 1. Always Use Translation Keys

```php
// ✅ Good - Uses translation
->label(__('crm.companies.fields.name'))

// ❌ Bad - Hardcoded string
->label('Company Name')
```

### 2. Use Parameters for Dynamic Content

```php
__('crm.dashboard.welcome', ['name' => $user->name])
// Output: "Welcome back, John!"
```

### 3. Keep Keys Consistent

Maintain the same key structure across all language files:

```php
// English
'fields' => ['name' => 'Name']

// Arabic
'fields' => ['name' => 'الاسم']
```

### 4. Provide Context in Comments

```php
// For translators: This appears on the login page
'welcome_message' => 'Welcome to Relaticle CRM',
```

## RTL (Right-to-Left) Support

For RTL languages like Arabic:

1. Set `'rtl' => true` in the locale configuration
2. Filament automatically applies RTL styles
3. Custom CSS can be added using the `@if(app()->getLocale() === 'ar')` directive

## Testing Languages

### Manual Testing

1. Click on the language switcher in the user menu
2. Select a different language
3. Verify all UI elements are translated
4. Check RTL layout for Arabic

### Browser Testing

Change your browser's language preference to test auto-detection:
- Chrome: Settings > Languages
- Firefox: Settings > General > Language

### URL Testing

Test language switching via URL parameter:
```
https://app.example.com/companies?locale=ar
```

## Troubleshooting

### Language Not Changing

1. Clear application cache: `php artisan cache:clear`
2. Clear config cache: `php artisan config:clear`
3. Check session driver is working: `php artisan session:table` (if using database)

### Missing Translations

If you see translation keys instead of text (e.g., `crm.companies.title`):

1. Verify the translation file exists in `lang/{locale}/`
2. Check the key exists in the translation file
3. Clear view cache: `php artisan view:clear`
4. Verify the file syntax is correct (valid PHP array)

### RTL Layout Issues

For custom components with RTL issues:

1. Use Tailwind's RTL variants: `rtl:text-right ltr:text-left`
2. Test thoroughly with Arabic content
3. Avoid hardcoded directional styles

## Migration from Previous Versions

If you're upgrading from a version without multi-language support:

1. No database migrations needed - language preferences use sessions
2. Existing data is not affected
3. Update your custom Filament resources to use translation keys
4. Test all custom pages and components

## Contributing Translations

To contribute a new language translation:

1. Fork the repository
2. Create translation files for the new language
3. Test thoroughly with native speakers
4. Submit a pull request with:
   - Translation files
   - Updated `config/localization.php`
   - Any RTL-specific adjustments if needed

## Resources

- [Laravel Localization Documentation](https://laravel.com/docs/12.x/localization)
- [Filament Multi-language Documentation](https://filamentphp.com/docs/4.x/panels/translations)
- [RTL CSS Best Practices](https://rtlstyling.com/)

## Support

If you encounter issues with multi-language support:
- Open an issue: https://github.com/Relaticle/relaticle/issues
- Discussion forum: https://github.com/Relaticle/relaticle/discussions
