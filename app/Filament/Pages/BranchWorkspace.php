<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

/**
 * Retained as a non-discovered class so deployments can overwrite the former
 * standalone page file without leaving its old dynamic route registered.
 */
class BranchWorkspace extends Page
{
    protected static bool $isDiscovered = false;

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $slug = 'branch-workspace-legacy/{branch}';

    protected string $view = 'filament.pages.branch-workspace';
}
