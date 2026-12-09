<?php

namespace App\Filament\Widgets;

use App\Models\Cart;
use App\Models\Product;
use App\Models\Transaction;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BinsVentStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $todayRevenue = Transaction::where('status', 'success')
            ->whereDate('paid_at', today())
            ->sum('total_amount');

        $totalRevenue = Transaction::where('status', 'success')
            ->sum('total_amount');

        $pendingCount = Transaction::where('status', 'pending')->count();
        $pendingAmount = Transaction::where('status', 'pending')->sum('total_amount');

        $activeCartUsers = Cart::distinct('user_id')->count('user_id');
        $activeCartItems = Cart::sum('quantity');

        $lowStockCount = Product::where('is_active', true)
            ->where('stock', '<=', 3)
            ->count();

        $outOfStockCount = Product::where('is_active', true)
            ->where('stock', '<', 1)
            ->count();

        return [
            Stat::make('Omzet Hari Ini', 'Rp ' . number_format($todayRevenue, 0, ',', '.'))
                ->description('Total keseluruhan: Rp ' . number_format($totalRevenue, 0, ',', '.'))
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),

            Stat::make('Transaksi Pending', $pendingCount . ' Transaksi')
                ->description('Tertunda: Rp ' . number_format($pendingAmount, 0, ',', '.'))
                ->descriptionIcon('heroicon-m-clock')
                ->color($pendingCount > 0 ? 'warning' : 'success'),

            Stat::make('Keranjang Aktif', $activeCartUsers . ' Mahasiswa')
                ->description($activeCartItems . ' pcs jajanan belum checkout')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color($activeCartUsers > 0 ? 'info' : 'gray'),

            Stat::make('Perlu Restock', $lowStockCount . ' Produk')
                ->description($outOfStockCount > 0 ? $outOfStockCount . ' produk stoknya habis (0)' : 'Semua stok aman')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($lowStockCount > 0 ? 'danger' : 'success'),
        ];
    }
}