<?php

namespace App\Policies;

use App\Models\Branch;
use App\Models\User;

class BranchPolicy
{
    public function viewAny(User $user): bool { return $user->hasRole('branch_manager') || $user->hasAnyRole(['super_admin', 'system-admin']); }
    public function view(User $user, Branch $branch): bool { return $user->hasAnyRole(['super_admin', 'system-admin']) || ($user->hasRole('branch_manager') && (int) $user->branch_id === (int) $branch->id); }
    public function create(User $user): bool { return ! $user->hasRole('branch_manager'); }
    public function update(User $user, Branch $branch): bool { return ! $user->hasRole('branch_manager'); }
    public function delete(User $user, Branch $branch): bool { return ! $user->hasRole('branch_manager'); }
}
