<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Support\CompanyScope;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('بيانات الحساب')->columns(2)->schema([
                TextInput::make('name')->label('الاسم')->required()->maxLength(255),
                TextInput::make('email')->label('البريد الإلكتروني')->email()->required()->unique(ignoreRecord: true)->maxLength(255),
                TextInput::make('password')->label('كلمة المرور')->password()->revealable()
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->dehydrated(fn (?string $state): bool => filled($state))->minLength(8)->maxLength(255),
                Select::make('branch_id')->label('الفرع المسند إليه')->relationship(
                    'branch',
                    'name',
                    modifyQueryUsing: fn (Builder $query): Builder => CompanyScope::canChooseAnyCompany()
                        ? $query
                        : $query->whereIn('id', auth()->user()?->accessibleBranchIds() ?: [0]),
                )->searchable()->preload()->nullable(),
            ]),
            Section::make('الأدوار والصلاحيات')->schema([
                CheckboxList::make('roles')->label('الأدوار')->relationship(
                    name: 'roles', titleAttribute: 'label',
                    modifyQueryUsing: fn (Builder $query): Builder => CompanyScope::canChooseAnyCompany()
                        ? $query->orderBy('label')
                        : $query->where('name', '!=', 'system-admin')->orderBy('label'),
                )->searchable()->bulkToggleable()->columns(2),
            ]),
        ]);
    }
}
