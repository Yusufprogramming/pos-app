<x-filament::modal :visible="$open" width="lg" slide-over>
    <x-slot name="header">
        <h2 class="text-lg font-bold">Detail Transaksi</h2>
    </x-slot>

    <x-slot name="content">
        @if ($sale)
            @include('components.view_nota', ['sale' => $sale])
        @else
            <p>Transaksi tidak ditemukan.</p>
        @endif
    </x-slot>

    <x-slot name="footer">
        <x-filament::button color="gray" wire:click="close">Tutup</x-filament::button>
    </x-slot>
</x-filament::modal>
