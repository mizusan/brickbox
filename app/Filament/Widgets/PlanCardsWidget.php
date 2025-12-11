<?php

namespace App\Filament\Widgets;

use App\Models\Plan;
use Filament\Facades\Filament;
use Filament\Widgets\Widget;

class PlanCardsWidget extends Widget
{
    protected string $view = 'filament.widgets.plan-cards-widget';
    protected static ?string $panel = 'company';

    protected function getViewData(): array
    {
        return [
            'company' => Filament::auth()->user()->company,
            'plans' => Plan::all(),
        ];
    }
}
