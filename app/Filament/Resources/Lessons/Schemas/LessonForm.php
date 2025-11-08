<?php

namespace App\Filament\Resources\Lessons\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use SolutionForest\FilamentTranslateField\Forms\Component\Translate;

class LessonForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('section_id')
                    ->label('Section')
                    ->relationship('section', 'title')
                    ->required(),
                Select::make('course_id')
                    ->label('Course')
                    ->relationship('section.course', 'title')
                    ->required(),
                Translate::make()
                    ->locales(['ar', 'en'])
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('title')
                            ->label('Title')
                            ->required(),
                        MarkdownEditor::make('content')
                            ->label('Content')
                            ->required(),
                    ]),
                    FileUpload::make('video')
                    ->label('Video')
                    ->disk('public')
                    ->directory('lessons')
                    ->visibility('public')
                    ->acceptedFileTypes(['video/mp4', 'video/mpeg', 'video/quicktime', 'video/webm', 'video/ogg'])
                    ->maxSize(512000) // 500 MB
                    ->previewable(false),
                TextInput::make('order')
                    ->label('Order')
                    ->required()
                    ->numeric()
                    ->default(1),
                TimePicker::make('duration')
                    ->label('Duration')
                    ->required(),
                FileUpload::make('image')
                    ->label('Image')
                    ->disk('public')
                    ->directory('lessons')
                    ->visibility('public')
                    ->previewable(false)
                    ->required(),
                Toggle::make('in_preview')
                    ->label('In Preview')
                    ->default(false)
                    ->required(),
            ]);
    }
}
