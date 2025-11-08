<?php

namespace App\Filament\Resources\ActivityLogs;

use App\Filament\Resources\ActivityLogs\Pages\ListActivityLogs;
use App\Filament\Resources\ActivityLogs\Pages;
use App\Filament\Resources\ActivityLogs\Tables\ActivityLogsTable;
use App\Models\Activity;
use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ActivityLogResource extends Resource
{
    protected static ?string $model = Activity::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::DocumentText;

    protected static ?string $navigationLabel = 'Activity Logs';

    protected static ?string $recordTitleAttribute = 'description';

    protected static ?int $navigationSort = 100;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('description')
                    ->label('Description')
                    ->disabled()
                    ->columnSpanFull(),
                TextInput::make('event')
                    ->label('Event')
                    ->disabled(),
                TextInput::make('subject_type')
                    ->label('Model Type')
                    ->formatStateUsing(fn (?string $state): string => $state ? class_basename($state) : 'N/A')
                    ->disabled(),
                TextInput::make('subject_id')
                    ->label('Model ID')
                    ->disabled(),
                TextInput::make('causer.name')
                    ->label('User')
                    ->default('System')
                    ->disabled(),
                TextInput::make('created_at')
                    ->label('Date')
                    ->formatStateUsing(fn ($state) => $state ? $state->format('d-M-Y H:i:s') : '-')
                    ->disabled(),
                Textarea::make('properties.old')
                    ->label('Old Values')
                    ->formatStateUsing(fn ($state) => $state ? json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : 'No old values')
                    ->columnSpanFull()
                    ->rows(5)
                    ->disabled(),
                Textarea::make('properties.attributes')
                    ->label('New Values')
                    ->formatStateUsing(fn ($state) => $state ? json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : 'No new values')
                    ->columnSpanFull()
                    ->rows(5)
                    ->disabled(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return ActivityLogsTable::configure($table);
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
            'index' => ListActivityLogs::route('/'),
            'view' => Pages\ViewActivityLog::route('/{record}'),
        ];
    }
}
