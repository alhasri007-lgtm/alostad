<?php

namespace App\Filament\Resources\Companies\RelationManagers;

use App\Models\Branch;
use Filament\Actions\BulkActionGroup;
use Illuminate\Validation\Rule;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\Textarea;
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

class BranchesRelationManager extends RelationManager
{
    protected static string $relationship = 'branches';

    protected static ?string $title = 'الفروع';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label('اسم الفرع')->required()->maxLength(255),
                TextInput::make('code')
                    ->label('رمز الفرع')
                    ->required()
                    ->maxLength(100)
                    ->rule(fn (?Branch $record) => Rule::unique('branches', 'code')
                        ->where('company_id', $this->ownerRecord->getKey())
                        ->ignore($record?->getKey())),
                TextInput::make('phone')->label('رقم الهاتف')->tel()->maxLength(255),
                Textarea::make('address')->label('العنوان')->rows(3),
                Toggle::make('is_main')->label('الفرع الرئيسي')->default(false),
                Toggle::make('is_active')->label('نشط')->default(true),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('name')->label('اسم الفرع')->searchable()->sortable(),
                TextColumn::make('code')->label('رمز الفرع')->searchable(),
                TextColumn::make('phone')->label('الهاتف')->toggleable(),
                ToggleColumn::make('is_main')
                    ->label('رئيسي')
                    ->disabled(fn ($record): bool => ! auth()->user()?->can('update', $record)),
                ToggleColumn::make('is_active')
                    ->label('نشط')
                    ->disabled(fn ($record): bool => ! auth()->user()?->can('update', $record)),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->headerActions([
                CreateAction::make()->label('إضافة فرع'),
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
