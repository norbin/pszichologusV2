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
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MenuResource extends Resource
{
    protected static ?string $model = Menu::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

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
            'fa-home' => __('Home').' (fa-home)',
            'fa-file' => __('Page').' (fa-file)',
            'fa-newspaper' => __('Article').' (fa-newspaper)',
            'fa-calendar' => __('Event').' (fa-calendar)',
            'fa-star' => __('Review').' (fa-star)',
            'fa-user' => __('User').' (fa-user)',
            'fa-users' => __('Users').' (fa-users)',
            'fa-envelope' => __('Message').' (fa-envelope)',
            'fa-bars' => __('Menu').' (fa-bars)',
            'fa-link' => __('Link').' (fa-link)',
            'fa-image' => __('Image').' (fa-image)',
            'fa-cog' => __('Settings').' (fa-cog)',
        ];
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
