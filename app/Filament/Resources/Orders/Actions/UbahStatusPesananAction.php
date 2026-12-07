<?php

namespace App\Filament\Resources\Orders\Actions;

use App\Enums\StatusPembayaran;
use App\Enums\StatusPesanan;
use App\Models\Order;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Callout;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Support\Icons\Heroicon;
use Livewire\Component;

/**
 * Mengubah status pesanan: menunggu, diproses, selesai, atau dibatalkan.
 * PO tidak dihapus, PO batal cukup diberi status dibatalkan.
 */
class UbahStatusPesananAction
{
    public const PERINGATAN_BATAL_LUNAS = 'PO ini sudah lunas. Setelah dibatalkan, PO tidak dihitung di rekap dan pindah ke tab Dibatalkan. Pastikan pengembalian dana ke pembeli sudah diurus.';

    public static function make(): Action
    {
        return Action::make('ubahStatusPesanan')
            ->label('Ubah Status Pesanan')
            ->icon(Heroicon::OutlinedArrowPath)
            ->color('gray')
            ->modalHeading(fn (Order $record): string => 'Ubah status pesanan '.$record->kode_po)
            ->fillForm(fn (Order $record): array => [
                'status_pesanan' => $record->status_pesanan,
            ])
            ->schema([
                Select::make('status_pesanan')
                    ->label('Status pesanan')
                    ->options(StatusPesanan::class)
                    ->helperText('PO yang dibatalkan tidak dihitung dalam rekap dan tidak bisa ditandai lunas.')
                    ->required()
                    ->live(),
                Callout::make('Pembatalan PO lunas')
                    ->description(self::PERINGATAN_BATAL_LUNAS)
                    ->warning()
                    ->visible(fn (Get $get, Order $record): bool => $record->status_pembayaran === StatusPembayaran::Lunas
                        && self::statusDariState($get('status_pesanan')) === StatusPesanan::Dibatalkan),
            ])
            ->modalSubmitActionLabel('Simpan status')
            ->action(function (Order $record, array $data, Component $livewire): void {
                $record->update(['status_pesanan' => $data['status_pesanan']]);

                $judulNotifikasi = $record->status_pesanan === StatusPesanan::Dibatalkan
                    ? $record->kode_po.' dibatalkan dan dipindahkan ke tab Dibatalkan'
                    : 'Status '.$record->kode_po.' menjadi '.$record->status_pesanan->getLabel();

                Notification::make()
                    ->title($judulNotifikasi)
                    ->success()
                    ->send();

                $livewire->dispatch('refresh-sidebar');
            });
    }

    /**
     * State Select bisa berupa enum (saat form diisi dari record) atau string (setelah dipilih admin).
     */
    public static function statusDariState(mixed $state): ?StatusPesanan
    {
        if ($state instanceof StatusPesanan) {
            return $state;
        }

        return StatusPesanan::tryFrom((string) $state);
    }
}
