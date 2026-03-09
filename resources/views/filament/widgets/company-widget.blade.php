<x-filament::widget>
    <x-filament::card class="bg-gray-50 dark:bg-gray-800 p-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="h-12 w-12 rounded-full bg-primary-600 flex items-center justify-center text-white text-lg font-bold mx-3">
                    {{ strtoupper(substr($data['name'] ?? 'A', 0, 1)) }}
                </div>

                <div>
                    <div class="text-lg font-semibold text-gray-800 dark:text-gray-100">
                        Welcome Company
                    </div>
                    <div class="text-sm text-gray-600 dark:text-gray-300">
                        {{ $data['name'] ?? 'Nama Perusahaan' }}
                    </div>
                </div>
            </div>

            {{-- Tombol View Company dengan style tombol Edit --}}
            <x-filament::button
                tag="a"
                href="{{ url('/admin/companies') }}"
                color="gray"
                icon="heroicon-o-eye"
            >
                View Company
            </x-filament::button>
        </div>
    </x-filament::card>
</x-filament::widget>
