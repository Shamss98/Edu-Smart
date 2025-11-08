<?php

namespace App\Filament\Resources\Enrollments\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

use function Laravel\Prompts\select;

class EnrollmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                select::make('user_id')
                ->relationship('user', 'name')
                ->required(),
                select::make('course_id')
                    ->relationship('course', 'title')
                    ->required(),
                DateTimePicker::make('enrolled_at'),
                Select::make('status')
                    ->options(['completed' => 'Completed', 'in_progress' => 'In progress', 'not_started' => 'Not started'])
                    ->default('not_started')
                    ->required(),
                TextInput::make('progress'),
            ]);
    }
}
