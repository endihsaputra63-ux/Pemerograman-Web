<?php

namespace App\Filament\Manager\Widgets;

use App\Models\Transaksi;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

class KpiCards extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $bulanIni = Carbon::now()->startOfMonth();
        $bulanLalu = Carbon::now()->subMonth()->startOfMonth();

        $revenueBulanIni = Transaksi::where('status', 'lunas')
            ->where('tanggal', '>=', $bulanIni)
            ->sum('total_harga');

        $revenueBulanLalu = Transaksi::where('status', 'lunas')
            ->whereBetween('tanggal', [$bulanLalu, $bulanIni])
            ->sum('total_harga');

        $growth = $revenueBulanLalu > 0
            ? round((($revenueBulanIni - $revenueBulanLalu) / $revenueBulanLalu) * 100, 1)
            : 0;

        $transaksiBulanIni = Transaksi::where('tanggal', '>=', $bulanIni)->count();
        $avgOrder = $transaksiBulanIni > 0 ? $revenueBulanIni / $transaksiBulanIni : 0;

        return [
            Stat::make('Revenue Bulan Ini', 'Rp ' . number_format($revenueBulanIni, 0, ',', '.'))
                ->description($growth >= 0 ? "+{$growth}% dari bulan lalu" : "{$growth}% dari bulan lalu")
                ->descriptionIcon($growth >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($growth >= 0 ? 'success' : 'danger')
                ->chart([3, 5, 7, 4, 6, 8, 7]),

            Stat::make('Transaksi Bulan Ini', $transaksiBulanIni)
                ->description('Total order')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('info'),

            Stat::make('Rata-rata Order', 'Rp ' . number_format($avgOrder, 0, ',', '.'))
                ->description('Per transaksi')
                ->descriptionIcon('heroicon-m-calculator')
                ->color('warning'),
        ];
    }
}
