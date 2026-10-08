<?php

namespace App\Filament\Resources\Menus;

use App\Filament\Resources\Menus\Pages\CreateMenu;
use App\Filament\Resources\Menus\Pages\EditMenu;
use App\Filament\Resources\Menus\Pages\ListMenus;
use App\Filament\Resources\Menus\Pages\ViewMenu;
use App\Filament\Resources\Menus\Schemas\MenuForm;
use App\Filament\Resources\Menus\Schemas\MenuInfolist;
use App\Filament\Resources\Menus\Tables\MenusTable;
use App\Models\Menu;
use App\Service\MenuService;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class MenuResource extends Resource
{
    protected static ?string $model = Menu::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return __('LandingPage');
    }

    public static function getModelLabel(): string
    {
        return __('Menu');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Menus');
    }

    /**
     * @return array<string, string>
     */
    public static function getIconOptions(): array
    {
        return [
            'arrow-down' => 'arrow-down',
            'bars3' => 'bars3',
            'bars4' => 'bars4',
            'book-open' => 'book-open',
            'check-circle' => 'check-circle',
            'computer-desktop' => 'computer-desktop',
            'document-chart-bar' => 'document-chart-bar',
            'edit' => 'edit',
            'envelope' => 'envelope',
            'landingpage' => 'landingpage',
            'link-arrow' => 'link-arrow',
            'moon' => 'moon',
            'newspaper' => 'newspaper',
            'phone' => 'phone',
            'review' => 'review',
            'spin' => 'spin',
            'sun' => 'sun',
            'trash' => 'trash',
            'users' => 'users',
            'wrench-screwdriver' => 'wrench-screwdriver',
            'x-circle' => 'x-circle',
            'x-mark' => 'x-mark',
        ];
    }

    public static function getUriOptions(): array
    {
        $path_options = new MenuService;

        return $path_options->options();
    }

    public static function form(Schema $schema): Schema
    {
        return MenuForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return MenuInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MenusTable::configure($table);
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
            'index' => ListMenus::route('/'),
            'create' => CreateMenu::route('/create'),
            'view' => ViewMenu::route('/{record}'),
            'edit' => EditMenu::route('/{record}/edit'),
        ];
    }
}
