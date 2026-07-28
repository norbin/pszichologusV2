<?php

namespace App\Filament\Resources\Seos\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SeoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title'),
                Textarea::make('description')
                    ->columnSpanFull(),
                Textarea::make('keywords')
                    ->columnSpanFull(),
                FileUpload::make('image')
                    ->image(),
                TextInput::make('author'),
                TextInput::make('robots'),
                TextInput::make('seoable_id')
                    ->numeric(),
                TextInput::make('seoable_type'),
            ]);
    }
}
