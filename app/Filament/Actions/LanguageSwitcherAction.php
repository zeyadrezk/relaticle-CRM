<?php

declare(strict_types=1);

namespace App\Filament\Actions;

use Filament\Actions\Action;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

final class LanguageSwitcherAction
{
    public static function make(): Action
    {
        $currentLocale = App::getLocale();
        $supportedLocales = config('localization.supported_locales', []);
        $currentLocaleData = $supportedLocales[$currentLocale] ?? $supportedLocales['en'];

        return Action::make('language_switcher')
            ->label($currentLocaleData['flag'].' '.$currentLocaleData['native'])
            ->icon('heroicon-o-language')
            ->iconButton()
            ->tooltip(__('Switch Language'))
            ->modalHeading(__('Select Language'))
            ->modalWidth('sm')
            ->modalSubmitAction(false)
            ->modalCancelAction(false)
            ->modalContent(view('filament.components.language-switcher', [
                'currentLocale' => $currentLocale,
                'supportedLocales' => $supportedLocales,
            ]))
            ->closeModalByClickingAway();
    }

    public static function switch(string $locale): void
    {
        $supportedLocales = array_keys(config('localization.supported_locales', []));

        if (! in_array($locale, $supportedLocales, true)) {
            return;
        }

        Session::put(config('localization.session_key', 'locale'), $locale);
        App::setLocale($locale);
    }
}
