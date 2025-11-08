<?php

namespace App\Filament\Widgets;

use Activity;
use App\Models\Activity as ModelsActivity;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class ActivityLogs extends TableWidget
{
    protected int | string | array $columnSpan = 'full';

    public static ?int $sort = 3;

    public function table(Table $table): Table
    {
        return $table
            ->query(fn(): Builder => ModelsActivity::query())
            ->columns([
                TextColumn::make('id')
                    ->label('#ID')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('description')
                    ->label('Description')
                    ->sortable()
                    ->searchable()
                    ->wrap()
                    ->limit(50),
                TextColumn::make('subject_type')
                    ->label('Model Type')
                    ->sortable()
                    ->searchable()
                    ->badge()
                    ->formatStateUsing(fn(string $state): string => class_basename($state)),
                TextColumn::make('subject_id')
                    ->label('Model ID')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('event')
                    ->label('Event')
                    ->sortable()
                    ->searchable()
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'created' => 'success',
                        'updated' => 'warning',
                        'deleted' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('causer.name')
                    ->label('User')
                    ->searchable()
                    ->default('System'),
                TextColumn::make('properties.old')
                    ->label('Old Values')
                    ->formatStateUsing(fn($state) => $state ? json_encode($state, JSON_PRETTY_PRINT) : '-')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->wrap()
                    ->limit(100),
                TextColumn::make('properties.attributes')
                    ->label('New Values')
                    ->formatStateUsing(fn($state) => $state ? json_encode($state, JSON_PRETTY_PRINT) : '-')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->wrap()
                    ->limit(100),
                TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('d-M-Y H:i:s')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('event')
                    ->label('Event')
                    ->options([
                        'created' => 'Created',
                        'updated' => 'Updated',
                        'deleted' => 'Deleted',
                    ])
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                Action::make('Refresh')
                ->label('Refresh')
                ->icon('heroicon-o-arrow-path')
                ->color('secondary')
                ->action(fn() => $this->resettable()),
            ]);
    }
}
