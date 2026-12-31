<?php

namespace App\Filament\Resources\BranchRequests\Pages;

use App\Filament\Resources\BranchRequests\BranchRequestResource;
use App\Filament\Resources\BranchRequests\RelationManagers\RequestRepliesRelationManager;
use App\Models\BranchRequest;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Gate;

class ViewBranchRequest extends ViewRecord
{
    protected static string $resource = BranchRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('reply')
                ->label('إضافة رد')
                ->icon(Heroicon::OutlinedChatBubbleLeftRight)
                ->color('primary')
                ->schema([
                    Textarea::make('body')->label('نص الرد')->required()->maxLength(10000)->rows(5),
                ])
                ->visible(fn (): bool => auth()->user()?->can('reply', $this->getRecord()) ?? false)
                ->action(function (array $data): void {
                    /** @var BranchRequest $request */
                    $request = $this->getRecord();
                    Gate::authorize('reply', $request);

                    $request->replies()->create([
                        'user_id' => auth()->id(),
                        'body' => $data['body'],
                    ]);

                    $this->dispatch('branch-request-reply-added')->to(RequestRepliesRelationManager::class);

                    Notification::make()->title('تمت إضافة الرد')->success()->send();
                }),
            Action::make('close')
                ->label('إغلاق الطلب')
                ->icon(Heroicon::OutlinedLockClosed)
                ->color('warning')
                ->requiresConfirmation()
                ->modalHeading('إغلاق الطلب')
                ->modalDescription('بعد الإغلاق لن يتمكن أي طرف من إضافة رد أو تعديل الطلب.')
                ->visible(fn (): bool => auth()->user()?->can('close', $this->getRecord()) ?? false)
                ->action(function (): void {
                    /** @var BranchRequest $request */
                    $request = $this->getRecord();
                    Gate::authorize('close', $request);

                    $request->update([
                        'status' => BranchRequest::STATUS_CLOSED,
                        'closed_by' => auth()->id(),
                        'closed_at' => now(),
                    ]);

                    Notification::make()->title('تم إغلاق الطلب')->success()->send();
                }),
        ];
    }
}
