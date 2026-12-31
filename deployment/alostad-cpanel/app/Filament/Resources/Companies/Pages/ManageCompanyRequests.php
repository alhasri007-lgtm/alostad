<?php

namespace App\Filament\Resources\Companies\Pages;

use App\Filament\Resources\Companies\CompanyResource;
use App\Models\CompanyRequest;
use App\Models\User;
use App\Support\CompanyScope;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Validation\Rule;

class ManageCompanyRequests extends ManageRelatedRecords
{
    protected static string $resource = CompanyResource::class;

    protected static string $relationship = 'requests';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static ?string $title = 'الطلبات';

    protected static ?string $breadcrumb = 'الطلبات';

    public function getTitle(): string | Htmlable
    {
        return 'الطلبات: ' . $this->getOwnerRecord()->name;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('backToCompany')
                ->label('العودة لصفحة المؤسسة')
                ->icon(Heroicon::OutlinedArrowRight)
                ->color('gray')
                ->url(CompanyResource::getUrl('view', ['record' => $this->getOwnerRecord()])),
        ];
    }

    /**
     * @return array<int, string>
     */
    protected function allowedAssigneeIds(): array
    {
        $companyId = $this->getOwnerRecord()->getKey();
        $currentUserId = auth()->id();

        return User::query()
            ->where(function (Builder $query) use ($companyId, $currentUserId): void {
                $query
                    ->whereHas('employee', fn (Builder $emp) => $emp->where('company_id', $companyId))
                    ->orWhereHas('roles', fn (Builder $roles) => $roles->where('name', 'system-admin'));

                if ($currentUserId) {
                    $query->orWhere('id', $currentUserId);
                }

                if (CompanyScope::canChooseAnyCompany()) {
                    $query->orWhereNotNull('id');
                }
            })
            ->orderBy('name')
            ->pluck('name', 'id')
            ->all();
    }

    public function form(Schema $schema): Schema
    {
        $assignees = $this->allowedAssigneeIds();

        return $schema->components([
            TextInput::make('title')
                ->label('عنوان الطلب')
                ->required()
                ->maxLength(255)
                ->columnSpanFull(),
            Select::make('assigned_to')
                ->label('موجّه إلى')
                ->options($assignees)
                ->default(fn () => auth()->id())
                ->searchable()
                ->preload()
                ->required()
                ->rule(fn () => Rule::in(array_keys($assignees))),
            Select::make('status')
                ->label('حالة الطلب')
                ->options([
                    CompanyRequest::STATUS_OPEN => 'مفتوح',
                    CompanyRequest::STATUS_CLOSED => 'مغلق',
                ])
                ->default(CompanyRequest::STATUS_OPEN)
                ->required(),
            Textarea::make('description')
                ->label('وصف الطلب')
                ->required()
                ->rows(4)
                ->columnSpanFull(),
            FileUpload::make('attachments')
                ->label('مرفقات الطلب')
                ->multiple()
                ->disk('public')
                ->directory(fn (): string => 'companies/' . $this->getOwnerRecord()->getKey() . '/requests')
                ->visibility('public')
                ->acceptedFileTypes([
                    'application/pdf',
                    'image/jpeg',
                    'image/png',
                    'image/webp',
                    'image/gif',
                    'application/msword',
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    'application/vnd.ms-excel',
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                ])
                ->maxSize(5120)
                ->downloadable()
                ->openable()
                ->helperText('يمكن إرفاق صور أو PDF أو ملفات Office بحد أقصى 5 ميجابايت لكل ملف.')
                ->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->recordUrl(fn (CompanyRequest $record): string => CompanyResource::getUrl('request', [
                'record' => $this->getOwnerRecord(),
                'companyRequest' => $record,
            ]))
            ->columns([
                TextColumn::make('title')->label('عنوان الطلب')->searchable()->sortable(),
                TextColumn::make('status')
                    ->label('الحالة')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => $state === CompanyRequest::STATUS_OPEN ? 'مفتوح' : 'مغلق')
                    ->color(fn (string $state): string => $state === CompanyRequest::STATUS_OPEN ? 'success' : 'gray')
                    ->sortable(),
                TextColumn::make('creator.name')->label('المرسل')->placeholder('—')->searchable(),
                TextColumn::make('assignee.name')->label('موجّه إلى')->placeholder('—')->searchable(),
                TextColumn::make('replies_count')->label('الردود')->counts('replies')->badge()->color('info')->sortable(),
                TextColumn::make('created_at')->label('تاريخ الإنشاء')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('حالة الطلب')
                    ->options([
                        CompanyRequest::STATUS_OPEN => 'مفتوح',
                        CompanyRequest::STATUS_CLOSED => 'مغلق',
                    ]),
                SelectFilter::make('assigned_to')
                    ->label('موجّه إلى')
                    ->options(fn (): array => $this->allowedAssigneeIds())
                    ->searchable(),
                TrashedFilter::make(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('إضافة طلب')
                    ->mutateDataUsing(function (array $data): array {
                        $data['created_by'] = auth()->id();

                        return $data;
                    }),
            ])
            ->recordActions([
                Action::make('openThread')
                    ->label('الردود')
                    ->icon(Heroicon::OutlinedChatBubbleLeftEllipsis)
                    ->color('info')
                    ->url(fn (CompanyRequest $record): string => CompanyResource::getUrl('request', [
                        'record' => $this->getOwnerRecord(),
                        'companyRequest' => $record,
                    ])),
                Action::make('toggleStatus')
                    ->label(fn (CompanyRequest $record): string => $record->status === CompanyRequest::STATUS_OPEN ? 'إغلاق' : 'إعادة فتح')
                    ->icon(fn (CompanyRequest $record) => $record->status === CompanyRequest::STATUS_OPEN ? Heroicon::OutlinedLockClosed : Heroicon::OutlinedLockOpen)
                    ->color(fn (CompanyRequest $record): string => $record->status === CompanyRequest::STATUS_OPEN ? 'warning' : 'success')
                    ->visible(fn (CompanyRequest $record): bool => auth()->user()?->can('update', $record) ?? false)
                    ->action(function (CompanyRequest $record): void {
                        $record->update([
                            'status' => $record->status === CompanyRequest::STATUS_OPEN
                                ? CompanyRequest::STATUS_CLOSED
                                : CompanyRequest::STATUS_OPEN,
                        ]);
                    }),
                EditAction::make(),
                DeleteAction::make(),
                ForceDeleteAction::make(),
                RestoreAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->withoutGlobalScopes([
                    SoftDeletingScope::class,
                ]));
    }
}
