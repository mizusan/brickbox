<?php

namespace App\Filament\Resources\Companies\Tables;

use Filament\Actions\Action as ActionsAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Table;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Actions\Action;

class CompaniesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('logo')->label('Logo')->size(40)->circular(),

                TextColumn::make('name')->searchable(),
                TextColumn::make('plan.name')->label('Plan')->sortable(),

                BadgeColumn::make('payment_status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'active',
                        'danger' => 'expired',
                    ])
                    ->searchable(),

                TextColumn::make('subscription_expiry')
                    ->label('Expires At')
                    ->date()
                    ->sortable(),

                TextColumn::make('email')->label('Email address')->searchable(),
                TextColumn::make('phone')->searchable(),

                TextColumn::make('created_at')->dateTime()->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')->dateTime()->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                Action::make('Subscribe')
                    ->label('Subscribe')
                    ->color('success')
                    ->icon('heroicon-o-credit-card')
                    ->action(fn($record) => redirect()->route('company.subscribe', $record->id)),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
