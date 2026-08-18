<?php

namespace App\Filament\Resources\FeatureImages\Pages;

use App\Filament\Resources\FeatureImages\FeatureImageResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewFeatureImage extends ViewRecord
{
    protected static string $resource = FeatureImageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
