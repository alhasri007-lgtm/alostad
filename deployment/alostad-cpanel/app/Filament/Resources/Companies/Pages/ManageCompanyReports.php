<?php

namespace App\Filament\Resources\Companies\Pages;

use App\Filament\Resources\Companies\CompanyResource;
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
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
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

class ManageCompanyReports extends ManageRelatedRecords
{
    protected static string $resource = CompanyResource::class;

    protected static string $relationship = 'dailyReports';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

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
                ->label('العودة لصفحة المؤسسة')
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
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                TextColumn::make('report_date')->label('تاريخ التقرير')->date()->sortable(),
                TextColumn::make('title')->label('عنوان التقرير')->searchable()->sortable(),
                TextColumn::make('description')->label('وصف التقرير')->limit(70)->wrap()->searchable(),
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

                        return $data;
                    }),
            ])
            ->recordActions([
                ViewAction::make()->label('عرض'),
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
            ->defaultSort('report_date', 'desc')
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->withoutGlobalScopes([
                    SoftDeletingScope::class,
                ]));
    }
}
