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
            || (app()->isLocal() && ! $user->roles()->exists() && ! $user->branchAssignments()->exists() && $user->employee?->branch_id === null);
    }

    public static function isSystemAdmin(): bool
    {
        $user = auth()->user();

        return $user !== null && (
            $user->hasAnyRole(['system-admin', 'super_admin'])
            || (app()->isLocal() && ! $user->roles()->exists() && ! $user->branchAssignments()->exists() && $user->employee?->branch_id === null)
        );
    }

    public static function currentCompanyId(): ?int
    {
        $user = auth()->user();
        $activeBranch = static::activeBranch();
        $companyId = $activeBranch?->company_id ?? $user?->employee?->company_id ?? $user?->branch?->company_id;

        return $companyId !== null ? (int) $companyId : null;
    }

    public static function currentBranchId(): ?int
    {
        $user = auth()->user();
        if (! $user) {
            return null;
        }

        $selected = session('current_branch_id', session('active_branch_id'));
        $global = $user->hasAnyRole(['system-admin', 'super_admin']);

        if ($selected
            && \App\Models\Branch::query()->whereKey($selected)->exists()
            && ($global || $user->branchAssignments()->where('branch_id', $selected)->whereHas('branch')->exists())) {
            return (int) $selected;
        }

        if ($selected) {
            session()->forget(['current_branch_id', 'active_branch_id']);
        }

        if ($global) {
            return null;
        }

        $assignments = $user->branchAssignments()->whereHas('branch')->get();

        if ($assignments->count() === 1) {
            $branchId = (int) $assignments->first()->branch_id;
            session(['current_branch_id' => $branchId]);

            return $branchId;
        }

        return null;
    }

    public static function activeBranch(): ?\App\Models\Branch
    {
        $branchId = static::currentBranchId();

        return $branchId ? \App\Models\Branch::query()->find($branchId) : null;
    }

    /** @return array<int|string, string> */
    public static function availableBranchesGrouped(): array
    {
        $user = auth()->user();

        if (! $user) {
            return [];
        }

        $query = \App\Models\Branch::query()->with('company')->orderBy('company_id')->orderBy('name');

        if (! $user->hasAnyRole(['system-admin', 'super_admin'])) {
            $query->whereIn('id', $user->accessibleBranchIds());
        }

        return $query->get()->groupBy(fn ($branch): string => $branch->company?->name ?? 'مؤسسة غير محددة')
            ->map(fn ($branches): array => $branches->mapWithKeys(fn ($branch): array => [(string) $branch->getKey() => $branch->name])->all())
            ->all();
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

        if (! static::canChooseAnyCompany()) {
            $branchId = static::currentBranchId();
            $branchIds = $branchId ? [$branchId] : (auth()->user()?->accessibleBranchIds() ?? []);
            $query->whereIn('id', $branchIds ?: [0]);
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

                $branchId = static::currentBranchId();
                $inner->whereIn('branch_id', $branchId ? [$branchId] : (auth()->user()?->accessibleBranchIds() ?? [0]));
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

                $branchId = static::currentBranchId();
                $query->whereIn('id', $branchId ? [$branchId] : (auth()->user()?->accessibleBranchIds() ?? [0]));
            });
    }
}
