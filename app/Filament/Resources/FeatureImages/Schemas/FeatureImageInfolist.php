<?php

namespace App\Filament\Resources\FeatureImages\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class FeatureImageInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('quote')
                    ->label(__('Quote')),
                ImageEntry::make('path')
                    ->label(__('Image'))
                    ->disk('public')
                    ->columnSpanFull(),
                TextEntry::make('alt')
                    ->label(__('Alternative text')),
            ]);
    }
}
