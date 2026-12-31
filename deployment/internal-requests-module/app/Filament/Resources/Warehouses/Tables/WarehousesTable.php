<?php

namespace App\Filament\Resources\Warehouses\Tables;

use App\Support\CompanyScope;
use App\Models\Warehouse;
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

class WarehousesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('اسم المستودع')->searchable()->sortable(),
                TextColumn::make('code')->label('رمز المستودع')->searchable()->sortable(),
                TextColumn::make('company.name')->label('المؤسسة / الشركة')->searchable()->sortable(),
                TextColumn::make('branch_names')
                    ->label('الفروع التي يخدمها')
                    ->state(fn (Warehouse $record): string => $record->branches->pluck('name')->join('، ') ?: '—')
                    ->wrap(),
                TextColumn::make('location')->label('الموقع')->searchable()->toggleable(),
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
                    ->label('حالة المستودع')
                    ->options(['1' => 'نشط', '0' => 'غير نشط']),
                TrashedFilter::make(),
            ])
            ->defaultSort('name')
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with('branches'))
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
