{{-- <div class="p-4 bg-green-100 text-green-800 rounded">
    <h2 class="font-bold text-lg">Payment Successful!</h2>
    <p>Thank you for your purchase.</p>
    <hr class="my-2">

    <p><strong>Invoice Number:</strong> {{ $sale->reference }}</p>
    <p><strong>Date:</strong> {{ $sale->date }}</p>

    <ul>
        @foreach ($products as $product)
            <li>{{ $product['name'] }} (x{{ $product['quantity'] }}) - Rp {{ number_format($product['subtotal'], 0, ',', '.') }}</li>
        @endforeach
    </ul>

    <hr class="my-2">
    <p><strong>Total Shopping: </strong> Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</p>
    <p><strong>Money Paid: </strong> Rp {{ number_format($sale->payment, 0, ',', '.') }}</p>
    <p><strong>Change: </strong> Rp {{ number_format($sale->change, 0, ',', '.') }}</p>
</div> --}}

{{-- @php
    $notifications = config('filament-shield.notifications');
@endphp--}}

@if(isset($notifications['icons']))
    <div class="flex-shrink-0">
        <x-filament::icon 
            :icon="$notifications['icons']['success'] ?? 'heroicon-o-check-circle'" 
            class="h-6 w-6 text-primary"
        />
    </div>
@endif

{{-- <div x-data="{ show: @entangle('showPaymentSuccess') }">
    <div x-show="show"
         x-transition
         class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50">
        <div class="bg-white rounded-lg shadow-lg w-[350px] max-w-full p-4">
            <h2 class="text-lg font-bold text-center mb-2">Pembayaran Berhasil</h2>
            <p class="text-center mb-4">Terima kasih telah berbelanja!</p>

           
            @include('components.nota', [
                'sale' => $paymentSale,
                'products' => $paymentProducts,
                'change' => $paymentChange,
                'company' => $paymentCompany
            ])

            <div class="flex justify-between mt-4">
                <button @click="show = false"
                        wire:click="closePaymentSuccessModal"
                        class="bg-gray-300 text-black px-4 py-2 rounded-lg">Tutup</button>
                <button wire:click="returnTransaction"
                        class="bg-yellow-400 px-4 py-2 rounded-lg">Return</button>
                <button wire:click="downloadPdf({{ $paymentSale['id'] }})"
                        class="bg-green-500 text-white px-4 py-2 rounded-lg">Download PDF</button>
            </div>
        </div>
    </div>
</div>--}}

