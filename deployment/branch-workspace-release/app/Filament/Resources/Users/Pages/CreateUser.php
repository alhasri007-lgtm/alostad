<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\BranchUser;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function afterCreate(): void
    {
        if ($this->record->branch_id) {
            BranchUser::query()->firstOrCreate(
                ['user_id' => $this->record->getKey(), 'branch_id' => $this->record->branch_id],
                ['is_default' => true],
            );
        }
    }
}
