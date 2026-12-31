<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;

class CompanyScope
{
    public static function canChooseAnyCompany(): bool
    {
        $user = auth()->user();

        return ! $user
            || $user->hasAnyRole(['system-admin', 'super_admin'])
            || (app()->isLocal() && ! $user->roles()->exists() && $user->employee?->branch_id === null);
    }

    public static function isSystemAdmin(): bool
    {
        $user = auth()->user();

        return $user !== null && (
            $user->hasAnyRole(['system-admin', 'super_admin'])
            || (app()->isLocal() && ! $user->roles()->exists() && $user->employee?->branch_id === null)
        );
    }

    public static function currentCompanyId(): ?int
    {
        $user = auth()->user();
        $companyId = $user?->employee?->company_id ?? $user?->branch?->company_id;

        return $companyId !== null ? (int) $companyId : null;
    }

    public static function currentBranchId(): ?int
    {
        $user = auth()->user();
        $branchId = $user?->branch_id ?? $user?->employee?->branch_id;

        return $branchId !== null ? (int) $branchId : null;
    }

    public static function isBranchScoped(): bool
    {
        return ! static::canChooseAnyCompany() && static::currentBranchId() !== null;
    }

    public static function restrict(Builder $query): Builder
    {
        if (static::canChooseAnyCompany()) {
            return $query;
        }

        $companyId = static::currentCompanyId();

        return $companyId
            ? $query->whereKey($companyId)
            : $query->whereRaw('1 = 0');
    }

    public static function restrictByCompanyId(Builder $query): Builder
    {
        if (static::canChooseAnyCompany()) {
            return $query;
        }

        $companyId = static::currentCompanyId();

        if (! $companyId) {
            return $query->whereRaw('1 = 0');
        }

        $query->where('company_id', $companyId);

        if (static::isBranchScoped()) {
            $query->whereKey(static::currentBranchId());
        }

        return $query;
    }

    public static function restrictJobTitles(Builder $query): Builder
    {
        if (static::canChooseAnyCompany()) {
            return $query;
        }

        $companyId = static::currentCompanyId();

        return $companyId
            ? $query->where(fn (Builder $inner) => $inner
                ->whereNull('company_id')
                ->orWhere('company_id', $companyId))
            : $query->whereRaw('1 = 0');
    }

    public static function restrictUsers(Builder $query): Builder
    {
        if (static::canChooseAnyCompany()) {
            return $query;
        }

        $companyId = static::currentCompanyId();

        if (! $companyId) {
            return $query->whereRaw('1 = 0');
        }

        return $query
            ->whereDoesntHave('roles', fn (Builder $inner) => $inner->where('name', 'system-admin'))
            ->whereHas('employee', function (Builder $inner) use ($companyId): void {
                $inner->where('company_id', $companyId);

                if (static::isBranchScoped()) {
                    $inner->where('branch_id', static::currentBranchId());
                }
            });
    }

    public static function companyIdRule(): Exists
    {
        return Rule::exists('companies', 'id')
            ->whereNull('deleted_at')
            ->where(function (QueryBuilder $query): void {
                if (! static::canChooseAnyCompany()) {
                    $query->where('id', static::currentCompanyId() ?? 0);
                }
            });
    }

    public static function branchIdRule(mixed $companyId): Exists
    {
        return Rule::exists('branches', 'id')
            ->whereNull('deleted_at')
            ->where(function (QueryBuilder $query) use ($companyId): void {
                $query->where('company_id', $companyId);

                if (static::isBranchScoped()) {
                    $query->where('id', static::currentBranchId());
                }
            });
    }
}
