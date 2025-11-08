<?php

namespace App\Filament\Resources\Sections\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use SolutionForest\FilamentTranslateField\Forms\Component\Translate;

class SectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('course_id')
                    ->label('Course')
                    ->relationship('course', 'title')
                    ->required(),
                Translate::make()
                    ->locales(['ar', 'en'])
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('title')
                            ->label('Title')
                            ->required(),
                    ]),
                    
                TextInput::make('order')
                    ->label('Order')
                    ->required()
                    ->numeric()
                    ->default(0),
                TimePicker::make('duration')
                    ->label('Duration')
                    ->required(),
                Toggle::make('is_locked')
                    ->label('Is Locked')
                    ->default(true)
                    ->required(),
            ]);
    }
}
