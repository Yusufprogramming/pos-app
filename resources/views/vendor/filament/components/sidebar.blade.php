<!-- resources/views/vendor/filament/components/sidebar.blade.php -->
<div x-data="{ open: true }" class="filament-sidebar">
    <!-- Tombol Close -->
    <button @click="open = false" class="filament-sidebar-close-button">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>

    <!-- Konten Sidebar -->
    <div x-show="open">
        <!-- Isi sidebar default Filament -->
        {{ $slot }}
    </div>
</div>