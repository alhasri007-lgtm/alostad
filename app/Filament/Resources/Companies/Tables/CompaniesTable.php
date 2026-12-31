<?php

namespace App\Filament\Resources\Companies\Tables;

use App\Filament\Resources\Companies\CompanyResource;
use App\Models\Company;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class CompaniesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('logo')->label('الشعار')->disk('public')->circular()->toggleable(),
                TextColumn::make('name')->label('الاسم التجاري')->searchable()->sortable(),
                TextColumn::make('legal_name')->label('الاسم القانوني')->searchable()->toggleable(),
                TextColumn::make('tax_number')->label('الرقم الضريبي')->searchable()->toggleable(),
                TextColumn::make('commercial_register')->label('السجل التجاري')->searchable()->toggleable(),
                TextColumn::make('currency')->label('العملة')->sortable(),
                TextColumn::make('phone')->label('الهاتف')->searchable()->toggleable(),
                TextColumn::make('email')->label('البريد الإلكتروني')->searchable()->toggleable(),
                ToggleColumn::make('is_active')
                    ->label('نشطة')
                    ->disabled(fn ($record): bool => ! auth()->user()?->can('update', $record)),
                TextColumn::make('created_at')->label('تاريخ الإنشاء')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('is_active')
                    ->label('حالة المؤسسة')
                    ->options(['1' => 'نشطة', '0' => 'غير نشطة']),
                TrashedFilter::make(),
            ])
            ->defaultSort('name')
            ->recordUrl(fn (Company $record): string => CompanyResource::getUrl('view', ['record' => $record]))
            ->recordActions([
                ViewAction::make()->label('فتح المؤسسة'),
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
