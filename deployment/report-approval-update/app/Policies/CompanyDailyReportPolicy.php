<?php

namespace App\Policies;

use App\Models\CompanyDailyReport;
use App\Models\User;

class CompanyDailyReportPolicy
{
    public function viewAny(User $user): bool { return $user->hasAnyRole(['branch_manager', 'super_admin', 'system-admin']); }
    public function view(User $user, CompanyDailyReport $report): bool { return $user->hasAnyRole(['super_admin', 'system-admin']) || ($user->hasRole('branch_manager') && (int) $user->branch_id === (int) $report->branch_id); }
    public function create(User $user): bool { return $user->hasRole('branch_manager') || $user->hasAnyRole(['super_admin', 'system-admin']); }
    public function update(User $user, CompanyDailyReport $report): bool
    {
        if ($report->isApproved()) {
            return false;
        }

        return $user->hasAnyRole(['super_admin', 'system-admin'])
            || ($user->hasRole('branch_manager') && (int) $user->branch_id === (int) $report->branch_id);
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
