<?php

namespace App\Filament\Resources\Employees\Pages;

use App\Filament\Resources\Employees\EmployeeResource;
use App\Models\Role;
use App\Models\User;
use App\Services\EmployeeIdExpiryNotifier;
use App\Support\CompanyScope;
use Filament\Resources\Pages\CreateRecord;

class CreateEmployee extends CreateRecord
{
    protected static string $resource = EmployeeResource::class;

    protected array $selectedRoleIds = [];

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->selectedRoleIds = $data['role_ids'] ?? [];
        $createUser = (bool) ($data['create_user_account'] ?? false);
        $password = $data['account_password'] ?? null;

        unset($data['role_ids'], $data['create_user_account'], $data['account_password']);

        if ($createUser && blank($data['user_id'] ?? null) && filled($data['email'] ?? null) && filled($password)) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $password,
            ]);

            $data['user_id'] = $user->id;
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        $user = $this->record->user;

        if ($user) {
            $roles = filled($this->selectedRoleIds)
                ? Role::query()
                    ->whereKey($this->selectedRoleIds)
                    ->when(! CompanyScope::canChooseAnyCompany(), fn ($query) => $query->where('name', '!=', 'system-admin'))
                    ->get()
                : ($this->record->jobTitle?->defaultRoles ?? collect())
                    ->when(! CompanyScope::canChooseAnyCompany(), fn ($collection) => $collection->where('name', '!=', 'system-admin'));

            $user->syncRoles($roles);
        }

        app(EmployeeIdExpiryNotifier::class)->notifyForEmployee($this->record);
    }
}
