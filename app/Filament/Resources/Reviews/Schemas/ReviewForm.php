<?php

namespace App\Filament\Resources\Reviews\Schemas;

use App\Models\Image;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class ReviewForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label(__('Author'))
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->default(fn (): ?int => auth()->id())
                    ->required(),
                RichEditor::make('content')
                    ->label(__('Content'))
                    ->required()
                    ->columnSpanFull(),
                Select::make('rating')
                    ->label(__('Rating'))
                    ->options([
                        1 => '1',
                        2 => '2',
                        3 => '3',
                        4 => '4',
                        5 => '5',
                    ])
                    ->default(5)
                    ->required(),
                Toggle::make('is_anonymous')
                    ->label(__('Anonymous'))
                    ->live(),
                TextInput::make('anonymous_name')
                    ->label(__('Anonymous name'))
                    ->maxLength(255)
                    ->required(fn (Get $get): bool => (bool) $get('is_anonymous'))
                    ->visible(fn (Get $get): bool => (bool) $get('is_anonymous')),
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
