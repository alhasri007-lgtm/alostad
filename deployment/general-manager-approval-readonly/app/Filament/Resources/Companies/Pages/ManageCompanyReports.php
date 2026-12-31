<?php

namespace App\Filament\Resources\Companies\Pages;

use App\Filament\Resources\Companies\CompanyResource;
use App\Models\CompanyDailyReport;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ManageCompanyReports extends ManageRelatedRecords
{
    protected static string $resource = CompanyResource::class;

    protected static string $relationship = 'dailyReports';

    protected static string | \BackedEnum | null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static ?string $title = 'التقارير اليومية';

    protected static ?string $breadcrumb = 'التقارير اليومية';

    public function getTitle(): string | Htmlable
    {
        return 'التقارير اليومية: ' . $this->getOwnerRecord()->name;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('backToCompany')
                ->label('العودة لصفحة الشركة')
                ->icon(Heroicon::OutlinedArrowRight)
                ->color('gray')
                ->url(CompanyResource::getUrl('view', ['record' => $this->getOwnerRecord()])),
        ];
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label('عنوان التقرير')
                ->required()
                ->maxLength(255)
                ->columnSpanFull(),
            DatePicker::make('report_date')
                ->label('تاريخ التقرير')
                ->default(today())
                ->required()
                ->native(false),
            Textarea::make('description')
                ->label('وصف التقرير')
                ->required()
                ->rows(6)
                ->columnSpanFull(),
            Textarea::make('approval_notes')
                ->label('رد المدير العام')
                ->rows(4)
                ->disabled()
                ->visible(fn (string $operation): bool => $operation === 'view')
                ->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                TextColumn::make('report_date')->label('تاريخ التقرير')->date()->sortable(),
                TextColumn::make('title')->label('عنوان التقرير')->searchable()->sortable(),
                TextColumn::make('branch.name')->label('الفرع')->placeholder('تقرير الشركة'),
                TextColumn::make('description')->label('وصف التقرير')->limit(70)->wrap()->searchable(),
                TextColumn::make('status')
                    ->label('الحالة')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => $state === CompanyDailyReport::STATUS_APPROVED ? 'معتمد' : 'بانتظار الاعتماد')
                    ->color(fn (string $state): string => $state === CompanyDailyReport::STATUS_APPROVED ? 'success' : 'warning'),
                TextColumn::make('approvedBy.name')->label('اعتمده')->placeholder('—')->toggleable(),
                TextColumn::make('approved_at')->label('تاريخ الاعتماد')->dateTime()->placeholder('—')->toggleable(),
                TextColumn::make('approval_notes')->label('رد المدير العام')->limit(80)->wrap()->toggleable(),
                TextColumn::make('author.name')->label('أعده')->placeholder('—')->toggleable(),
                TextColumn::make('created_at')->label('وقت الإضافة')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Filter::make('today')
                    ->label('تقارير اليوم فقط')
                    ->query(fn (Builder $query): Builder => $query->whereDate('report_date', today())),
                TrashedFilter::make(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('إضافة تقرير يومي')
                    ->mutateDataUsing(function (array $data): array {
                        $data['created_by'] = auth()->id();
                        $data['status'] = CompanyDailyReport::STATUS_SUBMITTED;

                        return $data;
                    }),
            ])
            ->recordActions([
                ViewAction::make()->label('عرض'),
                EditAction::make()
                    ->label('تعديل')
                    ->visible(fn (CompanyDailyReport $record): bool => ! $record->isApproved()
                        && (auth()->user()?->can('update', $record) ?? false)),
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
                DeleteAction::make()
                    ->label('حذف')
                    ->visible(fn (CompanyDailyReport $record): bool => ! $record->isApproved()
                        && (auth()->user()?->can('delete', $record) ?? false)),
                ForceDeleteAction::make()
                    ->label('حذف نهائي')
                    ->visible(fn (CompanyDailyReport $record): bool => ! $record->isApproved()
                        && (auth()->user()?->can('forceDelete', $record) ?? false)),
                RestoreAction::make()
                    ->label('استعادة')
                    ->visible(fn (CompanyDailyReport $record): bool => ! $record->isApproved()
                        && (auth()->user()?->can('restore', $record) ?? false)),
            ])
            ->defaultSort('report_date', 'desc')
            ->modifyQueryUsing(fn (Builder $query): Builder => $query
                ->withoutGlobalScopes([SoftDeletingScope::class]));
    }
}
