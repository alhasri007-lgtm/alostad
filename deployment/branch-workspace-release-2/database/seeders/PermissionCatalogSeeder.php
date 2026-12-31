<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class PermissionCatalogSeeder extends Seeder
{
    public const MODULES = [
        'companies' => 'المؤسسات والشركات',
        'documents' => 'مستندات المؤسسات',
        'branches' => 'الفروع',
        'warehouses' => 'المستودعات',
        'employees' => 'العاملون',
        'job_titles' => 'المسميات الوظيفية',
        'roles' => 'الأدوار والصلاحيات',
        'users' => 'المستخدمون',
        'requests' => 'الطلبات',
        'reports' => 'التقارير',
    ];

    public function run(): void
    {
        $actions = [
            'viewAny' => 'عرض القائمة',
            'view' => 'عرض التفاصيل',
            'create' => 'إضافة',
            'update' => 'تعديل',
            'delete' => 'حذف',
        ];

        foreach (self::MODULES as $module => $label) {
            foreach ($actions as $action => $actionLabel) {
                Permission::query()->updateOrCreate(
                    ['name' => "{$module}.{$action}", 'guard_name' => 'web'],
                    ['label' => "{$actionLabel} {$label}", 'module' => $module],
                );
            }
        }

        $permissions = Permission::query()->get();

        $systemAdmin = Role::query()->updateOrCreate(['name' => 'system-admin', 'guard_name' => 'web'], [
            'label' => 'مدير النظام',
            'description' => 'صلاحية كاملة لإدارة النظام.',
        ]);
        $systemAdmin->syncPermissions($permissions);

        $generalManager = Role::query()->updateOrCreate(['name' => 'super_admin', 'guard_name' => 'web'], [
            'label' => 'المدير العام',
            'description' => 'مشاهدة البيانات العامة، إدارة الفروع، متابعة الطلبات واعتماد التقارير.',
        ]);
        $generalManager->syncPermissions($permissions->whereIn('name', [
            'companies.viewAny', 'companies.view',
            'documents.viewAny', 'documents.view',
            'branches.viewAny', 'branches.view', 'branches.create', 'branches.update',
            'warehouses.viewAny', 'warehouses.view',
            'employees.viewAny', 'employees.view',
            'requests.viewAny', 'requests.view', 'requests.create', 'requests.update',
            'reports.viewAny', 'reports.view',
        ]));

        $branchManager = Role::query()->updateOrCreate(['name' => 'branch_manager', 'guard_name' => 'web'], [
            'label' => 'مدير فرع',
            'description' => 'إدارة طلبات وتقارير الفرع، وعرض المستودعات والعاملين المسندين إليه.',
        ]);
        $branchManager->syncPermissions($permissions->whereIn('name', [
            'branches.viewAny', 'branches.view',
            'requests.viewAny', 'requests.view', 'requests.create', 'requests.update',
            'reports.viewAny', 'reports.view', 'reports.create', 'reports.update',
            'warehouses.viewAny', 'warehouses.view',
            'employees.viewAny', 'employees.view',
        ]));
    }
}
