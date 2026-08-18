<?php

namespace App\Filament\Resources\FeatureImages\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FeatureImageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('quote')
                    ->label(__('Quote'))
                    ->options([
                        'primary_feature' => __('Primary feature image'),
                        'secondary_feature' => __('Secondary feature image'),
                        'quote_background' => __('Quote background image'),
                    ])
                    ->unique(ignoreRecord: true)
                    ->required(),
                FileUpload::make('path')
                    ->label(__('Image'))
                    ->disk('public')
                    ->directory('feature-images')
                    ->visibility('public')
                    ->image()
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->maxSize(4096)
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('alt')
                    ->label(__('Alternative text'))
                    ->maxLength(255)
                    ->columnSpanFull(),
            ]);
    }
}
