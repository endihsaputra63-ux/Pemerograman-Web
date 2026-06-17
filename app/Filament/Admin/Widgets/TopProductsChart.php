<?php

namespace App\Filament\Admin\Widgets;

use App\Models\DetailTransaksi;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class TopProductsChart extends ChartWidget
{
    protected ?string $heading = 'Produk Terlaris';
    protected static ?int $sort = 3;
    protected ?string $maxHeight = '300px';
    protected int|string|array $columnSpan = 1;

    protected function getData(): array
    {
        $topProducts = DetailTransaksi::select('id_produk', DB::raw('SUM(jumlah) as total_terjual'))
            ->groupBy('id_produk')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->with('produk')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Unit Terjual',
                    'data' => $topProducts->pluck('total_terjual')->toArray(),
                    'backgroundColor' => [
                        '#f97316', '#3b82f6', '#10b981', '#f59e0b', '#8b5cf6',
                    ],
                ],
            ],
            'labels' => $topProducts->map(fn($item) => $item->produk?->nama_produk ?? 'N/A')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
