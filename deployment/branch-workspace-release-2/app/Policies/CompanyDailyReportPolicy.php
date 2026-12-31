<?php

namespace App\Policies;

use App\Models\CompanyDailyReport;
use App\Models\User;
use App\Support\CompanyScope;

class CompanyDailyReportPolicy
{
    public function viewAny(User $user): bool { return $user->hasAnyRole(['super_admin', 'system-admin']) || (CompanyScope::currentBranchId() !== null && $user->hasEffectivePermission('reports.viewAny')); }
    public function view(User $user, CompanyDailyReport $report): bool { return $user->hasAnyRole(['super_admin', 'system-admin']) || ((int) CompanyScope::currentBranchId() === (int) $report->branch_id && $user->hasEffectivePermission('reports.view')); }
    public function create(User $user): bool { return CompanyScope::currentBranchId() !== null && $user->hasEffectivePermission('reports.create'); }
    public function update(User $user, CompanyDailyReport $report): bool
    {
        if ($report->isApproved()) {
            return false;
        }

        return (int) CompanyScope::currentBranchId() === (int) $report->branch_id
            && $user->hasEffectivePermission('reports.update');
    }

    public function delete(User $user, CompanyDailyReport $report): bool
    {
        return ! $report->isApproved() && $user->hasRole('system-admin');
    }

    public function approve(User $user, CompanyDailyReport $report): bool
    {
        return $user->hasRole('super_admin')
            && $report->status === CompanyDailyReport::STATUS_SUBMITTED
            && ! $report->isApproved();
    }
}
