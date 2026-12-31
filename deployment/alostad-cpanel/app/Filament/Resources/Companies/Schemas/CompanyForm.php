<?php

namespace App\Filament\Resources\Companies\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CompanyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('البيانات الأساسية')
                ->columns(2)
                ->schema([
                    TextInput::make('name')
                        ->label('الاسم التجاري')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('legal_name')
                        ->label('الاسم القانوني / الرسمي')
                        ->maxLength(255),
                    TextInput::make('currency')
                        ->label('العملة الافتراضية')
                        ->default('SAR')
                        ->required()
                        ->length(3)
                        ->alpha()
                        ->dehydrateStateUsing(fn (?string $state): string => strtoupper((string) $state)),
                ]),
            Section::make('البيانات الضريبية والسجل التجاري')
                ->columns(2)
                ->schema([
                    TextInput::make('tax_number')
                        ->label('الرقم الضريبي')
                        ->unique(ignoreRecord: true)
                        ->maxLength(255),
                    TextInput::make('commercial_register')
                        ->label('السجل التجاري')
                        ->unique(ignoreRecord: true)
                        ->maxLength(255),
                ]),
            Section::make('بيانات التواصل')
                ->columns(2)
                ->schema([
                    TextInput::make('phone')
                        ->label('رقم الهاتف')
                        ->tel()
                        ->maxLength(255),
                    TextInput::make('email')
                        ->label('البريد الإلكتروني')
                        ->email()
                        ->maxLength(255),
                    Textarea::make('address')
                        ->label('العنوان')
                        ->rows(3)
                        ->columnSpanFull(),
                ]),
            Section::make('الشعار والحالة')
                ->columns(2)
                ->schema([
                    FileUpload::make('logo')
                        ->label('شعار المؤسسة')
                        ->image()
                        ->disk('public')
                        ->directory('companies/logos')
                        ->visibility('public')
                        ->maxSize(2048),
                    Toggle::make('is_active')
                        ->label('نشطة')
                        ->default(true),
                ]),
        ]);
    }
}
