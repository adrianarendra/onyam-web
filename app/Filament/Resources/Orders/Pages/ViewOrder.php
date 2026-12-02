<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\Actions\TandaiLunasAction;
use App\Filament\Resources\Orders\OrderResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Livewire\Attributes\On;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            TandaiLunasAction::make(),
            EditAction::make(),
        ];
    }

    /**
     * Memuat ulang PO setelah item ditambah, diubah, atau dihapus di relation manager,
     * agar total_harga di halaman langsung berubah.
     */
    #[On('itemPesananBerubah')]
    public function muatUlangPesanan(): void
    {
        $this->record->refresh();
    }
}
