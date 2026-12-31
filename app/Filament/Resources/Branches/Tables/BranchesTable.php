<?php

namespace App\Filament\Resources\Branches\Tables;

use App\Support\CompanyScope;
use Filament\Actions\BulkActionGroup;
use Illuminate\Database\Eloquent\Builder;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class BranchesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('اسم الفرع')->searchable()->sortable(),
                TextColumn::make('code')->label('رمز الفرع')->searchable()->sortable(),
                TextColumn::make('company.name')->label('المؤسسة / الشركة')->searchable()->sortable(),
                TextColumn::make('phone')->label('الهاتف')->searchable()->toggleable(),
                TextColumn::make('address')->label('العنوان')->limit(40)->toggleable(isToggledHiddenByDefault: true),
                ToggleColumn::make('is_main')
                    ->label('رئيسي')
                    ->disabled(fn ($record): bool => ! auth()->user()?->can('update', $record)),
                ToggleColumn::make('is_active')
                    ->label('نشط')
                    ->disabled(fn ($record): bool => ! auth()->user()?->can('update', $record)),
            ])
            ->filters([
                SelectFilter::make('company_id')
                    ->label('المؤسسة / الشركة')
                    ->relationship('company', 'name', modifyQueryUsing: fn (Builder $query) => CompanyScope::restrict($query))
                    ->searchable()
                    ->preload(),
                SelectFilter::make('is_active')
                    ->label('حالة الفرع')
                    ->options(['1' => 'نشط', '0' => 'غير نشط']),
                TrashedFilter::make(),
            ])
            ->defaultSort('name')
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
