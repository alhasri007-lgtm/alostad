<?php

namespace App\Filament\Resources\JobTitles;

use App\Filament\Resources\JobTitles\Pages\CreateJobTitle;
use App\Filament\Resources\JobTitles\Pages\EditJobTitle;
use App\Filament\Resources\JobTitles\Pages\ListJobTitles;
use App\Filament\Resources\JobTitles\Schemas\JobTitleForm;
use App\Filament\Resources\JobTitles\Tables\JobTitlesTable;
use App\Filament\Resources\Concerns\HasModulePermissions;
use App\Models\JobTitle;
use App\Support\CompanyScope;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class JobTitleResource extends Resource
{
    use HasModulePermissions;

    protected static function permissionPrefix(): string
    {
        return 'job_titles';
    }

    protected static ?string $model = JobTitle::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;

    protected static ?string $navigationLabel = 'المسميات الوظيفية';

    protected static ?string $modelLabel = 'مسمى وظيفي';

    protected static ?string $pluralModelLabel = 'المسميات الوظيفية';

    protected static string|\UnitEnum|null $navigationGroup = 'إدارة العاملين';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return JobTitleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return JobTitlesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function canEdit(Model $record): bool
    {
        if ($record->company_id === null && ! CompanyScope::canChooseAnyCompany()) {
            return false;
        }

        return static::hasModulePermission('update');
    }

    public static function canDelete(Model $record): bool
    {
        if ($record->company_id === null && ! CompanyScope::canChooseAnyCompany()) {
            return false;
        }

        return static::hasModulePermission('delete');
    }

    public static function canForceDelete(Model $record): bool
    {
        return static::canDelete($record);
    }

    public static function canRestore(Model $record): bool
    {
        return static::canDelete($record);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListJobTitles::route('/'),
            'create' => CreateJobTitle::route('/create'),
            'edit' => EditJobTitle::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return static::scopeToCurrentCompany(parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]));
    }
}
