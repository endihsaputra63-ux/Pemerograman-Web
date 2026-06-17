<?php

namespace App\Filament\Kasir\Widgets;

use App\Models\Transaksi;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

class PenjualanHariIni extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $today = Carbon::today();
        $penjualanHariIni = Transaksi::whereDate('tanggal', $today)->where('status', 'lunas')->sum('total_harga');
        $transaksiHariIni = Transaksi::whereDate('tanggal', $today)->count();

        return [
            Stat::make('Penjualan Hari Ini', 'Rp ' . number_format($penjualanHariIni, 0, ',', '.'))
                ->description('Total pendapatan hari ini')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success')
                ->chart([4, 7, 3, 5, 6, 3, 7]),

            Stat::make('Transaksi Hari Ini', $transaksiHariIni)
                ->description('Jumlah transaksi')
                ->descriptionIcon('heroicon-m-receipt-percent')
                ->color('info'),
        ];
    }
}
