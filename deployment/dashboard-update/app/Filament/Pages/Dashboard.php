<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    public function getTitle(): string
    {
        $name = auth()->user()?->name;

        return $name ? "مرحباً، {$name}" : 'مرحباً';
    }
}
