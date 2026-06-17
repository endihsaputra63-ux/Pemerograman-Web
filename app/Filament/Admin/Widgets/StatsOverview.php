<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Produk;
use App\Models\Supplier;
use App\Models\Transaksi;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalPenjualan = Transaksi::where('status', 'lunas')->sum('total_harga');
        $totalTransaksi = Transaksi::count();
        $totalProduk = Produk::count();
        $totalSupplier = Supplier::count();
        $totalUser = User::count();

        return [
            Stat::make('Total Penjualan', 'Rp ' . number_format($totalPenjualan, 0, ',', '.'))
                ->description('Seluruh transaksi lunas')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success')
                ->chart([7, 3, 4, 5, 6, 3, 5]),

            Stat::make('Total Produk', $totalProduk)
                ->description('Produk terdaftar')
                ->descriptionIcon('heroicon-m-cube')
                ->color('info'),

            Stat::make('Total Supplier', $totalSupplier)
                ->description('Supplier aktif')
                ->descriptionIcon('heroicon-m-truck')
                ->color('warning'),

            Stat::make('Total User', $totalUser)
                ->description('Pengguna terdaftar')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),

            Stat::make('Total Transaksi', $totalTransaksi)
                ->description('Semua transaksi')
                ->descriptionIcon('heroicon-m-clipboard-document-list')
                ->color('success'),
        ];
    }
}
