<?php

namespace App\Providers;

use App\Models\Branch;
use App\Models\BranchRequest;
use App\Models\Company;
use App\Models\CompanyDailyReport;
use App\Models\CompanyDocument;
use App\Models\Employee;
use App\Models\JobTitle;
use App\Models\Role;
use App\Models\User;
use App\Models\Warehouse;
use App\Policies\BranchPolicy;
use App\Policies\BranchRequestPolicy;
use App\Policies\CompanyDailyReportPolicy;
use App\Support\CompanyScope;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Branch::class, BranchPolicy::class);
        Gate::policy(BranchRequest::class, BranchRequestPolicy::class);
        Gate::policy(CompanyDailyReport::class, CompanyDailyReportPolicy::class);
        $modules = [
            Company::class => 'companies',
            CompanyDocument::class => 'documents',
            CompanyDailyReport::class => 'companies',
            Branch::class => 'branches',
            Warehouse::class => 'warehouses',
            Employee::class => 'employees',
            JobTitle::class => 'job_titles',
            Role::class => 'roles',
            User::class => 'users',
        ];

        Gate::before(function (User $user, string $ability, array $arguments) use ($modules): ?bool {
            $subject = $arguments[0] ?? null;
            $model = is_string($subject) ? $subject : (is_object($subject) ? $subject::class : null);
            $module = $model ? ($modules[$model] ?? null) : null;

            if ($subject instanceof CompanyDailyReport || $model === CompanyDailyReport::class) {
                $module = 'reports';
            }

            if ($subject instanceof CompanyDailyReport) {
                if ($ability === 'approve') {
                    return $user->hasRole('super_admin')
                        && $subject->status === CompanyDailyReport::STATUS_SUBMITTED
                        && ! $subject->isApproved();
                }

                if ($subject->isApproved()
                    && in_array($ability, ['update', 'delete', 'forceDelete', 'restore'], true)) {
                    return false;
                }
            }

            if (! $module) {
                return null;
            }

            if ($user->hasRole('system-admin')) {
                return true;
            }

            if ($user->hasRole('super_admin')) {
                $generalManagerAbilities = [
                    'companies' => ['viewAny', 'view'],
                    'documents' => ['viewAny', 'view'],
                    'branches' => ['viewAny', 'view', 'create', 'update'],
                    'warehouses' => ['viewAny', 'view'],
                    'employees' => ['viewAny', 'view'],
                    'requests' => ['viewAny', 'view', 'create', 'update'],
                    'reports' => ['viewAny', 'view'],
                ];

                return in_array($ability, $generalManagerAbilities[$module] ?? [], true);
            }

            if (app()->isLocal() && ! $user->roles()->exists()) {
                return true;
            }

            if ($user->hasBranchRole('branch_manager')
                && in_array($module, ['branches', 'companies', 'users', 'roles', 'job_titles'], true)
                && ! ($subject instanceof CompanyDailyReport || $model === CompanyDailyReport::class)) {
                return $module === 'branches' && in_array($ability, ['view', 'viewAny'], true);
            }

            if ($user->hasBranchRole('branch_manager')
                && in_array($module, ['warehouses', 'employees'], true)
                && ! in_array($ability, ['view', 'viewAny'], true)) {
                return false;
            }

            if (! $user->hasEffectivePermission("{$module}.{$ability}")) {
                return false;
            }

            if (CompanyScope::isBranchScoped() && in_array($module, ['companies', 'job_titles', 'roles'], true)) {
                return false;
            }

            if (CompanyScope::isBranchScoped()
                && $module === 'branches'
                && in_array($ability, ['create', 'delete', 'deleteAny', 'forceDelete', 'forceDeleteAny', 'restore', 'restoreAny'], true)) {
                return false;
            }

            if ($module === 'roles') {
                if (in_array($ability, ['create', 'update', 'delete', 'forceDelete', 'restore'], true)) {
                    return false;
                }

                if ($subject instanceof Role && $subject->name === 'system-admin') {
                    return false;
                }

                return true;
            }

            if ($model === Company::class && $ability === 'create') {
                return false;
            }

            if (! is_object($subject)) {
                return true;
            }

            $companyId = CompanyScope::currentCompanyId();

            if (! $companyId) {
                return false;
            }

            $branchId = CompanyScope::currentBranchId() ?? $user->branch_id;

            return match (true) {
                $subject instanceof Company => ! CompanyScope::isBranchScoped() && (int) $subject->getKey() === (int) $companyId,
                $subject instanceof JobTitle => in_array($ability, ['view', 'viewAny'], true)
                    ? ($subject->company_id === null || (int) $subject->company_id === (int) $companyId)
                    : (int) $subject->company_id === (int) $companyId,
                $subject instanceof User => ! $subject->hasRole('system-admin')
                    && (int) $subject->employee?->company_id === (int) $companyId
                    && (! CompanyScope::isBranchScoped() || (int) $subject->employee?->branch_id === (int) $branchId),
                $subject instanceof CompanyDocument => (int) $subject->company_id === (int) $companyId,
                $subject instanceof CompanyDailyReport => (int) $subject->company_id === (int) $companyId
                    && (! $user->hasBranchRole('branch_manager') || (int) $subject->branch_id === (int) $branchId),
                $subject instanceof Branch => (int) $subject->company_id === (int) $companyId
                    && (! CompanyScope::isBranchScoped() || (int) $subject->getKey() === (int) $branchId),
                $subject instanceof Warehouse => (int) $subject->company_id === (int) $companyId
                    && (! CompanyScope::isBranchScoped() || $subject->branches()->whereKey($branchId)->exists()),
                $subject instanceof Employee => (int) $subject->company_id === (int) $companyId
                    && (! CompanyScope::isBranchScoped() || (int) $subject->branch_id === (int) $branchId),
                default => CompanyScope::canChooseAnyCompany(),
            };
        });
    }
}
