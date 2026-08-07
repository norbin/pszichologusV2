<?php

namespace App\Filament\Resources\ServiceCosts\Pages;

use App\Filament\Resources\ServiceCosts\ServiceCostResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditServiceCost extends EditRecord
{
    protected static string $resource = ServiceCostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
