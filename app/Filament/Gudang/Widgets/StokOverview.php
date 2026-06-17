<?php

namespace App\Filament\Gudang\Widgets;

use App\Models\Produk;
use App\Models\Restock;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

class StokOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalProduk = Produk::count();
        $stokMenipis = Produk::whereColumn('stok', '<=', 'stok_minimum')->count();
        $restockBulanIni = Restock::where('tanggal', '>=', Carbon::now()->startOfMonth())->count();

        return [
            Stat::make('Total Produk', $totalProduk)
                ->description('Produk terdaftar')
                ->descriptionIcon('heroicon-m-cube')
                ->color('info'),

            Stat::make('Stok Menipis', $stokMenipis)
                ->description('Perlu restock segera!')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('danger'),

            Stat::make('Restock Bulan Ini', $restockBulanIni)
                ->description('Total restok masuk')
                ->descriptionIcon('heroicon-m-arrow-down-tray')
                ->color('success'),
        ];
    }
}
