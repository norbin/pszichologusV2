<?php

namespace App\Filament\Resources\Homes\Schemas;

use App\Models\Image;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class HomeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label(__('Title'))
                    ->minLength(5)
                    ->maxLength(255)
                    ->required(),
                RichEditor::make('description')
                    ->label(__('Description'))
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('url')
                    ->label('URL')
                    ->url()
                    ->maxLength(255)
                    ->columnSpanFull(),
                Toggle::make('published')
                    ->label(__('Published'))
                    ->default(true)
                    ->required(),
                Repeater::make('images')
                    ->label(__('Image'))
                    ->relationship()
                    ->schema([
                        FileUpload::make('name')
                            ->label(__('Image'))
                            ->disk(Image::DISK)
                            ->directory('pages-images')
                            ->visibility('public')
                            ->image()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(2048)
                            ->required(),
                    ])
                    ->mutateRelationshipDataBeforeCreateUsing(
                        fn (array $data): array => Image::attributesFromFullPath($data['name'])
                    )
                    ->maxItems(1)
                    ->defaultItems(0)
                    ->addActionLabel(__('Add image'))
                    ->visible(fn (string $operation): bool => $operation === 'create')
                    ->columnSpanFull(),
            ]);
    }
}
