<?php

namespace App\Filament\Resources\Articles\RelationManagers;

use App\Filament\Resources\Seos\SeoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;

class SeoRelationManager extends RelationManager
{
    protected static string $relationship = 'seo';

    protected static ?string $relatedResource = SeoResource::class;

    public function table(Table $table): Table
    {
        return $table
            ->headerActions([
                CreateAction::make(),
            ]);
    }
}
