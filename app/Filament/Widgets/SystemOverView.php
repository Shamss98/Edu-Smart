<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Course;
use App\Models\Exercise;
use App\Models\Lesson;
use App\Models\Section;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SystemOverView extends StatsOverviewWidget
{
    protected int | string | array $columnSpan = 'full';
    
    public static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Users', User::count())
                ->description('Registered users')
                ->descriptionIcon('heroicon-o-user-group')
                ->color('success'),
            Stat::make('Categories', Category::count())
                ->description('Available categories')
                ->descriptionIcon('heroicon-o-rectangle-stack')
                ->color('info'),
            Stat::make('Courses', Course::count())
                ->description('Courses available')
                ->descriptionIcon('heroicon-o-academic-cap')
                ->color('warning'),
            Stat::make('Sections', Section::count())
                ->description('Sections available')
                ->descriptionIcon('heroicon-o-academic-cap')
                ->color('danger'),
            Stat::make('Lessons', Lesson::count())
                ->description('Lessons available')
                ->descriptionIcon('heroicon-o-check-circle')
                ->color('secondary'),
            Stat::make('Exercises', Exercise::count())
            ->description('Exercises available')
            ->descriptionIcon('heroicon-o-check-circle')
            ->color('secondary'),

        ];
    }
}
