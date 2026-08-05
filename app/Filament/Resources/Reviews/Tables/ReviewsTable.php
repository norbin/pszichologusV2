<?php

namespace App\Filament\Resources\Reviews\Tables;

use App\Models\Review;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Collection;

class ReviewsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label(__('Author'))
                    ->searchable(),
                TextColumn::make('rating')
                    ->label(__('Rating'))
                    ->sortable(),
                ImageColumn::make('image')
                    ->label(__('Image'))
                    ->disk('public')
                    ->getStateUsing(fn ($record): ?string => $record->images->first()?->full_path),
                IconColumn::make('is_anonymous')
                    ->label(__('Anonymous'))
                    ->boolean(),
                IconColumn::make('published')
                    ->label(__('Published'))
                    ->boolean(),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('is_anonymous')
                    ->label(__('Anonymous')),
                TernaryFilter::make('published')
                    ->label(__('Published')),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                ActionGroup::make([
                    Action::make('publish')
                        ->label(__('Publish'))
                        ->icon(Heroicon::OutlinedEye)
                        ->color('success')
                        ->visible(fn (Review $record): bool => ! $record->published)
                        ->action(fn (Review $record): bool => $record->update(['published' => true])),
                    Action::make('unpublish')
                        ->label(__('Unpublish'))
                        ->icon(Heroicon::OutlinedEyeSlash)
                        ->color('warning')
                        ->visible(fn (Review $record): bool => $record->published)
                        ->action(fn (Review $record): bool => $record->update(['published' => false])),
                    EditAction::make(),
                    DeleteAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('publish')
                        ->label(__('Publish'))
                        ->icon(Heroicon::OutlinedEye)
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function (Collection $records): void {
                            $records->each->update([
                                'published' => true,
                            ]);
                        }),
                    BulkAction::make('unpublish')
                        ->label(__('Unpublish'))
                        ->icon(Heroicon::OutlinedEyeSlash)
                        ->color('warning')
                        ->requiresConfirmation()
                        ->action(function (Collection $records): void {
                            $records->each->update([
                                'published' => false,
                            ]);
                        }),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
