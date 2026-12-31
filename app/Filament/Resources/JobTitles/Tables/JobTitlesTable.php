<?php

namespace App\Filament\Resources\JobTitles\Tables;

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

class JobTitlesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('المسمى الوظيفي')->searchable()->sortable(),
                TextColumn::make('code')->label('الرمز')->searchable(),
                TextColumn::make('company.name')->label('المؤسسة')->searchable()->sortable()->placeholder('مشترك'),
                TextColumn::make('default_roles_count')->label('الأدوار الافتراضية')->counts('defaultRoles')->sortable(),
                ToggleColumn::make('is_active')
                    ->label('نشط')
                    ->disabled(fn ($record): bool => ! auth()->user()?->can('update', $record)),
            ])
            ->filters([
                SelectFilter::make('company_id')->label('المؤسسة')->relationship('company', 'name', modifyQueryUsing: fn (Builder $query) => CompanyScope::restrict($query))->searchable()->preload(),
                SelectFilter::make('is_active')->label('الحالة')->options(['1' => 'نشط', '0' => 'غير نشط']),
                TrashedFilter::make(),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ])
            ->defaultSort('name');
    }
}
