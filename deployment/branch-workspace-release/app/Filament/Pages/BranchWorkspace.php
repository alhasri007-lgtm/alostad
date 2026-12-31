<?php

namespace App\Filament\Pages;

use App\Filament\Resources\BranchReports\BranchReportResource;
use App\Filament\Resources\BranchRequests\BranchRequestResource;
use App\Filament\Resources\Branches\BranchResource;
use App\Filament\Resources\Employees\EmployeeResource;
use App\Filament\Resources\Warehouses\WarehouseResource;
use App\Models\Branch;
use App\Support\CompanyScope;
use Filament\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;

class BranchWorkspace extends Page
{
    protected static ?string $slug = 'branches/{branch}/workspace';

    protected static bool $shouldRegisterNavigation = false;

    protected string $view = 'filament.pages.branch-workspace';

    public ?Branch $branch = null;

    public function mount(int | string $branch): void
    {
        $user = auth()->user();
        $this->branch = Branch::query()
            ->where('is_active', true)
            ->findOrFail($branch);

        $canAccessAnyBranch = $user?->hasAnyRole(['system-admin', 'super_admin']) ?? false;
        $isAssigned = $user?->branchAssignments()
            ->where('branch_id', $this->branch->getKey())
            ->whereHas('branch')
            ->exists() ?? false;

        abort_unless($user && ($canAccessAnyBranch || $isAssigned), 403);

        session(['current_branch_id' => $this->branch->getKey()]);
        session()->forget('active_branch_id');
    }

    public function getTitle(): string | Htmlable
    {
        return $this->branch?->name ?? 'مساحة عمل الفرع';
    }

    public function getBreadcrumbs(): array
    {
        return [
            Dashboard::getUrl() => 'الفروع',
            '#' => $this->branch?->name ?? 'مساحة عمل الفرع',
        ];
    }

    protected function getViewData(): array
    {
        $user = auth()->user();
        $branch = $this->branch;

        abort_unless($user && $branch, 404);

        $actions = [];

        if (BranchReportResource::canViewAny()) {
            $actions[] = [
                'label' => 'التقارير',
                'description' => 'عرض تقارير الفرع ومتابعة حالتها.',
                'icon' => 'heroicon-o-document-chart-bar',
                'color' => 'blue',
                'url' => BranchReportResource::getUrl('index'),
            ];
        }

        if (BranchRequestResource::canViewAny()) {
            $actions[] = [
                'label' => 'الطلبات',
                'description' => 'متابعة الطلبات والردود المرتبطة بهذا الفرع.',
                'icon' => 'heroicon-o-chat-bubble-left-right',
                'color' => 'amber',
                'url' => BranchRequestResource::getUrl('index'),
            ];
        }

        if (WarehouseResource::canViewAny()) {
            $actions[] = [
                'label' => 'المخزون والمستودعات',
                'description' => 'عرض المستودعات المرتبطة بالفرع.',
                'icon' => 'heroicon-o-archive-box',
                'color' => 'emerald',
                'url' => WarehouseResource::getUrl('index'),
            ];
        }

        if (EmployeeResource::canViewAny()) {
            $actions[] = [
                'label' => 'الموارد البشرية',
                'description' => 'عرض العاملين المسجلين في الفرع.',
                'icon' => 'heroicon-o-users',
                'color' => 'violet',
                'url' => EmployeeResource::getUrl('index'),
            ];
        }

        if ($user->hasRole('super_admin')
            || $user->hasBranchRole('cashier', (int) $branch->getKey())) {
            $actions[] = [
                'label' => 'نقطة البيع',
                'description' => 'سيتم إتاحة عمليات البيع هنا لاحقاً.',
                'icon' => 'heroicon-o-shopping-cart',
                'color' => 'slate',
                'url' => null,
                'comingSoon' => true,
            ];
        }

        if ($user->hasRole('super_admin') && BranchResource::canEdit($branch)) {
            $actions[] = [
                'label' => 'إعدادات الفرع',
                'description' => 'تعديل بيانات الفرع وإعداداته التنظيمية.',
                'icon' => 'heroicon-o-cog-6-tooth',
                'color' => 'rose',
                'url' => BranchResource::getUrl('edit', ['record' => $branch]),
            ];
        }

        $roleLabels = $user->roles()->pluck('label')->filter();
        if ($roleLabels->isEmpty()) {
            $roleLabels = $user->branchAssignments()
                ->where('branch_id', $branch->getKey())
                ->with('roles')
                ->get()
                ->flatMap(fn ($assignment) => $assignment->roles->pluck('label'))
                ->filter()
                ->unique()
                ->values();
        }

        return [
            'branch' => $branch,
            'roleLabel' => $roleLabels->unique()->implode('، ') ?: 'مستخدم',
            'actions' => $actions,
        ];
    }
}
