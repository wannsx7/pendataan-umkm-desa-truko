<?php

namespace App\Filament\Widgets;

use App\Models\Umkm;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class UmkmStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total UMKM', Umkm::query()->count())
                ->description('Semua data terdaftar')
                ->icon('heroicon-o-building-storefront'),
            Stat::make('Siap didata', Umkm::query()->where('status_pendataan', Umkm::STATUS_BERSEDIA)->count())
                ->description('Sudah setuju dicatat')
                ->color('success')
                ->icon('heroicon-o-check-circle'),
            Stat::make('Belum siap didata', Umkm::query()->where('status_pendataan', Umkm::STATUS_RAGU)->count())
                ->description('Bisa diubah nanti')
                ->color('warning')
                ->icon('heroicon-o-exclamation-triangle'),
        ];
    }
}
