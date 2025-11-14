<?php

declare(strict_types=1);

namespace Relaticle\SystemAdmin\Filament\Pages;

use Filament\Actions\Action;
use Filament\Pages\Dashboard as BaseDashboard;

final class Dashboard extends BaseDashboard
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-home';

    public function getHeading(): string
    {
        return __('crm.dashboard.title');
    }

    public function getSubheading(): ?string
    {
        return __('crm.dashboard.subheading');
    }

    public static function getNavigationLabel(): string
    {
        return __('crm.dashboard.title');
    }

    public function getHeaderActions(): array
    {
        return [
            Action::make('view-site')
                ->label(__('crm.dashboard.view_website'))
                ->url(config('app.url'))
                ->icon('heroicon-o-globe-alt')
                ->color('gray')
                ->openUrlInNewTab(),
        ];
    }
}
