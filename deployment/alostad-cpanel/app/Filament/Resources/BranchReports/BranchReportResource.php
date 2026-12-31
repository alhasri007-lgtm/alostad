<?php

namespace App\Filament\Resources\BranchReports;

use App\Filament\Resources\Concerns\HasModulePermissions;
use App\Models\CompanyDailyReport;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BranchReportResource extends Resource
{
    use HasModulePermissions;
    protected static ?string $model = CompanyDailyReport::class;
    protected static ?string $navigationLabel = 'تقارير الفروع';
    protected static ?string $modelLabel = 'تقرير فرع';
    protected static ?string $pluralModelLabel = 'تقارير الفروع';
    protected static string|\UnitEnum|null $navigationGroup = 'إدارة الفروع';
    protected static function permissionPrefix(): string { return 'reports'; }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->label('عنوان التقرير')->required()->maxLength(255),
            Textarea::make('description')->label('محتوى التقرير')->required()->rows(6)->columnSpanFull(),
            DatePicker::make('report_date')->label('تاريخ التقرير')->required()->default(now()),
            FileUpload::make('attachments')->label('المرفقات')->multiple()->disk('public')->directory('branch-reports')->acceptedFileTypes(['application/pdf', 'image/*'])->maxSize(5120),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('title')->label('عنوان التقرير')->searchable()->sortable(),
            TextColumn::make('branch.name')->label('الفرع'),
            TextColumn::make('report_date')->label('التاريخ')->date()->sortable(),
            TextColumn::make('status')->label('الحالة')->badge(),
        ])->headerActions([
            CreateAction::make()->label('إضافة تقرير')->mutateDataUsing(function (array $data): array {
                $branch = auth()->user()->branch;
                abort_unless($branch, 403);
                $data['branch_id'] = $branch->id;
                $data['company_id'] = $branch->company_id;
                $data['created_by'] = auth()->id();
                $data['status'] = 'submitted';
                return $data;
            }),
        ])->defaultSort('report_date', 'desc');
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        if (auth()->user()?->hasRole('branch_manager')) {
            $query->where('branch_id', auth()->user()->branch_id ?? 0);
        }
        return $query;
    }
    public static function getPages(): array { return ['index' => Pages\ListBranchReports::route('/')]; }
}
