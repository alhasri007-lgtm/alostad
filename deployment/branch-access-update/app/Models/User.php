<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'branch_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function employee(): HasOne
    {
        return $this->hasOne(Employee::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function branchAssignments(): HasMany
    {
        return $this->hasMany(BranchUser::class);
    }

    /** @return array<int, int> */
    public function accessibleBranchIds(): array
    {
        return $this->branchAssignments()->whereHas('branch')->pluck('branch_id')->map(fn ($id): int => (int) $id)->all();
    }

    public function hasBranchRole(string|array $roles, ?int $branchId = null): bool
    {
        $branchId ??= \App\Support\CompanyScope::currentBranchId();

        if (! $branchId) {
            return false;
        }

        $names = (array) $roles;

        return $this->branchAssignments()
            ->where('branch_id', $branchId)
            ->whereHas('roles', fn ($query) => $query->whereIn('name', $names))
            ->exists();
    }

    public function hasEffectivePermission(string $permission, ?int $branchId = null): bool
    {
        if ($this->hasAnyRole(['system-admin', 'super_admin'])) {
            return true;
        }

        $branchId ??= \App\Support\CompanyScope::currentBranchId();

        return $branchId !== null && $this->branchAssignments()
            ->where('branch_id', $branchId)
            ->whereHas('roles.permissions', fn ($query) => $query->where('name', $permission))
            ->exists();
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $panel->getId() === 'admin'
            && (app()->isLocal()
                || $this->hasAnyRole(['system-admin', 'super_admin'])
                || $this->branchAssignments()->whereHas('roles')->exists());
    }
}
