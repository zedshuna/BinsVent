<?php

namespace App\Filament\Resources\Carts\Tables;

use App\Models\Cart;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CartsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['user', 'product'])->latest('updated_at'))
            ->columns([
                TextColumn::make('user.name')
                    ->label('Mahasiswa')
                    ->searchable()
                    ->description(fn (Cart $record): string => 'NIM: ' . ($record->user->nim ?? '-')),

                TextColumn::make('product.name')
                    ->label('Jajanan di Keranjang')
                    ->searchable(),

                TextColumn::make('quantity')
                    ->label('Jumlah')
                    ->suffix(' pcs')
                    ->sortable(),

                TextColumn::make('subtotal')
                    ->label('Estimasi Total')
                    ->state(fn (Cart $record): int => ($record->product->price ?? 0) * $record->quantity)
                    ->formatStateUsing(fn ($state): string => 'Rp ' . number_format($state, 0, ',', '.')),

                TextColumn::make('updated_at')
                    ->label('Aktivitas Terakhir')
                    ->since()
                    ->sortable(),
            ])
            ->recordActions([
                DeleteAction::make()->label('Hapus'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}