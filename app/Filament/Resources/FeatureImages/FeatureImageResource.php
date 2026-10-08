<?php

namespace App\Filament\Resources\FeatureImages;

use App\Filament\Resources\FeatureImages\Pages\CreateFeatureImage;
use App\Filament\Resources\FeatureImages\Pages\EditFeatureImage;
use App\Filament\Resources\FeatureImages\Pages\ListFeatureImages;
use App\Filament\Resources\FeatureImages\Pages\ViewFeatureImage;
use App\Filament\Resources\FeatureImages\Schemas\FeatureImageForm;
use App\Filament\Resources\FeatureImages\Schemas\FeatureImageInfolist;
use App\Filament\Resources\FeatureImages\Tables\FeatureImagesTable;
use App\Models\FeatureImage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class FeatureImageResource extends Resource
{
    protected static ?string $model = FeatureImage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'quote';

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return __('LandingPage');
    }

    public static function getModelLabel(): string
    {
        return __('Feature image');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Feature images');
    }

    public static function form(Schema $schema): Schema
    {
        return FeatureImageForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return FeatureImageInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FeatureImagesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFeatureImages::route('/'),
            'create' => CreateFeatureImage::route('/create'),
            'view' => ViewFeatureImage::route('/{record}'),
            'edit' => EditFeatureImage::route('/{record}/edit'),
        ];
    }
}
