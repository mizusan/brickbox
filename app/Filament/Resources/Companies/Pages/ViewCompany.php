<?php

namespace App\Filament\Resources\Companies\Pages;

use App\Filament\Resources\Companies\CompanyResource;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewCompany extends ViewRecord
{
    protected static string $resource = CompanyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
            Action::make('Subscribe')
                ->visible(fn($record) => $record->status === 'pending')
                ->color('success')
                ->icon('heroicon-o-credit-card')
                ->url(fn($record) => route('company.subscribe', $record->id)),

            Action::make('Renew')
                ->visible(fn($record) => $record->status === 'expired')
                ->color('warning')
                ->icon('heroicon-o-arrow-path')
                ->url(fn($record) => route('company.subscribe', $record->id)),
        ];
    }
}
