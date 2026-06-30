<?php

namespace App\Filament\Resources\Reviews\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ReviewInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('user.name')
                    ->label(__('Author')),
                TextEntry::make('anonymous_name')
                    ->label(__('Anonymous name'))
                    ->placeholder('-'),
                TextEntry::make('rating')
                    ->label(__('Rating')),
                IconEntry::make('is_anonymous')
                    ->label(__('Anonymous'))
                    ->boolean(),
                IconEntry::make('published')
                    ->label(__('Published'))
                    ->boolean(),
                TextEntry::make('content')
                    ->label(__('Content'))
                    ->html()
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
