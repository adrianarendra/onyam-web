<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Enums\StatusPesanan;
use App\Filament\Resources\Orders\OrderResource;
use Closure;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class ListOrders extends ListRecords
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Catat PO'),
        ];
    }

    /**
     * @return array<string, Tab>
     */
    public function getTabs(): array
    {
        return [
            'semua' => $this->buatTab('Semua', 'semua', Heroicon::OutlinedQueueList, 'gray'),
            'belum_bayar' => $this->buatTab('Belum Bayar', 'belum_bayar', Heroicon::OutlinedClock, 'warning'),
            'lunas' => $this->buatTab('Lunas', 'lunas', Heroicon::OutlinedCheckBadge, 'success'),
            'ambil_hari_ini' => $this->buatTab('Ambil Hari Ini', 'ambil_hari_ini', Heroicon::OutlinedTruck, 'info'),
            'dibatalkan' => $this->buatTab('Dibatalkan', 'dibatalkan', Heroicon::OutlinedXCircle, 'danger'),
        ];
    }

    /**
     * Isi tab dan angka badge memakai query yang sama, supaya selalu cocok.
     * PO dibatalkan hanya tampil di tab Semua dan Dibatalkan (SPEC.md Bagian 3.2 poin 5).
     *
     * @return array<string, Closure(Builder): Builder>
     */
    public static function queryPerTab(): array
    {
        return [
            'semua' => fn (Builder $query): Builder => $query,
            'belum_bayar' => fn (Builder $query): Builder => $query->belumBayar()->aktif(),
            'lunas' => fn (Builder $query): Builder => $query->lunas()->aktif(),
            'ambil_hari_ini' => fn (Builder $query): Builder => $query->aktif()->whereDate('tanggal_ambil', today()),
            'dibatalkan' => fn (Builder $query): Builder => $query->where('status_pesanan', StatusPesanan::Dibatalkan),
        ];
    }

    protected function buatTab(string $label, string $kunci, Heroicon $ikon, string $warnaBadge): Tab
    {
        $terapkanQuery = static::queryPerTab()[$kunci];

        return Tab::make($label)
            ->icon($ikon)
            ->modifyQueryUsing($terapkanQuery)
            ->badge(fn (): int => $terapkanQuery(OrderResource::getEloquentQuery())->count())
            ->badgeColor($warnaBadge);
    }
}
