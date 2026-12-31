<?php

namespace App\Filament\Widgets;

use App\Models\Branch;
use App\Models\Company;
use App\Models\CompanyDailyReport;
use App\Models\BranchRequest;
use App\Models\Employee;
use App\Models\Warehouse;
use App\Support\CompanyScope;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Builder;

class DashboardStatsWidget extends StatsOverviewWidget
{
    private const SUBMITTED_REPORT_STATUS = 'submitted';

    public static function canView(): bool
    {
        return CompanyScope::currentBranchId() !== null || CompanyScope::canChooseAnyCompany();
    }

    protected function getStats(): array
    {
        $user = auth()->user();

        if (! $user) {
            return [];
        }

        $stats = [];

        if ($this->canViewModule('companies')) {
            $stats[] = Stat::make('المؤسسات والشركات', $this->scope(Company::query(), 'companies')->count());
        }

        if ($this->canViewModule('branches')) {
            $stats[] = Stat::make('الفروع', $this->scope(Branch::query(), 'branches')->count());
        }

        if ($this->canViewModule('warehouses')) {
            $stats[] = Stat::make('المستودعات', $this->scope(Warehouse::query(), 'warehouses')->count());
        }

        if ($this->canViewModule('employees')) {
            $stats[] = Stat::make('العاملون النشطون', $this->scope(Employee::query(), 'employees')->where('is_active', true)->count());
        }

        if ($this->canViewModule('reports')) {
            $stats[] = Stat::make(
                'تقارير بانتظار الاعتماد',
                $this->scope(CompanyDailyReport::query(), 'reports')
                    ->whereNotNull('branch_id')
                    ->where('status', self::SUBMITTED_REPORT_STATUS)
                    ->count(),
            )->color('warning');
        }

        if ($this->canViewModule('requests')) {
            $stats[] = Stat::make(
                'طلبات مفتوحة',
                $this->scope(BranchRequest::query(), 'requests')
                    ->where('status', BranchRequest::STATUS_OPEN)
                    ->count(),
            )->color('primary');
        }

        return $stats;
    }

    private function canViewModule(string $module): bool
    {
        $user = auth()->user();

        if ($user?->hasRole('system-admin')) {
            return true;
        }

        if ($user?->hasRole('super_admin')) {
            return in_array($module, ['companies', 'branches', 'warehouses', 'employees', 'requests', 'reports'], true);
        }

        return (bool) $user?->hasEffectivePermission("{$module}.viewAny");
    }

    private function scope(Builder $query, string $module): Builder
    {
        if (CompanyScope::canChooseAnyCompany()) {
            $branchId = CompanyScope::currentBranchId();
            if ($branchId && in_array($module, ['branches', 'warehouses', 'employees', 'reports', 'requests'], true)) {
                if ($module === 'branches') return $query->whereKey($branchId);
                if ($module === 'warehouses') return $query->whereHas('branches', fn (Builder $branches): Builder => $branches->whereKey($branchId));
                return $query->where('branch_id', $branchId);
            }

            return $query;
        }

        $companyId = CompanyScope::currentCompanyId();

        if (! $companyId) {
            return $query->whereRaw('1 = 0');
        }

        if ($module === 'companies') {
            return $query->whereKey($companyId);
        }

        if ($module === 'requests') {
            return $query->where('branch_id', CompanyScope::currentBranchId() ?? 0);
        }

        $query->where('company_id', $companyId);

        if (CompanyScope::isBranchScoped()) {
            if ($module === 'branches') {
                $query->whereKey(CompanyScope::currentBranchId());
            } elseif ($module === 'warehouses') {
                $query->whereHas('branches', fn (Builder $branches): Builder => $branches->whereKey(CompanyScope::currentBranchId()));
            } elseif (in_array($module, ['employees', 'reports'], true)) {
                $query->where('branch_id', CompanyScope::currentBranchId());
            }
        }

        return $query;
    }
}
