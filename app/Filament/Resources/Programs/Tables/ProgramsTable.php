<?php

namespace App\Filament\Resources\Programs\Tables;

use App\Models\Program;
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
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

class ProgramsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label(__('Author'))
                    ->searchable(),
                ImageColumn::make('image')
                    ->label(__('Image'))
                    ->disk('public')
                    ->getStateUsing(fn ($record): ?string => $record->images->first()?->full_path),
                TextColumn::make('title')
                    ->label(__('Title'))
                    ->url(fn ($record) => route('programs.show', $record))
                    ->searchable(),
                TextColumn::make('subscribers_count')
                    ->label(__('Subscribers'))
                    ->counts('subscribers')
                    ->sortable()
                    ->badge()
                    ->action(
                        Action::make('viewSubscribers')
                            ->label(__('Subscribers'))
                            ->modalHeading(fn (Program $record): string => __('Subscribers for :program', ['program' => $record->title]))
                            ->modalSubmitAction(false)
                            ->modalCancelActionLabel(__('Close'))
                            ->modalContent(fn (Program $record): View => view('filament.resources.programs.tables.subscribers-modal', [
                                'subscribers' => $record->subscribers()
                                    ->orderBy('name')
                                    ->get(['users.id', 'users.name', 'users.email']),
                            ])),
                    ),
                TextColumn::make('date')
                    ->label(__('Date'))
                    ->dateTime('Y. m. d. H:i')
                    ->sortable(),
                TextColumn::make('location')
                    ->label(__('Location'))
                    ->searchable(),
                IconColumn::make('published')
                    ->label(__('Published'))
                    ->boolean(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('published')
                    ->label(__('Published')),
            ])
            ->defaultSort('date')
            ->recordActions([
                ActionGroup::make([
                    Action::make('publish')
                        ->label(__('Publish'))
                        ->icon(Heroicon::OutlinedEye)
                        ->color('success')
                        ->visible(fn (Program $record): bool => ! $record->published)
                        ->action(fn (Program $record): bool => $record->update(['published' => true])),
                    Action::make('unpublish')
                        ->label(__('Unpublish'))
                        ->icon(Heroicon::OutlinedEyeSlash)
                        ->color('warning')
                        ->visible(fn (Program $record): bool => $record->published)
                        ->action(fn (Program $record): bool => $record->update(['published' => false])),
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
