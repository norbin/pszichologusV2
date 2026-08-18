<?php

namespace App\Filament\Resources\FeatureImages\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FeatureImagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('path')
                    ->label(__('Image'))
                    ->disk('public'),
                TextColumn::make('quote')
                    ->label(__('Quote'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('alt')
                    ->label(__('Alternative text'))
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->defaultSort('quote')
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
