<?php

namespace App\Filament\Resources\ServiceCosts\Pages;

use App\Filament\Resources\ServiceCosts\ServiceCostResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListServiceCosts extends ListRecords
{
    protected static string $resource = ServiceCostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
