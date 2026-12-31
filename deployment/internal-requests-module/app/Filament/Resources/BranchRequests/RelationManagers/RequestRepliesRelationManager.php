<?php

namespace App\Filament\Resources\BranchRequests\RelationManagers;

use App\Models\RequestReply;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\On;

class RequestRepliesRelationManager extends RelationManager
{
    protected static string $relationship = 'replies';

    protected static ?string $title = 'سجل الردود';

    #[On('branch-request-reply-added')]
    public function refreshReplies(): void
    {
        $this->resetTable();
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')->label('مرسل الرد')->placeholder('مستخدم محذوف'),
                TextColumn::make('role_names')
                    ->label('الدور')
                    ->state(fn (RequestReply $record): string => $record->user?->roles?->pluck('label')->filter()->join('، ') ?: '—'),
                TextColumn::make('user.branch.name')->label('الفرع')->placeholder('—'),
                TextColumn::make('created_at')->label('وقت الرد')->dateTime('Y-m-d H:i')->sortable(),
                TextColumn::make('body')->label('الرد')->wrap()->columnSpanFull(),
            ])
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with(['user.roles', 'user.branch']))
            ->defaultSort('created_at');
    }
}
