<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use SolutionForest\FilamentTranslateField\Forms\Component\Translate;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Translate::make()
                    ->locales(['ar', 'en'])
                    ->columnSpanFull()
                    ->schema([

                        TextInput::make('name')
                            ->label('Name')
                            ->required(),

                        Textarea::make('description')
                            ->label('Description')
                            ->required(),


                    ]),

                TextInput::make('slug')
                    ->label('Slug')
                    ->required(),


                FileUpload::make('image')
                    ->label('Image')
                    ->disk('public')
                    ->directory('categories')
                    ->image()
                    ->visibility('public')
                    ->previewable(false)
                    ->required(),


                Toggle::make('is_active')
                    ->label('Status')
                    ->default(true),
            ]);
    }
}
