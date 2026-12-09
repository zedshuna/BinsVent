<?php

namespace App\Filament\Resources\Transactions\Tables;

use App\Models\Product;
use App\Models\Transaction;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class TransactionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['user', 'items.product'])->latest())
            ->columns([
                TextColumn::make('invoice_code')
                    ->label('Invoice')
                    ->searchable()
                    ->copyable()
                    ->weight('bold'),

                TextColumn::make('user.name')
                    ->label('Pembeli')
                    ->searchable()
                    ->description(fn (Transaction $record): string => 'NIM: ' . ($record->user->nim ?? '-')),

                TextColumn::make('items_summary')
                    ->label('Jajanan Dibeli')
                    ->state(fn (Transaction $record): string => $record->items
                        ->map(fn ($item) => ($item->product->name ?? 'Produk') . ' (x' . $item->quantity . ')')
                        ->join(', '))
                    ->wrap(),

                TextColumn::make('total_amount')
                    ->label('Total')
                    ->formatStateUsing(fn ($state): string => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable(),

                TextColumn::make('payment_method')
                    ->label('Metode')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => strtoupper($state))
                    ->color(fn (string $state): string => $state === 'qris' ? 'info' : 'gray'),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => strtoupper($state))
                    ->color(fn (string $state): string => match ($state) {
                        'success' => 'success',
                        'pending' => 'warning',
                        'cancelled', 'expired' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('created_at')
                    ->label('Waktu Checkout')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'success' => 'Success',
                        'cancelled' => 'Cancelled',
                    ]),
                SelectFilter::make('payment_method')
                    ->label('Metode Bayar')
                    ->options([
                        'qris' => 'QRIS',
                        'cash' => 'Tunai (Cash)',
                    ]),
            ])
            ->recordActions([
                Action::make('markAsPaid')
                    ->label('Tandai Lunas')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Pembayaran Lunas')
                    ->modalDescription('Pastikan uang tunai di kotak kejujuran atau mutasi QRIS sudah sesuai sebelum menandai transaksi ini lunas.')
                    ->visible(fn (Transaction $record): bool => $record->status === 'pending')
                    ->action(function (Transaction $record): void {
                        $record->update([
                            'status' => 'success',
                            'paid_at' => now(),
                        ]);

                        Notification::make()
                            ->title('Transaksi ' . $record->invoice_code . ' ditandai lunas!')
                            ->success()
                            ->send();
                    }),

                Action::make('cancelTransaction')
                    ->label('Batalkan')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Batalkan Transaksi & Kembalikan Stok?')
                    ->modalDescription('Status transaksi akan diubah menjadi Cancelled dan stok jajanan akan otomatis dikembalikan ke katalog.')
                    ->visible(fn (Transaction $record): bool => $record->status === 'pending')
                    ->action(function (Transaction $record): void {
                        DB::transaction(function () use ($record): void {
                            foreach ($record->items as $item) {
                                Product::where('id', $item->product_id)->increment('stock', $item->quantity);
                            }

                            $record->update(['status' => 'cancelled']);
                        });

                        Notification::make()
                            ->title('Transaksi dibatalkan & stok telah dikembalikan.')
                            ->warning()
                            ->send();
                    }),

                ViewAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}