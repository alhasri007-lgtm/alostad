<?php

namespace App\Filament\Resources\BranchRequests;

use App\Filament\Resources\Concerns\HasModulePermissions;
use App\Models\CompanyRequest;
use App\Support\CompanyScope;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BranchRequestResource extends Resource
{
    use HasModulePermissions;
    protected static ?string $model = CompanyRequest::class;
    protected static ?string $navigationLabel = 'طلبات الفروع';
    protected static ?string $modelLabel = 'طلب فرع';
    protected static ?string $pluralModelLabel = 'طلبات الفروع';
    protected static string|\UnitEnum|null $navigationGroup = 'إدارة الفروع';

    protected static function permissionPrefix(): string { return 'requests'; }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->label('عنوان الطلب')->required()->maxLength(255)
                ->disabled(fn (string $operation): bool => $operation === 'edit')->dehydrated(fn (string $operation): bool => $operation !== 'edit'),
            Textarea::make('description')->label('تفاصيل الطلب')->required()->rows(5)->columnSpanFull()
                ->disabled(fn (string $operation): bool => $operation === 'edit')->dehydrated(fn (string $operation): bool => $operation !== 'edit'),
            Textarea::make('response_notes')->label('الرد / الملاحظات')->rows(4)->columnSpanFull(),
            Select::make('status')->label('الحالة')->options([
                CompanyRequest::STATUS_OPEN => 'مفتوح',
                CompanyRequest::STATUS_CLOSED => 'مغلق',
            ])->default(CompanyRequest::STATUS_OPEN)->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('title')->label('عنوان الطلب')->searchable()->sortable(),
            TextColumn::make('branch.name')->label('الفرع'),
            TextColumn::make('status')->label('الحالة')->badge(),
            TextColumn::make('created_at')->label('تاريخ الإرسال')->dateTime()->sortable(),
        ])->headerActions([
            CreateAction::make()->label('إضافة طلب')->mutateDataUsing(function (array $data): array {
                $branch = auth()->user()->branch;
                abort_unless($branch, 403);
                $data['branch_id'] = $branch->id;
                $data['company_id'] = $branch->company_id;
                $data['created_by'] = auth()->id();
                $data['assigned_to'] = auth()->id();
                $data['status'] = CompanyRequest::STATUS_OPEN;
                return $data;
            }),
        ])->recordActions([
            EditAction::make()->label('الرد وتحديث الحالة')->visible(fn (CompanyRequest $record): bool => auth()->user()?->can('update', $record) ?? false),
        ])->defaultSort('created_at', 'desc');
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        if (auth()->user()?->hasRole('branch_manager')) {
            $query->where('branch_id', CompanyScope::currentBranchId() ?? 0);
        }
        return $query;
    }

    public static function canCreate(): bool
    {
        $user = auth()->user();

        return $user !== null
            && $user->hasRole('branch_manager')
            && filled($user->branch_id)
            && static::hasModulePermission('create');
    }

    public static function getPages(): array { return ['index' => Pages\ListBranchRequests::route('/')]; }
}
