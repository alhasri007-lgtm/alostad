<?php

namespace App\Filament\Resources\Employees\Pages;

use App\Filament\Resources\Employees\EmployeeResource;
use App\Models\Role;
use App\Services\EmployeeIdExpiryNotifier;
use App\Support\CompanyScope;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditEmployee extends EditRecord
{
    protected static string $resource = EmployeeResource::class;

    protected array $selectedRoleIds = [];

    protected ?int $previousUserId = null;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['role_ids'] = $this->record->user?->roles->pluck('id')->map(fn ($id): string => (string) $id)->all() ?? [];

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $this->previousUserId = $this->record->user_id ? (int) $this->record->user_id : null;
        $this->selectedRoleIds = $data['role_ids'] ?? [];
        unset($data['role_ids']);

        return $data;
    }

    protected function afterSave(): void
    {
        $this->record->unsetRelation('user');
        $user = $this->record->user;

        if ($user) {
            $isDifferentUser = $this->previousUserId !== (int) $user->getKey();
            $preserveSystemAdmin = ! CompanyScope::canChooseAnyCompany() && $user->hasRole('system-admin');

            if (filled($this->selectedRoleIds)) {
                $roles = Role::query()
                    ->whereKey($this->selectedRoleIds)
                    ->when(! CompanyScope::canChooseAnyCompany(), fn ($query) => $query->where('name', '!=', 'system-admin'))
                    ->get();
            } elseif ($isDifferentUser) {
                $roles = ($this->record->jobTitle?->defaultRoles ?? collect())
                    ->when(! CompanyScope::canChooseAnyCompany(), fn ($collection) => $collection->where('name', '!=', 'system-admin'));
            } else {
                $roles = collect();
            }

            if ($preserveSystemAdmin) {
                $systemAdmin = Role::query()->where('name', 'system-admin')->first();
                if ($systemAdmin) {
                    $roles = $roles->push($systemAdmin)->unique('id');
                }
            }

            $user->syncRoles($roles);
        }

        app(EmployeeIdExpiryNotifier::class)->notifyForEmployee($this->record);
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
