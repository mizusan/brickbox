<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\PlanCardsWidget;
use App\Models\Plan;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class Payment extends Page
{
    protected static ?string $navigationLabel = 'Subscription Payment';
    protected static ?string $title = 'Subscription Plans';
    protected static string|UnitEnum|null $navigationGroup = 'Billing';
    protected string $view = 'filament-panels::filament.pages.payment';

    public ?object $company;
    public $plans;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCurrencyDollar;

    public static function getNavigationSort(): ?int
    {
        return 10;
    }

    public function mount(): void
    {
        $user = Filament::auth()->user();
        $this->company = $user->company;
        $this->plans = Plan::all();
    }

    public static function shouldRegisterNavigation(): bool
    {
        return Filament::auth()->user()?->company !== null;
    }

    public function getHeaderWidgets(): array
    {
        return [
            PlanCardsWidget::class,
        ];
    }
}
