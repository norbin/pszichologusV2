<?php

namespace App\Filament\Resources\ServiceCosts;

use App\Filament\Resources\ServiceCosts\Pages\CreateServiceCost;
use App\Filament\Resources\ServiceCosts\Pages\EditServiceCost;
use App\Filament\Resources\ServiceCosts\Pages\ListServiceCosts;
use App\Filament\Resources\ServiceCosts\Pages\ViewServiceCost;
use App\Filament\Resources\ServiceCosts\Schemas\ServiceCostForm;
use App\Filament\Resources\ServiceCosts\Schemas\ServiceCostInfolist;
use App\Filament\Resources\ServiceCosts\Tables\ServiceCostsTable;
use App\Models\ServiceCost;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ServiceCostResource extends Resource
{
    protected static ?string $model = ServiceCost::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?int $navigationSort = 5;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return __('Content');
    }

    public static function getModelLabel(): string
    {
        return __('Service cost');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Service costs');
    }

    public static function form(Schema $schema): Schema
    {
        return ServiceCostForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ServiceCostInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ServiceCostsTable::configure($table);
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
            'index' => ListServiceCosts::route('/'),
            'create' => CreateServiceCost::route('/create'),
            'view' => ViewServiceCost::route('/{record}'),
            'edit' => EditServiceCost::route('/{record}/edit'),
        ];
    }
}
