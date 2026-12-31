<?php

namespace App\Filament\Resources\BranchReports;

use App\Filament\Resources\Concerns\HasModulePermissions;
use App\Models\CompanyDailyReport;
use App\Support\CompanyScope;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class BranchReportResource extends Resource
{
    use HasModulePermissions;

    protected static ?string $model = CompanyDailyReport::class;

    protected static ?string $navigationLabel = 'تقارير الفروع';

    protected static ?string $modelLabel = 'تقرير فرع';

    protected static ?string $pluralModelLabel = 'تقارير الفروع';

    protected static string|\UnitEnum|null $navigationGroup = 'إدارة الفروع';

    protected static function permissionPrefix(): string
    {
        return 'reports';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label('عنوان التقرير')
                ->required()
                ->maxLength(255),
            Textarea::make('description')
                ->label('محتوى التقرير')
                ->required()
                ->rows(6)
                ->columnSpanFull(),
            DatePicker::make('report_date')
                ->label('تاريخ التقرير')
                ->required()
                ->default(now()),
            FileUpload::make('attachments')
                ->label('المرفقات')
                ->multiple()
                ->disk('public')
                ->directory('branch-reports')
                ->acceptedFileTypes(['application/pdf', 'image/*'])
                ->maxSize(5120)
                ->openable()
                ->downloadable(),
            Textarea::make('approval_notes')
                ->label('رد المدير العام')
                ->rows(4)
                ->disabled()
                ->visible(fn (string $operation): bool => $operation === 'view')
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('عنوان التقرير')->searchable()->sortable(),
                TextColumn::make('company.name')->label('الشركة')->toggleable(),
                TextColumn::make('branch.name')->label('الفرع'),
                TextColumn::make('report_date')->label('التاريخ')->date()->sortable(),
                TextColumn::make('status')
                    ->label('الحالة')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => $state === CompanyDailyReport::STATUS_APPROVED ? 'معتمد' : 'بانتظار الاعتماد')
                    ->color(fn (string $state): string => $state === CompanyDailyReport::STATUS_APPROVED ? 'success' : 'warning'),
                TextColumn::make('approvedBy.name')->label('اعتمده')->placeholder('—')->toggleable(),
                TextColumn::make('approved_at')->label('تاريخ الاعتماد')->dateTime()->placeholder('—')->toggleable(),
                TextColumn::make('approval_notes')->label('رد المدير العام')->limit(80)->wrap()->toggleable(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('إضافة تقرير')
                    ->mutateDataUsing(function (array $data): array {
                        $branch = CompanyScope::activeBranch();
                        abort_unless($branch, 403);

                        $data['branch_id'] = $branch->id;
                        $data['company_id'] = $branch->company_id;
                        $data['created_by'] = auth()->id();
                        $data['status'] = CompanyDailyReport::STATUS_SUBMITTED;

                        return $data;
                    }),
            ])
            ->recordActions([
                ViewAction::make()->label('عرض'),
                Action::make('attachments')
                    ->label('المرفقات')
                    ->icon(Heroicon::OutlinedEye)
                    ->color('info')
                    ->visible(fn (CompanyDailyReport $record): bool => filled($record->attachments))
                    ->modalHeading(fn (CompanyDailyReport $record): string => 'مرفقات التقرير: ' . $record->title)
                    ->modalWidth('4xl')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('إغلاق')
                    ->modalContent(fn (CompanyDailyReport $record) => view('filament.resources.branch-reports.attachments-modal', [
                        'attachments' => $record->attachments ?? [],
                    ])),
                EditAction::make()
                    ->label('تعديل')
                    ->visible(fn (CompanyDailyReport $record): bool => static::canEdit($record)),
                Action::make('approve')
                    ->label('اعتماد التقرير')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('اعتماد التقرير')
                    ->modalDescription('يمكن كتابة رد أو ملاحظة. بعد الاعتماد لن يتمكن مدير الفرع من تعديل التقرير.')
                    ->schema([
                        Textarea::make('approval_notes')
                            ->label('رد المدير العام / ملاحظات الاعتماد')
                            ->rows(4)
                            ->maxLength(5000),
                    ])
                    ->visible(fn (CompanyDailyReport $record): bool => auth()->user()?->can('approve', $record) ?? false)
                    ->action(function (array $data, CompanyDailyReport $record): void {
                        DB::transaction(function () use ($record, $data): void {
                            $report = CompanyDailyReport::query()->lockForUpdate()->findOrFail($record->getKey());
                            Gate::authorize('approve', $report);
                            $report->update([
                                'status' => CompanyDailyReport::STATUS_APPROVED,
                                'approved_by' => auth()->id(),
                                'approved_at' => now(),
                                'approval_notes' => $data['approval_notes'] ?? null,
                            ]);
                        });

                        Notification::make()->title('تم اعتماد التقرير')->success()->send();
                    }),
            ])
            ->defaultSort('report_date', 'desc');
    }

    public static function canCreate(): bool
    {
        $user = auth()->user();

        return $user !== null
            && CompanyScope::currentBranchId() !== null
            && static::hasModulePermission('create');
    }

    public static function canEdit(Model $record): bool
    {
        $user = auth()->user();

        return $record instanceof CompanyDailyReport
            && ! $record->isApproved()
            && $user !== null
            && (int) CompanyScope::currentBranchId() === (int) $record->branch_id
            && static::hasModulePermission('update');
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        $user = auth()->user();
        $branchId = CompanyScope::currentBranchId();

        if ($branchId) {
            $query->where('branch_id', $branchId);
        } elseif (! $user?->hasAnyRole(['super_admin', 'system-admin'])) {
            $query->whereIn('branch_id', $user?->accessibleBranchIds() ?? [0]);
        }

        return $query;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBranchReports::route('/'),
            'edit' => Pages\EditBranchReport::route('/{record}/edit'),
        ];
    }
}
