<?php

namespace App\Filament\Resources\BranchRequests;

use App\Filament\Resources\BranchRequests\Pages\ListBranchRequests;
use App\Filament\Resources\BranchRequests\Pages\ViewBranchRequest;
use App\Filament\Resources\BranchRequests\RelationManagers\RequestRepliesRelationManager;
use App\Filament\Resources\Concerns\HasModulePermissions;
use App\Models\Branch;
use App\Models\BranchRequest;
use App\Models\User;
use App\Support\CompanyScope;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\RepeatableEntry\TableColumn;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;

class BranchRequestResource extends Resource
{
    use HasModulePermissions;

    protected static ?string $model = BranchRequest::class;
    protected static ?string $recordTitleAttribute = 'subject';
    protected static ?string $navigationLabel = 'الطلبات الداخلية';
    protected static ?string $modelLabel = 'طلب داخلي';
    protected static ?string $pluralModelLabel = 'الطلبات الداخلية';
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;
    protected static string|\UnitEnum|null $navigationGroup = 'إدارة الفروع';

    protected static function permissionPrefix(): string
    {
        return 'requests';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('subject')->label('عنوان الطلب')->required()->maxLength(255)->columnSpanFull(),
            Textarea::make('body')->label('تفاصيل الطلب')->required()->maxLength(10000)->rows(6)->columnSpanFull(),
            Select::make('assigned_to')
                ->label('توجيه الطلب إلى')
                ->options(fn (): array => static::getAssignableUsers())
                ->searchable()
                ->preload()
                ->required()
                ->rule(fn () => Rule::in(array_keys(static::getAssignableUsers()))),
        ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            RepeatableEntry::make('request_details')
                ->label('بيانات الطلب')
                ->state(fn (BranchRequest $record): array => [
                    ['label' => 'عنوان الطلب', 'value' => $record->subject],
                    ['label' => 'الفرع', 'value' => $record->branch?->name ?? '—'],
                    ['label' => 'مقدم الطلب', 'value' => $record->creator?->name ?? 'مستخدم محذوف'],
                    ['label' => 'موجه إلى', 'value' => $record->assignee?->name ?? 'غير محدد'],
                    ['label' => 'الحالة', 'value' => $record->status === BranchRequest::STATUS_OPEN ? 'مفتوح' : 'مغلق'],
                    ['label' => 'تاريخ الإرسال', 'value' => $record->created_at?->format('Y-m-d H:i') ?? '—'],
                    ['label' => 'تفاصيل الطلب', 'value' => $record->body],
                    ['label' => 'أغلقه', 'value' => $record->closedBy?->name ?? '—'],
                    ['label' => 'تاريخ الإغلاق', 'value' => $record->closed_at?->format('Y-m-d H:i') ?? '—'],
                ])
                ->schema([
                    TextEntry::make('label'),
                    TextEntry::make('value')->wrap(),
                ])
                ->table([
                    TableColumn::make('البيان'),
                    TableColumn::make('التفاصيل'),
                ])
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordUrl(fn (BranchRequest $record): string => static::getUrl('view', ['record' => $record]))
            ->columns([
                TextColumn::make('subject')->label('عنوان الطلب')->searchable()->sortable(),
                TextColumn::make('branch.name')->label('الفرع')->sortable(),
                TextColumn::make('creator.name')->label('مقدم الطلب')->placeholder('مستخدم محذوف'),
                TextColumn::make('assignee.name')->label('موجه إلى')->placeholder('غير محدد'),
                TextColumn::make('status')
                    ->label('الحالة')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => $state === BranchRequest::STATUS_OPEN ? 'مفتوح' : 'مغلق')
                    ->color(fn (string $state): string => $state === BranchRequest::STATUS_OPEN ? 'success' : 'gray')
                    ->sortable(),
                TextColumn::make('replies_count')->label('الردود')->counts('replies')->badge()->color('info'),
                TextColumn::make('created_at')->label('تاريخ الإرسال')->dateTime('Y-m-d H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label('الحالة')->options([
                    BranchRequest::STATUS_OPEN => 'مفتوح',
                    BranchRequest::STATUS_CLOSED => 'مغلق',
                ]),
                SelectFilter::make('branch_id')->label('الفرع')->options(fn (): array => static::getBranchOptions()),
                SelectFilter::make('assigned_to')
                    ->label('موجه إلى')
                    ->options(fn (): array => static::getAssigneeFilterOptions())
                    ->searchable(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('إنشاء طلب')
                    ->visible(fn (): bool => static::canCreate())
                    ->mutateDataUsing(function (array $data): array {
                        $user = auth()->user();
                        $branchId = CompanyScope::currentBranchId();
                        abort_unless($user && $branchId, 403);

                        $allowedUsers = static::getAssignableUsers();
                        abort_unless(array_key_exists((string) ($data['assigned_to'] ?? ''), $allowedUsers), 403);

                        return [
                            'branch_id' => $branchId,
                            'created_by' => $user->getKey(),
                            'assigned_to' => $data['assigned_to'],
                            'subject' => $data['subject'],
                            'body' => $data['body'],
                            'status' => BranchRequest::STATUS_OPEN,
                            'closed_by' => null,
                            'closed_at' => null,
                        ];
                    })
                    ->after(fn ($livewire) => $livewire->resetTable()),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [RequestRepliesRelationManager::class];
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()->with(['branch', 'creator', 'assignee'])->withCount('replies');
        $user = auth()->user();

        if (! $user) {
            return $query->whereRaw('1 = 0');
        }

        $branchId = CompanyScope::currentBranchId();

        if ($branchId) {
            $query->where('branch_id', $branchId);
        } elseif ($user->hasAnyRole(['super_admin', 'system-admin'])) {
            return $query;
        } else {
            $query->whereIn('branch_id', $user->accessibleBranchIds() ?: [0]);
        }

        if ($user->hasAnyRole(['super_admin', 'system-admin'])) {
            return $query;
        }

        return $query
            ->where(function (Builder $query) use ($user): void {
                $query->where('created_by', $user->getKey())
                    ->orWhere('assigned_to', $user->getKey());
            });
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return static::getEloquentQuery();
    }

    public static function canViewAny(): bool
    {
        $user = auth()->user();

        return $user !== null && (
            $user->hasAnyRole(['super_admin', 'system-admin'])
            || ($user->accessibleBranchIds() !== [] && $user->hasEffectivePermission('requests.viewAny'))
        );
    }

    public static function canView(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()?->can('view', $record) ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('create', BranchRequest::class) ?? false;
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return false;
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    private static function getAssignableUsers(): array
    {
        $user = auth()->user();

        $branchId = CompanyScope::currentBranchId();

        if (! $user || ! $branchId) {
            return [];
        }

        return User::query()
            ->whereKeyNot($user->getKey())
            ->where(function (Builder $query) use ($user): void {
                $query->whereHas('branchAssignments', fn (Builder $assignments): Builder => $assignments->where('branch_id', $branchId))
                    ->orWhereHas('roles', fn (Builder $roles): Builder => $roles->whereIn('name', ['super_admin', 'system-admin']));
            })
            ->with('roles')
            ->orderBy('name')
            ->get()
            ->mapWithKeys(fn (User $recipient): array => [
                (string) $recipient->getKey() => $recipient->name . ($recipient->hasRole('super_admin') ? ' (المدير العام)' : ' (من الفرع)'),
            ])
            ->all();
    }

    private static function getBranchOptions(): array
    {
        $user = auth()->user();

        if (! $user) {
            return [];
        }

        $query = Branch::query()->orderBy('name');

        if (! $user->hasAnyRole(['super_admin', 'system-admin'])) {
            $query->whereIn('id', $user->accessibleBranchIds() ?: [0]);
        }

        return $query->pluck('name', 'id')->all();
    }

    private static function getAssigneeFilterOptions(): array
    {
        return User::query()
            ->whereIn('id', static::getEloquentQuery()
                ->select('assigned_to')
                ->whereNotNull('assigned_to')
                ->distinct())
            ->orderBy('name')
            ->pluck('name', 'id')
            ->all();
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBranchRequests::route('/'),
            'view' => ViewBranchRequest::route('/{record}'),
        ];
    }
}
