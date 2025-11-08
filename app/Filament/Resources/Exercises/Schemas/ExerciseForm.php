<?php

namespace App\Filament\Resources\Exercises\Schemas;

use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use League\CommonMark\Input\MarkdownInput;
use SolutionForest\FilamentTranslateField\Forms\Component\Translate;

class ExerciseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Select::make('lesson_id')
                    ->label('Lesson')
                    ->relationship('lesson', 'title')
                    ->required(),

                Translate::make()
                    ->locales(['ar', 'en'])
                    ->columnSpanFull()
                    ->schema([

                        Select::make('type')
                            ->label('Type')
                            ->options([
                                'multiple_choice' => 'Multiple Choice',
                                'true_false' => 'True / False',
                                'text' => 'Text Answer',
                            ])
                            ->required(),

                        MarkdownEditor::make('question')
                            ->label('Question')
                            ->required(),

                        TextInput::make('answer')
                            ->label('Correct Answer')
                            ->required(),

                        KeyValue::make('options')
                            ->label('Options')
                            ->keyLabel('Option Key')
                            ->valueLabel('Option Text')
                            ->visible(fn (callable $get) => $get('type') === 'multiple_choice')
                            ->default([])
                            ->dehydrateStateUsing(fn ($state) => is_array($state) ? $state : [])
                            
                    ]),
            ]);
    }
}
