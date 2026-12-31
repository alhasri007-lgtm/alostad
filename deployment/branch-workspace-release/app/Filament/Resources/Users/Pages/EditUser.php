<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use App\Models\BranchUser;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->hidden(fn (User $record): bool => $record->is(auth()->user())),
        ];
    }

    protected function afterSave(): void
    {
        if (! $this->record->branch_id) {
            return;
        }

        $this->record->branchAssignments()->update(['is_default' => false]);
        BranchUser::query()->updateOrCreate(
            ['user_id' => $this->record->getKey(), 'branch_id' => $this->record->branch_id],
            ['is_default' => true],
        );
    }
}
