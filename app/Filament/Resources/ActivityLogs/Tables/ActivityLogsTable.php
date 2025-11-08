<?php

namespace App\Filament\Resources\ActivityLogs\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Actions\ViewAction;

class ActivityLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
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
                    ->formatStateUsing(fn (string $state): string => class_basename($state)),
                TextColumn::make('subject_id')
                    ->label('Model ID')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('event')
                    ->label('Event')
                    ->sortable()
                    ->searchable()
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'created' => 'success',
                        'updated' => 'warning',
                        'deleted' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('causer.name')
                    ->label('User')
                    ->sortable()
                    ->searchable()
                    ->default('System'),
                TextColumn::make('properties.old')
                    ->label('Old Values')
                    ->formatStateUsing(fn ($state) => $state ? json_encode($state, JSON_PRETTY_PRINT) : '-')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->wrap()
                    ->limit(100),
                TextColumn::make('properties.attributes')
                    ->label('New Values')
                    ->formatStateUsing(fn ($state) => $state ? json_encode($state, JSON_PRETTY_PRINT) : '-')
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
                    ->options([
                        'created' => 'Created',
                        'updated' => 'Updated',
                        'deleted' => 'Deleted',
                    ])
                    ->label('Event Type'),
                SelectFilter::make('subject_type')
                    ->label('Model Type')
                    ->options(function () {
                        $types = \App\Models\Activity::distinct()->pluck('subject_type');
                        $options = [];
                        foreach ($types as $type) {
                            if ($type) {
                                $options[$type] = class_basename($type);
                            }
                        }
                        return $options;
                    }),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                ViewAction::make(),
            ])
            ->poll('30s');
    }
}
