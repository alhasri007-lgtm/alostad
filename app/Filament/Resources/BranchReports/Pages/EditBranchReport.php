<?php

namespace App\Filament\Resources\BranchReports\Pages;

use App\Filament\Resources\BranchReports\BranchReportResource;
use Filament\Resources\Pages\EditRecord;

class EditBranchReport extends EditRecord
{
    protected static string $resource = BranchReportResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
