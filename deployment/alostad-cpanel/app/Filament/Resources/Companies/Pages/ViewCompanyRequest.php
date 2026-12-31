<?php

namespace App\Filament\Resources\Companies\Pages;

use App\Filament\Resources\Companies\CompanyResource;
use App\Models\Company;
use App\Models\CompanyRequest;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class ViewCompanyRequest extends Page
{
    use InteractsWithRecord;
    use WithFileUploads;

    protected static string $resource = CompanyResource::class;

    protected string $view = 'filament.resources.companies.pages.view-company-request';

    public ?CompanyRequest $companyRequest = null;

    public string $replyBody = '';

    /**
     * @var array<int, TemporaryUploadedFile>
     */
    public array $replyAttachments = [];

    public function mount(int | string $record, int | string $companyRequest): void
    {
        $this->record = $this->resolveRecord($record);

        abort_unless(CompanyResource::canView($this->getRecord()), 403);

        /** @var Company $company */
        $company = $this->getRecord();

        $this->companyRequest = $company->requests()
            ->withTrashed()
            ->with(['creator', 'assignee', 'replies.author'])
            ->findOrFail($companyRequest);
    }

    public function getTitle(): string | Htmlable
    {
        return $this->companyRequest?->title ?? 'تفاصيل الطلب';
    }

    public function getBreadcrumb(): string
    {
        return 'تفاصيل الطلب والردود';
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('toggleStatus')
                ->label(fn (): string => $this->companyRequest?->status === CompanyRequest::STATUS_OPEN ? 'إغلاق الطلب' : 'إعادة فتح الطلب')
                ->icon(fn () => $this->companyRequest?->status === CompanyRequest::STATUS_OPEN ? Heroicon::OutlinedLockClosed : Heroicon::OutlinedLockOpen)
                ->color(fn (): string => $this->companyRequest?->status === CompanyRequest::STATUS_OPEN ? 'warning' : 'success')
                ->visible(fn (): bool => $this->companyRequest !== null && (auth()->user()?->can('update', $this->companyRequest) ?? false))
                ->action(function (): void {
                    if (! $this->companyRequest) {
                        return;
                    }

                    $newStatus = $this->companyRequest->status === CompanyRequest::STATUS_OPEN
                        ? CompanyRequest::STATUS_CLOSED
                        : CompanyRequest::STATUS_OPEN;

                    $this->companyRequest->update(['status' => $newStatus]);
                    $this->companyRequest->refresh()->load(['creator', 'assignee', 'replies.author']);

                    Notification::make()
                        ->title($newStatus === CompanyRequest::STATUS_CLOSED ? 'تم إغلاق الطلب' : 'تم إعادة فتح الطلب')
                        ->success()
                        ->send();
                }),
            Action::make('backToRequests')
                ->label('العودة للطلبات')
                ->icon(Heroicon::OutlinedArrowRight)
                ->color('gray')
                ->url(CompanyResource::getUrl('requests', ['record' => $this->getRecord()])),
        ];
    }

    public function submitReply(): void
    {
        if (! $this->companyRequest) {
            return;
        }

        abort_unless(CompanyResource::canView($this->getRecord()), 403);

        $this->validate([
            'replyBody' => ['required', 'string', 'max:5000'],
            'replyAttachments' => ['nullable', 'array', 'max:10'],
            'replyAttachments.*' => [
                'file',
                'max:5120',
                'mimes:pdf,jpg,jpeg,png,webp,gif,doc,docx,xls,xlsx',
            ],
        ], [
            'replyBody.required' => 'يرجى كتابة نص الرد.',
            'replyAttachments.*.max' => 'حجم كل مرفق يجب ألا يتجاوز 5 ميجابايت.',
            'replyAttachments.*.mimes' => 'نوع الملف غير مدعوم. يُسمح بالصور وPDF وملفات Office.',
        ]);

        $storedPaths = [];
        $directory = 'companies/' . $this->getRecord()->getKey() . '/replies';

        foreach ($this->replyAttachments as $file) {
            $storedPaths[] = $file->store($directory, 'public');
        }

        $this->companyRequest->replies()->create([
            'user_id' => auth()->id(),
            'body' => $this->replyBody,
            'attachments' => $storedPaths ?: null,
        ]);

        $this->replyBody = '';
        $this->replyAttachments = [];

        $this->companyRequest->refresh()->load(['creator', 'assignee', 'replies.author']);

        Notification::make()
            ->title('تمت إضافة الرد بنجاح')
            ->success()
            ->send();
    }

    public function attachmentUrl(string $path): string
    {
        return Storage::disk('public')->url($path);
    }

    public function isImage(string $path): bool
    {
        return in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp', 'gif'], true);
    }
}
