<?php

namespace App\Filament\Resources\Programs\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ProgramInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('user.name')
                    ->label(__('Author'))
                    ->placeholder('-'),
                TextEntry::make('title')
                    ->label(__('Title')),
                TextEntry::make('description')
                    ->label(__('Description'))
                    ->html()
                    ->columnSpanFull(),
                TextEntry::make('date')
                    ->label(__('Date'))
                    ->dateTime(),
                TextEntry::make('location')
                    ->label(__('Location'))
                    ->placeholder('-'),
                TextEntry::make('slug'),
                IconEntry::make('published')
                    ->label(__('Published'))
                    ->boolean(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
