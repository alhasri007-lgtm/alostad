<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Branches\BranchResource;
use App\Filament\Resources\Companies\CompanyResource;
use App\Filament\Resources\Employees\EmployeeResource;
use App\Filament\Resources\Roles\RoleResource;
use App\Filament\Resources\Users\UserResource;
use App\Models\Branch;
use App\Models\Company;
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

        $accessibleBranchIds = $user?->accessibleBranchIds() ?? [0];

        $companies = Company::query()
            ->when($isGlobal, fn ($query) => $query->where('is_active', true))
            ->when(! $isGlobal, fn ($query) => $query->whereHas('branches', fn ($q) => $q->whereIn('id', $accessibleBranchIds)))
            ->with([
                'branches' => fn ($query) => $query
                    ->when($isGlobal, fn ($q) => $q->where('is_active', true))
                    ->when(! $isGlobal, fn ($q) => $q->whereIn('id', $accessibleBranchIds))
                    ->orderBy('name'),
            ])
            ->orderBy('name')
            ->get();

        $branches = $companies->flatMap->branches;

        $roleLabels = $user?->roles()->pluck('label')->filter()->all() ?? [];

        if (! $isGlobal && $user) {
            $roleLabels = $user->branchAssignments()
                ->whereIn('branch_id', $branches->pluck('id'))
                ->with('roles')
                ->get()
                ->flatMap(fn ($assignment) => $assignment->roles->pluck('label'))
                ->filter()
                ->unique()
                ->values()
                ->all();
        }

        $adminCards = [];

        if (CompanyResource::canViewAny()) {
            $adminCards[] = [
                'label' => 'الشركات والمؤسسات',
                'description' => 'عرض المؤسسات والشركات وإضافة مؤسسة جديدة.',
                'icon' => 'heroicon-o-building-office-2',
                'url' => CompanyResource::getUrl('index'),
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

        if (EmployeeResource::canViewAny()) {
            $adminCards[] = [
                'label' => 'الموارد البشرية',
                'description' => 'إدارة الموظفين وربطهم بالفروع والمستودعات.',
                'icon' => 'heroicon-o-user-group',
                'url' => EmployeeResource::getUrl('index'),
            ];
        }

        return [
            'companies' => $companies,
            'branches' => $branches,
            'roleLabel' => implode('، ', array_unique($roleLabels)) ?: 'مستخدم',
            // Keep creation links aligned with the existing read-only general-manager policy.
            'canCreateBranch' => ($user?->hasRole('super_admin') ?? false) && BranchResource::canCreate(),
            'adminCards' => $adminCards,
        ];
    }
}
