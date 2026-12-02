<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Enums\StatusPesanan;
use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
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
            'semua' => Tab::make('Semua'),
            'belum_bayar' => Tab::make('Belum Bayar')
                ->badge(fn (): int => Order::query()->belumBayar()->aktif()->count())
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->belumBayar()->aktif()),
            'lunas' => Tab::make('Lunas')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->lunas()),
            'ambil_hari_ini' => Tab::make('Ambil Hari Ini')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->aktif()->whereDate('tanggal_ambil', today())),
            'dibatalkan' => Tab::make('Dibatalkan')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status_pesanan', StatusPesanan::Dibatalkan)),
        ];
    }
}
