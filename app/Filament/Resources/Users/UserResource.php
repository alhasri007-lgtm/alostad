<?php

namespace App\Filament\Resources\Users;

use App\Filament\Resources\Concerns\HasModulePermissions;
use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Filament\Resources\Users\RelationManagers\BranchAssignmentsRelationManager;
use App\Filament\Resources\Users\Schemas\UserForm;
use App\Filament\Resources\Users\Tables\UsersTable;
use App\Models\User;
use App\Support\CompanyScope;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class UserResource extends Resource
{
    use HasModulePermissions;

    protected static function permissionPrefix(): string
    {
        return 'users';
    }

    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?string $navigationLabel = 'المستخدمون';

    protected static ?string $modelLabel = 'مستخدم';

    protected static ?string $pluralModelLabel = 'المستخدمون';

    protected static string|\UnitEnum|null $navigationGroup = 'إدارة العاملين';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return UserForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UsersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            BranchAssignmentsRelationManager::class,
        ];
    }

    public static function canEdit(Model $record): bool
    {
        if ($record instanceof User && $record->hasAnyRole(['system-admin', 'super_admin']) && ! CompanyScope::canChooseAnyCompany()) {
            return false;
        }

        return static::hasModulePermission('update');
    }

    public static function canDelete(Model $record): bool
    {
        if ($record instanceof User && $record->hasAnyRole(['system-admin', 'super_admin']) && ! CompanyScope::canChooseAnyCompany()) {
            return false;
        }

        return static::hasModulePermission('delete');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }
}
