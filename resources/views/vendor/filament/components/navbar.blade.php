<nav class="filament-navbar">
    <!-- Tombol Kustom -->
    <div class="flex items-center space-x-4">
        <a href="#" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition-colors">
            Tombol Kustom
        </a>
    </div>

    @php
    \Log::info('Navbar custom di-load');
    dump('Navbar custom di-load');
    @endphp

    <!-- Konten Navbar Default Filament -->
    {{ $slot }}
</nav>