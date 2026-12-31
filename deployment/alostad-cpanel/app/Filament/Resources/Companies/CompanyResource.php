<?php

namespace App\Filament\Resources\Companies;

use App\Filament\Resources\Companies\Pages\CreateCompany;
use App\Filament\Resources\Companies\Pages\EditCompany;
use App\Filament\Resources\Companies\Pages\ListCompanies;
use App\Filament\Resources\Companies\Pages\ManageCompanyDocuments;
use App\Filament\Resources\Companies\Pages\ManageCompanyReports;
use App\Filament\Resources\Companies\Pages\ManageCompanyRequests;
use App\Filament\Resources\Companies\Pages\ViewCompany;
use App\Filament\Resources\Companies\Pages\ViewCompanyRequest;
use App\Filament\Resources\Companies\RelationManagers\BranchesRelationManager;
use App\Filament\Resources\Companies\RelationManagers\WarehousesRelationManager;
use App\Filament\Resources\Companies\Schemas\CompanyForm;
use App\Filament\Resources\Companies\Tables\CompaniesTable;
use App\Filament\Resources\Concerns\HasModulePermissions;
use App\Models\Company;
use App\Support\CompanyScope;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CompanyResource extends Resource
{
    use HasModulePermissions;

    protected static function permissionPrefix(): string
    {
        return 'companies';
    }

    protected static ?string $model = Company::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static ?string $navigationLabel = 'المؤسسات والشركات';

    protected static ?string $modelLabel = 'مؤسسة / شركة';

    protected static ?string $pluralModelLabel = 'المؤسسات والشركات';

    protected static string|\UnitEnum|null $navigationGroup = 'الإعدادات التنظيمية';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return CompanyForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CompaniesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            BranchesRelationManager::class,
            WarehousesRelationManager::class,
        ];
    }

    public static function canCreate(): bool
    {
        return CompanyScope::canChooseAnyCompany() && static::hasModulePermission('create');
    }

    public static function canViewAny(): bool
    {
        return ! CompanyScope::isBranchScoped() && static::hasModulePermission('viewAny');
    }

    public static function canView(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return ! CompanyScope::isBranchScoped() && static::hasModulePermission('view');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCompanies::route('/'),
            'create' => CreateCompany::route('/create'),
            'view' => ViewCompany::route('/{record}'),
            'edit' => EditCompany::route('/{record}/edit'),
            'documents' => ManageCompanyDocuments::route('/{record}/documents'),
            'reports' => ManageCompanyReports::route('/{record}/reports'),
            'requests' => ManageCompanyRequests::route('/{record}/requests'),
            'request' => ViewCompanyRequest::route('/{record}/requests/{companyRequest}'),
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
