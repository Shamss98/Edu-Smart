<?php

namespace App\Filament\Resources\Courses\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Ramsey\Uuid\Type\Time;
use SolutionForest\FilamentTranslateField\Forms\Component\Translate;

class CourseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Translate::make()
                    ->locales(['ar', 'en'])
                    ->columnSpanFull()
                    ->schema([

                        TextInput::make('title')
                            ->label('Name')
                            ->required(),
                        TextInput::make('description')
                            ->label('Description')
                            ->required(),
                    ]),
                select::make('category_id')
                    ->label('Category')
                    ->relationship('category', 'name')
                    ->required(),

                Select::make('level')
                    ->label('Level')

                    ->options([
                        'beginner' => 'Beginner',
                        'intermediate' => 'Intermediate',
                        'advanced' => 'Advanced',
                    ]),
                FileUpload::make('image')
                    ->label('Image')
                    ->disk('public')
                    ->directory('courses')
                    ->image()
                    ->visibility('public')
                    ->previewable('false')
                    ->required(),
                Toggle::make('is_published')
                    ->label('Is Published?')
                    ->default(true),

                TimePicker::make('duration')
                    ->label('Duration')
                    ->seconds(false)
                    ->required(),

                TextInput::make('slug')
                    ->label('Slug')
                    ->required(),

            ]);
    }
}
