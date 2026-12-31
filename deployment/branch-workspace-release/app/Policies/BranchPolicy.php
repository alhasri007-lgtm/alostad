<?php

namespace App\Policies;

use App\Models\Branch;
use App\Models\User;

class BranchPolicy
{
    public function viewAny(User $user): bool { return $user->hasAnyRole(['super_admin', 'system-admin']) || ($user->hasBranchRole('branch_manager') && $user->hasEffectivePermission('branches.viewAny')); }
    public function view(User $user, Branch $branch): bool { return $user->hasAnyRole(['super_admin', 'system-admin']) || ((int) \App\Support\CompanyScope::currentBranchId() === (int) $branch->id && $user->hasEffectivePermission('branches.view')); }
    public function create(User $user): bool { return ! $user->hasBranchRole('branch_manager'); }
    public function update(User $user, Branch $branch): bool { return ! $user->hasBranchRole('branch_manager'); }
    public function delete(User $user, Branch $branch): bool { return ! $user->hasBranchRole('branch_manager'); }
}
