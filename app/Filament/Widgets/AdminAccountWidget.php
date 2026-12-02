<?php

namespace App\Filament\Widgets;

use Filament\Widgets\AccountWidget as BaseAccountWidget;

class AdminAccountWidget extends BaseAccountWidget
{
    public static function canView(): bool
    {
        return auth()->user()?->role === 'admin';
    }
}