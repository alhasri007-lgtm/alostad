<?php

namespace App\Filament\Pages;

use App\Models\Branch;
use App\Support\CompanyScope;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    public function getTitle(): string
    {
        $name = auth()->user()?->name;

        return $name ? "مرحباً، {$name}" : 'مرحباً';
    }

    public function getSubheading(): ?string
    {
        $branch = CompanyScope::activeBranch();

        return $branch
            ? "الفرع النشط: {$branch->name} — {$branch->company?->name}"
            : 'اختر فرعاً للبدء. تظهر لك الفروع المسندة إليك، ويستطيع المدير العام ومدير النظام اختيار أي فرع.';
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('selectBranch')
                ->label(CompanyScope::currentBranchId() ? 'تغيير الفرع' : 'اختيار الفرع')
                ->icon('heroicon-o-map-pin')
                ->schema([
                    Select::make('branch_id')
                        ->label('الفرع')
                        ->options(CompanyScope::availableBranchesGrouped())
                        ->searchable()
                        ->required()
                        ->default(CompanyScope::currentBranchId()),
                ])
                ->action(function (array $data): void {
                    $user = auth()->user();
                    $branchId = (int) ($data['branch_id'] ?? 0);
                    $allowed = $user && (
                        $user->hasAnyRole(['system-admin', 'super_admin'])
                        || $user->branchAssignments()->where('branch_id', $branchId)->exists()
                    );

                    abort_unless($allowed && Branch::query()->whereKey($branchId)->exists(), 403);
                    session(['active_branch_id' => $branchId]);
                    $this->redirect(static::getUrl(), navigate: true);
                }),
            Action::make('showAllBranches')
                ->label('عرض جميع الفروع')
                ->visible(fn (): bool => auth()->user()?->hasAnyRole(['system-admin', 'super_admin']) ?? false)
                ->action(function (): void {
                    session()->forget('active_branch_id');
                    $this->redirect(static::getUrl(), navigate: true);
                }),
        ];
    }
}
