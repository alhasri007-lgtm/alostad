<?php

namespace App\Filament\Resources\Employees\Tables;

use App\Support\CompanyScope;
use Filament\Actions\BulkActionGroup;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class EmployeesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('employee_number')->label('الرقم الوظيفي')->searchable()->sortable(),
                TextColumn::make('name')->label('اسم الموظف')->searchable()->sortable(),
                TextColumn::make('company.name')->label('المؤسسة')->searchable()->sortable(),
                TextColumn::make('branches.name')->label('الفروع')->badge()->separator('، ')->placeholder('—'),
                TextColumn::make('warehouses.name')->label('المستودعات')->badge()->separator('، ')->placeholder('—'),
                TextColumn::make('jobTitle.name')->label('المسمى الوظيفي')->searchable()->sortable(),
                TextColumn::make('user.name')->label('حساب الدخول')->placeholder('بدون حساب')->toggleable(),
                TextColumn::make('phone')->label('الهاتف')->searchable()->toggleable(),
                TextColumn::make('hire_date')->label('تاريخ التعيين')->date()->sortable()->toggleable(),
                TextColumn::make('id_expiry_date')
                    ->label('تاريخ انتهاء الهوية')
                    ->date()
                    ->sortable()
                    ->toggleable()
                    ->placeholder('غير محدد')
                    ->badge()
                    ->color(function (mixed $state): ?string {
                        if (blank($state)) {
                            return null;
                        }

                        $date = Carbon::parse($state)->startOfDay();
                        $today = today();

                        if ($date->lt($today)) {
                            return 'danger';
                        }

                        if ($date->lte($today->copy()->addDays(30))) {
                            return 'warning';
                        }

                        return 'success';
                    }),
                ToggleColumn::make('is_active')
                    ->label('على رأس العمل')
                    ->disabled(fn ($record): bool => ! auth()->user()?->can('update', $record)),
            ])
            ->filters([
                SelectFilter::make('company_id')->label('المؤسسة')->relationship('company', 'name', modifyQueryUsing: fn (Builder $query) => CompanyScope::restrict($query))->searchable()->preload(),
                SelectFilter::make('branch_id')->label('الفرع')->relationship('branch', 'name', modifyQueryUsing: fn (Builder $query) => CompanyScope::restrictByCompanyId($query))->searchable()->preload(),
                SelectFilter::make('job_title_id')->label('المسمى الوظيفي')->relationship('jobTitle', 'name', modifyQueryUsing: fn (Builder $query) => CompanyScope::restrictJobTitles($query))->searchable()->preload(),
                SelectFilter::make('is_active')->label('الحالة')->options(['1' => 'على رأس العمل', '0' => 'غير نشط']),
                SelectFilter::make('id_expiry_status')
                    ->label('حالة الهوية')
                    ->options([
                        'expired' => 'منتهية',
                        'expiring_soon' => 'تنتهي خلال 30 يوماً',
                        'valid' => 'سارية',
                        'missing' => 'غير محددة',
                    ])
                    ->query(fn (Builder $query, array $data): Builder => match ($data['value'] ?? null) {
                        'expired' => $query->whereDate('id_expiry_date', '<', today()),
                        'expiring_soon' => $query->whereBetween('id_expiry_date', [today(), today()->addDays(30)]),
                        'valid' => $query->whereDate('id_expiry_date', '>', today()->addDays(30)),
                        'missing' => $query->whereNull('id_expiry_date'),
                        default => $query,
                    }),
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
            ->defaultSort('employee_number');
    }
}
