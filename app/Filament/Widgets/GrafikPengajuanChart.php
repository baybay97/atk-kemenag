<?php

namespace App\Filament\Widgets; 

use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use App\Models\Pengajuan;

class GrafikPengajuanChart extends ChartWidget
{
    protected ?string $heading = 'Matriks Pengajuan Tahun Ini';
    
    // Mengatur lebar widget (1 kolom)
    protected int | string | array $columnSpan = 2; 
    
    protected static ?int $sort = 1;

    // --- PERBAIKAN DI SINI ---
    // Hapus kata 'static'. Properti ini harus non-static.
    protected ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $data = Trend::model(Pengajuan::class)
            ->between(
                start: now()->startOfYear(),
                end: now()->endOfYear(),
            )
            ->perMonth()
            ->count();
 
        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Pengajuan',
                    'data' => $data->map(fn (TrendValue $value) => $value->aggregate),
                    'backgroundColor' => 'rgba(34, 197, 94, 0.2)', 
                    'borderColor' => '#16a34a',
                    'fill' => true,
                    'tension' => 0.4,
                ],
            ],
            'labels' => $data->map(fn (TrendValue $value) => $value->date),
        ];
    }

    protected function getType(): string
    {
        return 'line'; 
    }
}