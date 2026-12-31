<?php

namespace App\Filament\Resources\Roles\Schemas;

use App\Models\Permission;
use App\Models\Role;
use App\Support\CompanyScope;
use Database\Seeders\PermissionCatalogSeeder;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class RoleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('بيانات الدور')
                ->columns(2)
                ->schema([
                    TextInput::make('label')
                        ->label('اسم الدور')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('name')
                        ->label('المعرف البرمجي')
                        ->helperText('مثال: branch-manager أو cashier')
                        ->required()
                        ->alphaDash()
                        ->maxLength(100)
                        ->disabled(fn (?Role $record): bool => $record?->name === 'system-admin')
                        ->unique(ignoreRecord: true),
                    Textarea::make('description')
                        ->label('الوصف')
                        ->rows(3)
                        ->columnSpanFull(),
                    Hidden::make('guard_name')->default('web'),
                    CheckboxList::make('users')
                        ->label('المستخدمون المعيّن لهم هذا الدور')
                        ->relationship(
                            name: 'users',
                            titleAttribute: 'name',
                            modifyQueryUsing: fn (Builder $query): Builder => CompanyScope::restrictUsers($query),
                        )
                        ->searchable()
                        ->bulkToggleable()
                        ->columns(2)
                        ->visible(fn (?Role $record): bool => in_array($record?->name, ['system-admin', 'super_admin'], true))
                        ->columnSpanFull(),
                ]),
            Section::make('صلاحيات الدور')
                ->schema([
                    CheckboxList::make('permissions')
                        ->label('الصلاحيات')
                        ->relationship(
                            name: 'permissions',
                            titleAttribute: 'label',
                            modifyQueryUsing: fn (Builder $query): Builder => $query->orderBy('module')->orderBy('id'),
                        )
                        ->getOptionDescriptionFromRecordUsing(
                            fn (Permission $record): string => PermissionCatalogSeeder::MODULES[$record->module] ?? $record->module,
                        )
                        ->searchable()
                        ->bulkToggleable()
                        ->columns(2)
                        ->required(),
                ]),
        ]);
    }
}
