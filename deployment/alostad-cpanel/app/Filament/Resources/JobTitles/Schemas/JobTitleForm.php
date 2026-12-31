<?php

namespace App\Filament\Resources\JobTitles\Schemas;

use App\Support\CompanyScope;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Validation\Rule;

class JobTitleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('بيانات المسمى الوظيفي')
                ->columns(2)
                ->schema([
                    Select::make('company_id')
                        ->label('المؤسسة (اختياري)')
                        ->relationship('company', 'name', modifyQueryUsing: fn (\Illuminate\Database\Eloquent\Builder $query) => CompanyScope::restrict($query))
                        ->default(fn (): ?int => CompanyScope::canChooseAnyCompany() ? null : CompanyScope::currentCompanyId())
                        ->required(fn (): bool => ! CompanyScope::canChooseAnyCompany())
                        ->rule(fn () => CompanyScope::companyIdRule())
                        ->searchable()
                        ->preload()
                        ->placeholder('مسمى مشترك لكل المؤسسات'),
                    TextInput::make('name')
                        ->label('المسمى الوظيفي')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('code')
                        ->label('الرمز')
                        ->required()
                        ->maxLength(100)
                        ->rule(fn (Get $get, ?\App\Models\JobTitle $record) => Rule::unique('job_titles', 'code')
                            ->where(fn (QueryBuilder $query) => filled($get('company_id'))
                                ? $query->where('company_id', $get('company_id'))
                                : $query->whereNull('company_id'))
                            ->ignore($record?->getKey())),
                    Textarea::make('description')
                        ->label('الوصف')
                        ->rows(3)
                        ->columnSpanFull(),
                    CheckboxList::make('defaultRoles')
                        ->label('الأدوار الافتراضية للموظف')
                        ->relationship(
                            titleAttribute: 'label',
                            modifyQueryUsing: fn (\Illuminate\Database\Eloquent\Builder $query) => CompanyScope::canChooseAnyCompany()
                                ? $query
                                : $query->where('name', '!=', 'system-admin'),
                        )
                        ->searchable()
                        ->bulkToggleable()
                        ->columns(2)
                        ->columnSpanFull(),
                    Toggle::make('is_active')
                        ->label('نشط')
                        ->default(true),
                ]),
        ]);
    }
}
