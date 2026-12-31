<?php

namespace App\Filament\Resources\Concerns;

use App\Support\CompanyScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

trait HasModulePermissions
{
    abstract protected static function permissionPrefix(): string;

    protected static function hasModulePermission(string $action): bool
    {
        $user = auth()->user();

        if (! $user) {
            return false;
        }

        if ($user->hasRole('system-admin')) {
            return true;
        }

        // Keep the general manager read-only in these modules even when an old
        // role-permission cache or database assignment still grants mutations.
        if ($user->hasRole('super_admin')) {
            $allowedActions = [
                'companies' => ['viewAny', 'view'],
                'branches' => ['viewAny', 'view'],
                'warehouses' => ['viewAny', 'view'],
                'employees' => ['viewAny', 'view'],
                'requests' => ['viewAny', 'view', 'create', 'update'],
                'reports' => ['viewAny', 'view'],
            ];

            return in_array(
                $action,
                $allowedActions[static::permissionPrefix()] ?? [],
                true,
            );
        }

        if (app()->isLocal() && ! $user->roles()->exists()) {
            return true;
        }

        return $user->can(static::permissionPrefix() . '.' . $action);
    }

    public static function getEloquentQuery(): Builder
    {
        return static::scopeToCurrentCompany(parent::getEloquentQuery());
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return static::scopeToCurrentCompany(parent::getRecordRouteBindingEloquentQuery());
    }

    protected static function scopeToCurrentCompany(Builder $query): Builder
    {
        if (static::permissionPrefix() === 'roles') {
            return $query;
        }

        $user = auth()->user();

        if (! $user || CompanyScope::canChooseAnyCompany()) {
            return $query;
        }

        $companyId = $user->employee?->company_id;

        if (! $companyId) {
            return $query->whereRaw('1 = 0');
        }

        if (static::permissionPrefix() === 'companies') {
            return $query->whereKey($companyId);
        }

        if (in_array(static::permissionPrefix(), ['requests', 'reports'], true)) {
            $query->where('company_id', $companyId);
            if (CompanyScope::isBranchScoped()) {
                $query->where('branch_id', CompanyScope::currentBranchId());
            }
            return $query;
        }

        if (static::permissionPrefix() === 'users') {
            return $query
                ->whereDoesntHave('roles', fn (Builder $query) => $query->where('name', 'system-admin'))
                ->whereHas('employee', function (Builder $query) use ($companyId): void {
                    $query->where('company_id', $companyId);

                    if (CompanyScope::isBranchScoped()) {
                        $query->where('branch_id', CompanyScope::currentBranchId());
                    }
                });
        }

        if (static::permissionPrefix() === 'job_titles') {
            return $query->where(fn (Builder $query) => $query
                ->whereNull('company_id')
                ->orWhere('company_id', $companyId));
        }

        $query->where('company_id', $companyId);

        if (CompanyScope::isBranchScoped()) {
            if (static::permissionPrefix() === 'branches') {
                $query->whereKey(CompanyScope::currentBranchId());
            } elseif (static::permissionPrefix() === 'warehouses') {
                $query->whereHas('branches', fn (Builder $branches): Builder => $branches->whereKey(CompanyScope::currentBranchId()));
            } elseif (static::permissionPrefix() === 'employees') {
                $query->where('branch_id', CompanyScope::currentBranchId());
            }
        }

        return $query;
    }

    protected static function unavailableToBranchUser(): bool
    {
        return CompanyScope::isBranchScoped()
            && in_array(static::permissionPrefix(), ['companies', 'job_titles', 'roles'], true);
    }

    protected static function cannotManageBranchStructure(): bool
    {
        return CompanyScope::isBranchScoped() && static::permissionPrefix() === 'branches';
    }

    public static function canViewAny(): bool
    {
        if (static::unavailableToBranchUser()) {
            return false;
        }

        return static::hasModulePermission('viewAny');
    }

    public static function canView(Model $record): bool
    {
        return ! static::unavailableToBranchUser() && static::hasModulePermission('view');
    }

    public static function canCreate(): bool
    {
        return ! static::unavailableToBranchUser()
            && ! static::cannotManageBranchStructure()
            && static::hasModulePermission('create');
    }

    public static function canEdit(Model $record): bool
    {
        return ! static::unavailableToBranchUser() && static::hasModulePermission('update');
    }

    public static function canDelete(Model $record): bool
    {
        return ! static::unavailableToBranchUser()
            && ! static::cannotManageBranchStructure()
            && static::hasModulePermission('delete');
    }

    public static function canDeleteAny(): bool
    {
        return ! static::unavailableToBranchUser()
            && ! static::cannotManageBranchStructure()
            && static::hasModulePermission('delete');
    }

    public static function canForceDelete(Model $record): bool
    {
        return ! static::unavailableToBranchUser()
            && ! static::cannotManageBranchStructure()
            && static::hasModulePermission('delete');
    }

    public static function canForceDeleteAny(): bool
    {
        return ! static::unavailableToBranchUser()
            && ! static::cannotManageBranchStructure()
            && static::hasModulePermission('delete');
    }

    public static function canRestore(Model $record): bool
    {
        return ! static::unavailableToBranchUser()
            && ! static::cannotManageBranchStructure()
            && static::hasModulePermission('delete');
    }

    public static function canRestoreAny(): bool
    {
        return ! static::unavailableToBranchUser()
            && ! static::cannotManageBranchStructure()
            && static::hasModulePermission('delete');
    }
}
