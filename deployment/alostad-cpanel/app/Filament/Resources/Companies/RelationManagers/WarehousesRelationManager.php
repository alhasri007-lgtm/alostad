<?php

namespace App\Filament\Resources\Companies\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use App\Models\Branch;
use App\Models\Warehouse;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Validation\Rule;

class WarehousesRelationManager extends RelationManager
{
    protected static string $relationship = 'warehouses';

    protected static ?string $title = 'المستودعات';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label('اسم المستودع')->required()->maxLength(255),
                TextInput::make('code')
                    ->label('رمز المستودع')
                    ->required()
                    ->maxLength(100)
                    ->rule(fn (?Warehouse $record) => Rule::unique('warehouses', 'code')
                        ->where('company_id', $this->ownerRecord->getKey())
                        ->ignore($record?->getKey())),
                Select::make('branch_id')
                    ->label('الفرع')
                    ->options(fn (): array => Branch::query()
                        ->where('company_id', $this->ownerRecord->getKey())
                        ->orderBy('name')
                        ->pluck('name', 'id')
                        ->all())
                    ->searchable()
                    ->preload()
                    ->nullable()
                    ->rule(fn () => Rule::exists('branches', 'id')->where(
                        fn (QueryBuilder $query) => $query->where('company_id', $this->ownerRecord->getKey())->whereNull('deleted_at'),
                    )),
                TextInput::make('location')->label('الموقع')->maxLength(255),
                Toggle::make('is_active')->label('نشط')->default(true),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('name')->label('اسم المستودع')->searchable()->sortable(),
                TextColumn::make('code')->label('رمز المستودع')->searchable(),
                TextColumn::make('branch.name')->label('الفرع')->placeholder('غير مرتبط بفرع'),
                TextColumn::make('location')->label('الموقع')->toggleable(),
                ToggleColumn::make('is_active')
                    ->label('نشط')
                    ->disabled(fn ($record): bool => ! auth()->user()?->can('update', $record)),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->headerActions([
                CreateAction::make()->label('إضافة مستودع'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
                ForceDeleteAction::make(),
                RestoreAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ])
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->withoutGlobalScopes([
                    SoftDeletingScope::class,
                ]));
    }
}
