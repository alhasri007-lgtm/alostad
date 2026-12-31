<?php

namespace App\Filament\Resources\Companies\Pages;

use App\Filament\Resources\Branches\BranchResource;
use App\Filament\Resources\Companies\CompanyResource;
use App\Models\Company;
use Filament\Actions\Action;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

class ViewCompany extends Page
{
    use InteractsWithRecord;

    protected static string $resource = CompanyResource::class;

    protected string $view = 'filament.resources.companies.pages.view-company';

    public function mount(int | string $record): void
    {
        $this->record = $this->resolveRecord($record);

        abort_unless(CompanyResource::canView($this->getRecord()), 403);
    }

    public function getTitle(): string | Htmlable
    {
        /** @var Company $company */
        $company = $this->getRecord();

        return $company->name;
    }

    public function getBreadcrumb(): string
    {
        return 'صفحة المؤسسة';
    }

    protected function getHeaderActions(): array
    {
        /** @var Company $company */
        $company = $this->getRecord();

        return [
            Action::make('editCompany')
                ->label('تعديل بيانات المؤسسة')
                ->icon(Heroicon::OutlinedPencilSquare)
                ->url(CompanyResource::getUrl('edit', ['record' => $company]))
                ->visible(fn (): bool => CompanyResource::canEdit($company)),
            Action::make('addBranch')
                ->label('إضافة فرع')
                ->icon(Heroicon::OutlinedPlus)
                ->color('gray')
                ->url(BranchResource::getUrl('create'))
                ->visible(fn (): bool => BranchResource::canCreate()),
        ];
    }

    protected function getViewData(): array
    {
        /** @var Company $company */
        $company = $this->getRecord();
        $cutoff = today()->addDays(30);

        return [
            'company' => $company,
            'documentsCount' => $company->documents()->count(),
            'expiringDocumentsCount' => $company->documents()
                ->whereNotNull('expiry_date')
                ->whereDate('expiry_date', '<=', $cutoff)
                ->count(),
            'reportsCount' => $company->dailyReports()->count(),
            'todayReportsCount' => $company->dailyReports()
                ->whereDate('report_date', today())
                ->count(),
            'requestsCount' => $company->requests()->count(),
            'openRequestsCount' => $company->requests()
                ->where('status', 'open')
                ->count(),
            'branches' => $company->branches()
                ->withCount('warehouses')
                ->orderByDesc('is_main')
                ->orderBy('name')
                ->get(),
            'documentsUrl' => CompanyResource::getUrl('documents', ['record' => $company]),
            'reportsUrl' => CompanyResource::getUrl('reports', ['record' => $company]),
            'requestsUrl' => CompanyResource::getUrl('requests', ['record' => $company]),
            'canOpenBranch' => fn ($branch): bool => BranchResource::canEdit($branch),
        ];
    }
}
