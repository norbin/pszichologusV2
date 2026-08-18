<?php

namespace App\Filament\Resources\FeatureImages\Pages;

use App\Filament\Resources\FeatureImages\FeatureImageResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditFeatureImage extends EditRecord
{
    protected static string $resource = FeatureImageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
