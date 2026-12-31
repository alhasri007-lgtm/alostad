<?php

namespace App\Policies;

use App\Models\BranchRequest;
use App\Models\User;
use App\Support\CompanyScope;

class BranchRequestPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'system-admin'])
            || (CompanyScope::currentBranchId() !== null && $user->hasEffectivePermission('requests.viewAny'));
    }

    public function view(User $user, BranchRequest $request): bool
    {
        if ($user->hasAnyRole(['super_admin', 'system-admin'])) {
            return true;
        }

        return (int) CompanyScope::currentBranchId() === (int) $request->branch_id
            && in_array((int) $user->getKey(), [(int) $request->created_by, (int) $request->assigned_to], true);
    }

    public function create(User $user): bool
    {
        return CompanyScope::currentBranchId() !== null && $user->hasEffectivePermission('requests.create');
    }

    public function update(User $user, BranchRequest $request): bool
    {
        return false;
    }

    public function delete(User $user, BranchRequest $request): bool
    {
        return false;
    }

    public function reply(User $user, BranchRequest $request): bool
    {
        return $request->status === BranchRequest::STATUS_OPEN
            && (int) $request->branch_id === (int) CompanyScope::currentBranchId()
            && (
                $user->hasRole('super_admin')
                || (int) $request->created_by === (int) $user->getKey()
                || (int) $request->assigned_to === (int) $user->getKey()
            );
    }

    public function close(User $user, BranchRequest $request): bool
    {
        return $user->hasRole('super_admin')
            && (int) $request->branch_id === (int) CompanyScope::currentBranchId()
            && $request->status === BranchRequest::STATUS_OPEN;
    }
}
