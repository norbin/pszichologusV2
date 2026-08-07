<?php

namespace App\Filament\Resources\ServiceCosts\Pages;

use App\Filament\Resources\ServiceCosts\ServiceCostResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewServiceCost extends ViewRecord
{
    protected static string $resource = ServiceCostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
