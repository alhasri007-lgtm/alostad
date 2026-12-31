<?php

namespace App\Policies;

use App\Models\CompanyRequest;
use App\Models\User;

class CompanyRequestPolicy
{
    public function viewAny(User $user): bool { return $user->hasAnyRole(['branch_manager', 'super_admin', 'system-admin']); }
    public function view(User $user, CompanyRequest $request): bool { return $user->hasAnyRole(['super_admin', 'system-admin']) || ($user->hasRole('branch_manager') && (int) $user->branch_id === (int) $request->branch_id); }
    public function create(User $user): bool { return $user->hasRole('branch_manager') || $user->hasAnyRole(['super_admin', 'system-admin']); }
    public function update(User $user, CompanyRequest $request): bool { return $user->hasAnyRole(['super_admin', 'system-admin']) || ($user->hasRole('branch_manager') && (int) $user->branch_id === (int) $request->branch_id); }
    public function delete(User $user, CompanyRequest $request): bool { return ! $user->hasRole('branch_manager'); }
}
