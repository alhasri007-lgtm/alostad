<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Branches\BranchResource;
use App\Filament\Resources\Companies\CompanyResource;
use App\Filament\Resources\Roles\RoleResource;
use App\Filament\Resources\Users\UserResource;
use App\Models\Branch;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected string $view = 'filament.pages.dashboard';

    public function getTitle(): string
    {
        return '';
    }

    public function getSubheading(): ?string
    {
        return null;
    }

    protected function getViewData(): array
    {
        $user = auth()->user();
        $isGlobal = $user?->hasAnyRole(['system-admin', 'super_admin']) ?? false;

        $branches = Branch::query()
            ->with('company')
            ->when($isGlobal, fn ($query) => $query->where('is_active', true))
            ->when(! $isGlobal, fn ($query) => $query->whereIn('id', $user?->accessibleBranchIds() ?? [0]))
            ->orderBy('company_id')
            ->orderBy('name')
            ->get();

        $roleLabels = $user?->roles()->pluck('label')->filter()->all() ?? [];

        if (! $isGlobal && $user) {
            $roleLabels = $user->branchAssignments()
                ->whereIn('branch_id', $branches->modelKeys())
                ->with('roles')
                ->get()
                ->flatMap(fn ($assignment) => $assignment->roles->pluck('label'))
                ->filter()
                ->unique()
                ->values()
                ->all();
        }

        $adminCards = [];

        if (CompanyResource::canCreate()) {
            $adminCards[] = [
                'label' => 'إنشاء مؤسسة أو شركة',
                'description' => 'إضافة مؤسسة جديدة إلى النظام.',
                'icon' => 'heroicon-o-building-office-2',
                'url' => CompanyResource::getUrl('create'),
            ];
        }

        if (RoleResource::canViewAny()) {
            $adminCards[] = [
                'label' => 'الأدوار والصلاحيات',
                'description' => 'إدارة الأدوار وتحديد صلاحيات كل دور.',
                'icon' => 'heroicon-o-lock-closed',
                'url' => RoleResource::getUrl('index'),
            ];
        }

        if (UserResource::canViewAny()) {
            $adminCards[] = [
                'label' => 'المستخدمون',
                'description' => 'إدارة الحسابات وإسناد الفروع والأدوار.',
                'icon' => 'heroicon-o-users',
                'url' => UserResource::getUrl('index'),
            ];
        }

        return [
            'branches' => $branches,
            'roleLabel' => implode('، ', array_unique($roleLabels)) ?: 'مستخدم',
            // Keep creation links aligned with the existing read-only general-manager policy.
            'canCreateBranch' => ($user?->hasRole('super_admin') ?? false) && BranchResource::canCreate(),
            'adminCards' => $adminCards,
        ];
    }
}
