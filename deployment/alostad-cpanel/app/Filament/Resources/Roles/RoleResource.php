<?php

namespace App\Filament\Resources\Roles;

use App\Filament\Resources\Roles\Pages\CreateRole;
use App\Filament\Resources\Roles\Pages\EditRole;
use App\Filament\Resources\Roles\Pages\ListRoles;
use App\Filament\Resources\Roles\Schemas\RoleForm;
use App\Filament\Resources\Roles\Tables\RolesTable;
use App\Filament\Resources\Concerns\HasModulePermissions;
use App\Models\Role;
use App\Support\CompanyScope;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class RoleResource extends Resource
{
    use HasModulePermissions;

    protected static function permissionPrefix(): string
    {
        return 'roles';
    }

    protected static ?string $model = Role::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLockClosed;

    protected static ?string $navigationLabel = 'الأدوار والصلاحيات';

    protected static ?string $modelLabel = 'دور صلاحية';

    protected static ?string $pluralModelLabel = 'الأدوار والصلاحيات';

    protected static string|\UnitEnum|null $navigationGroup = 'إدارة العاملين';

    protected static ?string $recordTitleAttribute = 'label';

    public static function form(Schema $schema): Schema
    {
        return RoleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RolesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        return CompanyScope::canChooseAnyCompany()
            ? $query
            : $query->where('name', '!=', 'system-admin');
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        $query = parent::getRecordRouteBindingEloquentQuery();

        return CompanyScope::canChooseAnyCompany()
            ? $query
            : $query->where('name', '!=', 'system-admin');
    }

    public static function canCreate(): bool
    {
        return CompanyScope::canChooseAnyCompany() && static::hasModulePermission('create');
    }

    public static function canEdit(Model $record): bool
    {
        return CompanyScope::canChooseAnyCompany() && static::hasModulePermission('update');
    }

    public static function canDelete(Model $record): bool
    {
        return CompanyScope::canChooseAnyCompany()
            && $record->name !== 'system-admin'
            && static::hasModulePermission('delete');
    }

    public static function canDeleteAny(): bool
    {
        return CompanyScope::canChooseAnyCompany() && static::hasModulePermission('delete');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRoles::route('/'),
            'create' => CreateRole::route('/create'),
            'edit' => EditRole::route('/{record}/edit'),
        ];
    }

}
