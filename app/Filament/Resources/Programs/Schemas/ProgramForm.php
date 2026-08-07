<?php

namespace App\Filament\Resources\Programs\Schemas;

use App\Models\Image;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProgramForm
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
                TextInput::make('title')
                    ->label(__('Title'))
                    ->minLength(5)
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->required(),
                RichEditor::make('description')
                    ->label(__('Description'))
                    ->required()
                    ->columnSpanFull(),
                DateTimePicker::make('date')
                    ->label(__('Date'))
                    ->native(false)
                    ->displayFormat('Y. m. d. H:i')
                    ->seconds(false)
                    ->required(),
                TextInput::make('location')
                    ->label(__('Location'))
                    ->maxLength(255),
                TextInput::make('slug')
                    ->disabled()
                    ->dehydrated(false)
                    ->helperText(__('The slug is generated automatically from the title.')),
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
                Section::make('SEO')
                    ->relationship('seo')
                    ->schema([
                        TextInput::make('title')
                            ->label(__('Title'))
                            ->maxLength(255),
                        TextInput::make('author')
                            ->label(__('Author'))
                            ->maxLength(255),
                        Textarea::make('description')
                            ->label(__('Description'))
                            ->columnSpanFull(),
                        Textarea::make('keywords')
                            ->label(__('Keywords'))
                            ->columnSpanFull(),
                        TextInput::make('robots')
                            ->label(__('Robots'))
                            ->maxLength(255),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
