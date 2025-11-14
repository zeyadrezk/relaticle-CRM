<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

final class SetLocale
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $this->getLocale($request);

        // Set the application locale
        App::setLocale($locale);

        // Store in session for persistence
        Session::put(config('localization.session_key', 'locale'), $locale);

        return $next($request);
    }

    /**
     * Get the locale for the current request.
     */
    private function getLocale(Request $request): string
    {
        // 1. Check URL parameter (for manual switching)
        if ($request->has('locale') && $this->isValidLocale($request->input('locale'))) {
            return $request->input('locale');
        }

        // 2. Check session (user's previous choice)
        $sessionLocale = Session::get(config('localization.session_key', 'locale'));
        if ($sessionLocale && $this->isValidLocale($sessionLocale)) {
            return $sessionLocale;
        }

        // 3. Auto-detect from browser (if enabled)
        if (config('localization.auto_detect', true)) {
            $browserLocale = $this->detectBrowserLocale($request);
            if ($browserLocale && $this->isValidLocale($browserLocale)) {
                return $browserLocale;
            }
        }

        // 4. Fall back to default
        return config('localization.default_locale', 'en');
    }

    /**
     * Detect locale from browser's Accept-Language header.
     */
    private function detectBrowserLocale(Request $request): ?string
    {
        $acceptLanguage = $request->header('Accept-Language');

        if (! $acceptLanguage) {
            return null;
        }

        // Parse the Accept-Language header
        $languages = explode(',', $acceptLanguage);
        $supportedLocales = array_keys(config('localization.supported_locales', []));

        foreach ($languages as $language) {
            // Extract just the language code (e.g., 'en' from 'en-US')
            $locale = strtok(trim($language), ';-');

            if (in_array($locale, $supportedLocales, true)) {
                return $locale;
            }
        }

        return null;
    }

    /**
     * Check if a locale is supported.
     */
    private function isValidLocale(?string $locale): bool
    {
        if (! $locale) {
            return false;
        }

        $supportedLocales = array_keys(config('localization.supported_locales', []));

        return in_array($locale, $supportedLocales, true);
    }
}
