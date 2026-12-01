<?php

namespace App\Http\Requests;

use App\Enums\MetodePembayaran;
use App\Models\Menu;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StorePublicOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'nama_pemesan' => ['required', 'string', 'max:100'],
            'no_wa' => ['required', 'string', 'regex:/^(08|628)[0-9]{8,12}$/'],
            'tanggal_ambil' => ['required', 'date', 'after:today'],
            'lokasi_ambil' => ['required', 'string', 'max:100'],
            'metode_pembayaran' => ['required', Rule::enum(MetodePembayaran::class)],
            'catatan' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array'],
            'items.*' => ['nullable', 'integer', 'min:0', 'max:50'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_pemesan.required' => 'Nama pemesan wajib diisi.',
            'nama_pemesan.max' => 'Nama pemesan maksimal 100 karakter.',
            'no_wa.required' => 'Nomor WhatsApp wajib diisi.',
            'no_wa.regex' => 'Format nomor WhatsApp harus diawali 08 atau 628 (10 sampai 15 digit).',
            'tanggal_ambil.required' => 'Tanggal pengambilan wajib dipilih.',
            'tanggal_ambil.date' => 'Format tanggal pengambilan tidak valid.',
            'tanggal_ambil.after' => 'Tanggal pengambilan minimal besok (H+1).',
            'lokasi_ambil.required' => 'Lokasi pengambilan atau pengantaran wajib diisi.',
            'lokasi_ambil.max' => 'Lokasi pengambilan maksimal 100 karakter.',
            'metode_pembayaran.required' => 'Metode pembayaran wajib dipilih.',
            'metode_pembayaran.enum' => 'Metode pembayaran tidak valid.',
            'catatan.max' => 'Catatan maksimal 500 karakter.',
            'items.required' => 'Pilih minimal 1 menu untuk melakukan Pre-Order.',
            'items.*.integer' => 'Jumlah porsi harus berupa angka bulat.',
            'items.*.min' => 'Jumlah porsi minimal 0.',
            'items.*.max' => 'Maksimal pemesanan 50 porsi per menu.',
        ];
    }

    /**
     * @return array<int, int>
     */
    public function orderedItems(): array
    {
        return collect($this->validated('items', []))
            ->mapWithKeys(fn (mixed $qty, mixed $menuId): array => [(int) $menuId => (int) $qty])
            ->filter(fn (int $qty): bool => $qty >= 1)
            ->all();
    }

    /**
     * Memastikan minimal 1 menu dipesan dan seluruh menu masih tersedia.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->has('items') || $validator->errors()->has('items.*')) {
                    return;
                }

                $items = collect($this->input('items', []))
                    ->mapWithKeys(fn (mixed $qty, mixed $menuId): array => [(int) $menuId => (int) $qty])
                    ->filter(fn (int $qty): bool => $qty >= 1);

                if ($items->isEmpty()) {
                    $validator->errors()->add('items', 'Pilih minimal 1 menu untuk melakukan Pre-Order.');

                    return;
                }

                $menuIds = $items->keys()->all();
                $availableCount = Menu::query()
                    ->available()
                    ->whereIn('id', $menuIds)
                    ->count();

                if ($availableCount !== count($menuIds)) {
                    $validator->errors()->add('items', 'Ada menu yang dipilih tidak tersedia saat ini.');
                }
            },
        ];
    }
}
