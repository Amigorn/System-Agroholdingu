<?php

namespace App\Filament\Widgets;

use Filament\Widgets\FilamentInfoWidget as BaseFilamentInfoWidget;

class AdminFilamentInfoWidget extends BaseFilamentInfoWidget
{
    public static function canView(): bool
    {
        return auth()->user()?->role === 'admin';
    }
}