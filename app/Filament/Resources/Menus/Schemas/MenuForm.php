<?php

namespace App\Filament\Resources\Menus\Schemas;

use App\Filament\Resources\Menus\MenuResource;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MenuForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label(__('Name'))
                    ->maxLength(255)
                    ->required(),
                Select::make('uri')
                    ->label(__('URI'))
                    ->options(MenuResource::getUriOptions())
                    ->searchable()
                    ->helperText(__('Use a relative application path without the domain.'))
                    ->required(),
                Select::make('icon')
                    ->label(__('Icon'))
                    ->options(MenuResource::getIconOptions())
                    ->searchable()
                    ->helperText(__('Optional icon class used by the navigation.'))
                    ->placeholder(__('No icon')),
                TextInput::make('order_id')
                    ->label(__('Order'))
                    ->numeric()
                    ->minValue(0),
            ]);
    }
}
