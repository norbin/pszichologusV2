<?php

namespace App\Filament\Resources\FeatureImages\Pages;

use App\Filament\Resources\FeatureImages\FeatureImageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFeatureImages extends ListRecords
{
    protected static string $resource = FeatureImageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
