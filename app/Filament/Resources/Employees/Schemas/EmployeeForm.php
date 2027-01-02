<?php

namespace App\Filament\Resources\Employees\Schemas;

use App\Models\Branch;
use App\Models\Employee;
use App\Models\JobTitle;
use App\Models\Role;
use App\Models\User;
use App\Support\CompanyScope;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Validation\Rule;

class EmployeeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('البيانات الوظيفية')
                ->columns(2)
                ->schema([
                    Select::make('company_id')
                        ->label('المؤسسة / الشركة')
                        ->relationship('company', 'name', modifyQueryUsing: fn (Builder $query) => CompanyScope::restrict($query))
                        ->default(fn (): ?int => CompanyScope::canChooseAnyCompany() ? null : CompanyScope::currentCompanyId())
                        ->searchable()
                        ->preload()
                        ->live()
                        ->afterStateUpdated(function (Set $set): void {
                            $set('branches', []);
                            $set('warehouses', []);
                            $set('job_title_id', null);
                        })
                        ->required()
                        ->rule(fn () => CompanyScope::companyIdRule()),
                    Select::make('branches')
                        ->label('الفروع')
                        ->multiple()
                        ->relationship(
                            name: 'branches',
                            titleAttribute: 'name',
                            modifyQueryUsing: fn (Builder $query, Get $get) => filled($companyId = $get('company_id'))
                                ? CompanyScope::restrictByCompanyId($query)
                                    ->where('company_id', $companyId)
                                    ->where('is_active', true)
                                    ->orderBy('name')
                                : $query->whereRaw('1 = 0'),
                        )
                        ->searchable()
                        ->preload()
                        ->disabled(fn (Get $get): bool => blank($get('company_id')))
                        ->helperText('يمكنك اختيار فرع واحد أو أكثر، أو تركه فارغاً إذا كان الموظف مرتبطاً بمستودع فقط.'),
                    Select::make('warehouses')
                        ->label('المستودعات')
                        ->multiple()
                        ->relationship(
                            name: 'warehouses',
                            titleAttribute: 'name',
                            modifyQueryUsing: fn (Builder $query, Get $get) => filled($companyId = $get('company_id'))
                                ? CompanyScope::restrictByCompanyId($query)
                                    ->where('company_id', $companyId)
                                    ->where('is_active', true)
                                    ->orderBy('name')
                                : $query->whereRaw('1 = 0'),
                        )
                        ->searchable()
                        ->preload()
                        ->disabled(fn (Get $get): bool => blank($get('company_id')))
                        ->helperText('يمكنك اختيار مستودع واحد أو أكثر، أو ربط الموظف بفروع ومستودعات معاً.'),
                    Select::make('job_title_id')
                        ->label('المسمى الوظيفي')
                        ->options(fn (Get $get): array => JobTitle::query()
                            ->where('is_active', true)
                            ->where(fn (Builder $query) => $query
                                ->whereNull('company_id')
                                ->orWhere('company_id', $get('company_id')))
                            ->orderBy('name')
                            ->pluck('name', 'id')
                            ->all())
                        ->searchable()
                        ->preload()
                        ->required()
                        ->disabled(fn (Get $get): bool => blank($get('company_id')))
                        ->rule(fn (Get $get) => Rule::exists('job_titles', 'id')->where(
                            fn (QueryBuilder $query) => $query
                                ->where('is_active', true)
                                ->whereNull('deleted_at')
                                ->where(fn (QueryBuilder $query) => $query
                                    ->whereNull('company_id')
                                    ->orWhere('company_id', $get('company_id'))),
                        )),
                    TextInput::make('employee_number')
                        ->label('الرقم الوظيفي')
                        ->required()
                        ->maxLength(100)
                        ->rule(fn (Get $get, ?\App\Models\Employee $record) => Rule::unique('employees', 'employee_number')
                            ->where('company_id', $get('company_id'))
                            ->ignore($record?->getKey())),
                    DatePicker::make('hire_date')
                        ->label('تاريخ التعيين')
                        ->native(false),
                    Toggle::make('is_active')
                        ->label('على رأس العمل')
                        ->default(true),
                ]),
            Section::make('بيانات الموظف')
                ->columns(2)
                ->schema([
                    TextInput::make('name')
                        ->label('اسم الموظف')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('email')
                        ->label('البريد الإلكتروني')
                        ->email()
                        ->required(fn (Get $get): bool => (bool) $get('create_user_account'))
                        ->maxLength(255),
                    TextInput::make('phone')
                        ->label('رقم الهاتف')
                        ->tel()
                        ->maxLength(255),
                    DatePicker::make('id_expiry_date')
                        ->label('تاريخ انتهاء الهوية')
                        ->native(false),
                    Textarea::make('notes')
                        ->label('ملاحظات')
                        ->rows(3)
                        ->columnSpanFull(),
                ]),
            Section::make('حساب الدخول والصلاحيات')
                ->columns(2)
                ->schema([
                    Select::make('user_id')
                        ->label('حساب المستخدم')
                        ->relationship(
                            name: 'user',
                            titleAttribute: 'name',
                            modifyQueryUsing: fn (Builder $query, ?Employee $record): Builder => $query
                                ->when(
                                    ! CompanyScope::canChooseAnyCompany(),
                                    fn (Builder $q): Builder => $q->whereDoesntHave('roles', fn (Builder $r) => $r->where('name', 'system-admin')),
                                )
                                ->where(
                                    fn (Builder $q): Builder => $q
                                        ->whereDoesntHave('employee')
                                        ->when(
                                            $record?->user_id,
                                            fn (Builder $inner, int $userId): Builder => $inner->orWhere('id', $userId),
                                        ),
                                ),
                        )
                        ->searchable()
                        ->preload()
                        ->live()
                        ->afterStateUpdated(function (Set $set, ?string $state): void {
                            if (blank($state)) {
                                $set('role_ids', []);

                                return;
                            }

                            $roleIds = User::query()
                                ->find($state)
                                ?->roles()
                                ->when(! CompanyScope::canChooseAnyCompany(), fn (Builder $query) => $query->where('name', '!=', 'system-admin'))
                                ->pluck('roles.id')
                                ->map(fn ($id): string => (string) $id)
                                ->all() ?? [];

                            $set('role_ids', $roleIds);
                        })
                        ->nullable()
                        ->rule(fn () => function (string $attribute, mixed $value, \Closure $fail): void {
                            if (blank($value) || CompanyScope::canChooseAnyCompany()) {
                                return;
                            }

                            $targetUser = User::query()->find($value);

                            if ($targetUser?->hasRole('system-admin')) {
                                $fail('لا يمكن ربط هذا الحساب إلا بواسطة مدير النظام.');
                            }
                        })
                        ->unique(table: 'employees', column: 'user_id', ignoreRecord: true),
                    Toggle::make('create_user_account')
                        ->label('إنشاء حساب دخول جديد للموظف')
                        ->live()
                        ->visible(fn (string $operation, Get $get): bool => $operation === 'create' && blank($get('user_id')))
                        ->helperText('يُستخدم البريد الإلكتروني أعلاه لإنشاء حساب دخول جديد وربطه بالموظف مباشرة.'),
                    TextInput::make('account_password')
                        ->label('كلمة مرور الحساب')
                        ->password()
                        ->revealable()
                        ->minLength(8)
                        ->maxLength(255)
                        ->required(fn (Get $get): bool => (bool) $get('create_user_account'))
                        ->visible(fn (string $operation, Get $get): bool => $operation === 'create' && (bool) $get('create_user_account')),
                    CheckboxList::make('role_ids')
                        ->label('أدوار الصلاحيات')
                        ->options(fn (): array => Role::query()
                            ->when(! CompanyScope::canChooseAnyCompany(), fn (Builder $query) => $query->where('name', '!=', 'system-admin'))
                            ->orderBy('label')
                            ->pluck('label', 'id')
                            ->all())
                        ->searchable()
                        ->bulkToggleable()
                        ->columns(2)
                        ->visible(fn (Get $get): bool => filled($get('user_id')) || (bool) $get('create_user_account'))
                        ->helperText('تعكس هذه القائمة أدوار المستخدم المرتبط؛ عند ربط مستخدم جديد بدون تحديد أدوار تُطبق الأدوار الافتراضية للمسمى الوظيفي، وتغيير المستخدم لا يمسح أدوار المستخدم السابق.'),
                ]),
        ]);
    }
}
