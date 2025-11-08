<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget as BaseChartWidget;

class ChartWidget extends BaseChartWidget
{
    protected ?string $heading = 'Chart Widget';

    public static ?int $sort = 2;
    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Dataset 1',
                    'data' => [1, 2, 3, 4, 5],
                    'backgroundColor' => 'rgba(255, 99, 132, 0.2)',
                    'borderColor' => 'rgba(255, 99, 132, 1)',
                    'borderWidth' => 1,
                ],
                [
                    'label' => 'Dataset 2',
                    'data' => [1, 2, 3, 4, 5],
                    'backgroundColor' => 'rgba(54, 162, 235, 0.2)',
                    'borderColor' => 'rgba(54, 162, 235, 1)',
                    'borderWidth' => 1,
                ],
                [
                    'label' => 'Dataset 3',
                    'data' => [1, 2, 3, 4, 5],
                    'backgroundColor' => 'rgba(255, 206, 86, 0.2)',
                    'borderColor' => 'rgba(255, 206, 86, 1)',
                    'borderWidth' => 1,
                ],
            ],
            'labels' => [
                'January',
                'February',
                'March',
                'April',
                'May',
            ],
            'options' => [
                'scales' => [
                    'y' => [
                        'beginAtZero' => true,
                        'suggestedMax' => 5,
                    ],
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
