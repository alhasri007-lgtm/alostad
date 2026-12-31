<?php

namespace App\Filament\Resources\Branches\Schemas;

use App\Support\CompanyScope;
use App\Models\Branch;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rule;

class BranchForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('بيانات الفرع')
                ->columns(2)
                ->schema([
                    Select::make('company_id')
                        ->label('المؤسسة / الشركة')
                        ->relationship('company', 'name', modifyQueryUsing: fn (\Illuminate\Database\Eloquent\Builder $query) => CompanyScope::restrict($query))
                        ->default(fn (): ?int => CompanyScope::canChooseAnyCompany() ? null : CompanyScope::currentCompanyId())
                        ->searchable()
                        ->preload()
                        ->required()
                        ->rule(fn () => CompanyScope::companyIdRule()),
                    TextInput::make('name')
                        ->label('اسم الفرع')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('code')
                        ->label('رمز الفرع')
                        ->required()
                        ->maxLength(100)
                        ->rule(fn (Get $get, ?Branch $record) => Rule::unique('branches', 'code')
                            ->where('company_id', $get('company_id'))
                            ->ignore($record?->getKey())),
                    TextInput::make('phone')
                        ->label('رقم الهاتف')
                        ->tel()
                        ->maxLength(255),
                    Textarea::make('address')
                        ->label('العنوان')
                        ->rows(3)
                        ->columnSpanFull(),
                    Toggle::make('is_main')
                        ->label('الفرع الرئيسي')
                        ->default(false),
                    Toggle::make('is_active')
                        ->label('نشط')
                        ->default(true),
                ]),
        ]);
    }
}
