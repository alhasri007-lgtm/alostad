<?php

namespace App\Filament\Resources\Users\RelationManagers;

use App\Models\Branch;
use App\Models\BranchUser;
use App\Support\CompanyScope;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;

class BranchAssignmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'branchAssignments';

    protected static ?string $title = 'الفروع والأدوار المسندة';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('branch_id')
                ->label('الفرع')
                ->options(fn (): array => $this->branchOptions())
                ->searchable()
                ->required()
                ->rule(fn (?BranchUser $record) => Rule::unique('branch_users', 'branch_id')
                    ->where('user_id', $this->ownerRecord->getKey())
                    ->ignore($record?->getKey())),
            CheckboxList::make('roles')
                ->label('أدوار المستخدم في هذا الفرع')
                ->relationship(
                    name: 'roles',
                    titleAttribute: 'label',
                    modifyQueryUsing: fn (Builder $query): Builder => $query->whereNotIn('name', ['system-admin', 'super_admin']),
                )
                ->searchable()
                ->bulkToggleable()
                ->columns(2),
            Toggle::make('is_default')->label('الفرع الافتراضي')->default(false),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('branch.name')
            ->columns([
                TextColumn::make('branch.name')->label('الفرع')->sortable(),
                TextColumn::make('roles.label')
                    ->label('الأدوار')
                    ->state(fn ($record): string => $record->roles->pluck('label')->join('، ') ?: 'بدون دور')
                    ->wrap(),
                IconColumn::make('is_default')->label('الافتراضي')->boolean(),
            ])
            ->headerActions([CreateAction::make()->label('إسناد فرع')])
            ->recordActions([
                EditAction::make()->label('تعديل الإسناد'),
                DeleteAction::make()->label('إزالة الفرع'),
            ]);
    }

    /** @return array<int|string, string> */
    private function branchOptions(): array
    {
        $query = Branch::query()->orderBy('name');

        if (! CompanyScope::canChooseAnyCompany()) {
            $query
                ->where('company_id', CompanyScope::currentCompanyId() ?? 0)
                ->whereIn('id', auth()->user()?->accessibleBranchIds() ?: [0]);
        }

        return $query->pluck('name', 'id')->all();
    }
}
