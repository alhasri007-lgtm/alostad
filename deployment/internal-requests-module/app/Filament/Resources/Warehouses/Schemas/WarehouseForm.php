<?php

namespace App\Filament\Resources\Warehouses\Schemas;

use App\Models\Warehouse;
use App\Support\CompanyScope;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;

class WarehouseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('بيانات المستودع')
                ->columns(2)
                ->schema([
                    Select::make('company_id')
                        ->label('المؤسسة / الشركة')
                        ->relationship('company', 'name', modifyQueryUsing: fn (\Illuminate\Database\Eloquent\Builder $query) => CompanyScope::restrict($query))
                        ->default(fn (): ?int => CompanyScope::canChooseAnyCompany() ? null : CompanyScope::currentCompanyId())
                        ->searchable()
                        ->preload()
                        ->live()
                        ->afterStateUpdated(fn (Set $set) => $set('branches', []))
                        ->required()
                        ->rule(fn () => CompanyScope::companyIdRule()),
                    Select::make('branches')
                        ->label('الفروع التي يخدمها المستودع')
                        ->multiple()
                        ->relationship(
                            'branches',
                            'name',
                            modifyQueryUsing: fn (Builder $query, Get $get): Builder => $query
                                ->where('company_id', $get('company_id') ?? 0),
                        )
                        ->default(fn (): array => CompanyScope::currentBranchId() ? [CompanyScope::currentBranchId()] : [])
                        ->searchable()
                        ->preload()
                        ->required()
                        ->disabled(fn (Get $get): bool => blank($get('company_id')))
                        ->rule(fn (Get $get) => Rule::exists('branches', 'id')->where('company_id', $get('company_id') ?? 0)),
                    TextInput::make('name')
                        ->label('اسم المستودع')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('code')
                        ->label('رمز المستودع')
                        ->required()
                        ->maxLength(100)
                        ->rule(fn (Get $get, ?Warehouse $record) => Rule::unique('warehouses', 'code')
                            ->where('company_id', $get('company_id'))
                            ->ignore($record?->getKey())),
                    TextInput::make('location')
                        ->label('الموقع')
                        ->maxLength(255),
                    Toggle::make('is_active')
                        ->label('نشط')
                        ->default(true),
                ]),
        ]);
    }
}
