<?php

namespace App\Filament\Resources\Articles\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ArticleInfolist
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
                TextEntry::make('content')
                    ->label(__('Content'))
                    ->html()
                    ->columnSpanFull(),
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
