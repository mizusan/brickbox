<?php

namespace App\Filament\Resources\Companies\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Schema;

class CompanyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->required(),
                TextInput::make('email')->label('Email address')->email(),
                TextInput::make('phone')->tel(),
                TextInput::make('address'),

                Select::make('plan_id')
                    ->relationship('plan', 'name')
                    ->label('Plan')
                    ->searchable()
                    ->required(),

                Select::make('payment_status')
                    ->options([
                        'pending' => 'Pending',
                        'active' => 'Active',
                        'expired' => 'Expired',
                    ])
                    ->default('pending')
                    ->required(),

                DatePicker::make('subscription_expiry')
                    ->label('Subscription Expires At')
                    ->default(now()->addYear())
                    ->dehydrated(false)
                    ->disabled()
                    ->helperText('Automatically updated after successful payment'),

                TextInput::make('subdomain')
                    ->label('Company Subdomain')
                    ->unique(ignoreRecord: true)
                    ->placeholder('example → wizaura, skyline, abc')
                    ->afterStateUpdated(function ($state, $set) {
                        $clean = strtolower($state);
                        $clean = str_replace(['http://', 'https://'], '', $clean);
                        $clean = str_replace('.brickbox.local', '', $clean);
                        $clean = preg_replace('/[^a-z0-9]/', '', $clean);
                        $set('subdomain', $clean);
                    })
                    ->helperText('Final URL will be: https://{subdomain}.brickbox.local')
                    ->required(),

                ColorPicker::make('color')
                    ->label('Brand Color')
                    ->default('#4997D3'),

                FileUpload::make('logo')
                    ->image()
                    ->directory('company-logos')
                    ->imageEditor()
                    ->maxSize(2048)
                    ->nullable(),
            ]);
    }
}
