<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Livewire\Attributes\On;

/**
 * PO tidak pernah dihapus (SPEC.md Bagian 3.2 poin 5), jadi halaman ini tanpa aksi hapus.
 */
class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
        ];
    }

    /**
     * Memuat ulang PO setelah item berubah di relation manager agar total ikut terbarui.
     */
    #[On('itemPesananBerubah')]
    public function muatUlangPesanan(): void
    {
        $this->record->refresh();
    }
}
