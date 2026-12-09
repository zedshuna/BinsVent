<?php

namespace App\Filament\Resources\Transactions\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('invoice_code')
                    ->required(),
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                TextInput::make('total_amount')
                    ->required()
                    ->numeric(),
                Select::make('payment_method')
                    ->options(['qris' => 'Qris', 'cash' => 'Cash'])
                    ->default('qris')
                    ->required(),
                Select::make('status')
                    ->options([
            'pending' => 'Pending',
            'success' => 'Success',
            'cancelled' => 'Cancelled',
            'expired' => 'Expired',
        ])
                    ->default('pending')
                    ->required(),
                DateTimePicker::make('paid_at'),
            ]);
    }
}
