<?php

namespace App\Filament\Resources\Companies\Pages;

use App\Filament\Resources\Companies\CompanyResource;
use App\Models\CompanyDocument;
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
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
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
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class ManageCompanyDocuments extends ManageRelatedRecords
{
    protected static string $resource = CompanyResource::class;

    protected static string $relationship = 'documents';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?string $title = 'مستندات المؤسسة';

    protected static ?string $breadcrumb = 'المستندات';

    public function getTitle(): string | Htmlable
    {
        return 'مستندات: ' . $this->getOwnerRecord()->name;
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

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('اسم المستند')
                ->placeholder('مثال: السجل التجاري، رخصة البلدية')
                ->required()
                ->maxLength(255)
                ->columnSpanFull(),
            Textarea::make('description')
                ->label('وصف المستند')
                ->rows(3)
                ->columnSpanFull(),
            DatePicker::make('expiry_date')
                ->label('تاريخ الانتهاء')
                ->native(false),
            FileUpload::make('file_path')
                ->label('النسخة الورقية (صورة أو PDF)')
                ->disk('public')
                ->directory(fn (): string => 'companies/' . $this->getOwnerRecord()->getKey() . '/documents')
                ->visibility('public')
                ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                ->maxSize(5120)
                ->downloadable()
                ->openable()
                ->helperText('يقبل صورة أو ملف PDF بحجم أقصى 5 ميجابايت.')
                ->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('name')->label('اسم المستند')->searchable()->sortable(),
                TextColumn::make('description')->label('الوصف')->limit(45)->wrap()->toggleable(),
                TextColumn::make('expiry_date')
                    ->label('تاريخ الانتهاء')
                    ->date()
                    ->sortable()
                    ->placeholder('غير محدد')
                    ->badge()
                    ->color(function (mixed $state): ?string {
                        if (blank($state)) {
                            return null;
                        }

                        $date = Carbon::parse($state)->startOfDay();
                        $today = today();

                        if ($date->lt($today)) {
                            return 'danger';
                        }

                        if ($date->lte($today->copy()->addDays(30))) {
                            return 'warning';
                        }

                        return 'success';
                    }),
                TextColumn::make('uploader.name')->label('أضيف بواسطة')->placeholder('—')->toggleable(),
                TextColumn::make('created_at')->label('تاريخ الإضافة')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('expiry_status')
                    ->label('حالة الصلاحية')
                    ->options([
                        'expired' => 'منتهي',
                        'expiring_soon' => 'ينتهي خلال 30 يوماً',
                        'valid' => 'ساري',
                        'missing' => 'بدون تاريخ انتهاء',
                    ])
                    ->query(fn (Builder $query, array $data): Builder => match ($data['value'] ?? null) {
                        'expired' => $query->whereDate('expiry_date', '<', today()),
                        'expiring_soon' => $query->whereBetween('expiry_date', [today(), today()->addDays(30)]),
                        'valid' => $query->whereDate('expiry_date', '>', today()->addDays(30)),
                        'missing' => $query->whereNull('expiry_date'),
                        default => $query,
                    }),
                TrashedFilter::make(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('إضافة مستند')
                    ->mutateDataUsing(function (array $data): array {
                        $data['uploaded_by'] = auth()->id();

                        return $data;
                    }),
            ])
            ->recordActions([
                Action::make('openFile')
                    ->label('عرض الملف')
                    ->icon(Heroicon::OutlinedArrowDownTray)
                    ->color('info')
                    ->visible(fn (CompanyDocument $record): bool => filled($record->file_path))
                    ->url(fn (CompanyDocument $record): string => Storage::disk('public')->url($record->file_path), shouldOpenInNewTab: true),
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
            ->defaultSort('expiry_date')
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->withoutGlobalScopes([
                    SoftDeletingScope::class,
                ]));
    }
}
