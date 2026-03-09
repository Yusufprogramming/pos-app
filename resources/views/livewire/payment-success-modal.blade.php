<!-- resources/views/livewire/payment-success-modal.blade.php -->
<div>
    @if ($show)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm transition-opacity duration-300"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0">
            
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl w-full max-w-2xl p-6 relative"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95">
                
                <button wire:click="$set('show', false)"
                    class="absolute top-4 right-4 p-1 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                    <svg class="w-6 h-6 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>

                <div class="space-y-4">
                    <div class="text-center">
                        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100 dark:bg-green-900">
                            <svg class="h-6 w-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <h3 class="mt-2 text-lg font-medium text-gray-900 dark:text-white">Payment Successful</h3>
                    </div>

                    <div class="mt-4 bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                        <h4 class="font-medium text-gray-900 dark:text-white mb-2">Transaction Details</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Invoice: {{ $sale->reference }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Date: {{ $sale->date }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Customer: {{ $sale->customer_name }}</p>
                    </div>

                    <div class="border-t border-b border-gray-200 dark:border-gray-700 py-4">
                        @foreach($products as $product)
                        <div class="flex justify-between py-2">
                            <span class="text-gray-700 dark:text-gray-300">{{ $product['name'] }} × {{ $product['quantity'] }}</span>
                            <span class="text-gray-900 dark:text-white">{{ number_format($product['subtotal'], 2) }}</span>
                        </div>
                        @endforeach
                    </div>

                    <div class="flex justify-between font-medium text-gray-900 dark:text-white">
                        <span>Total</span>
                        <span>{{ number_format($sale->total_amount, 2) }}</span>
                    </div>

                    <div class="flex justify-between text-gray-700 dark:text-gray-300">
                        <span>Payment</span>
                        <span>{{ number_format($sale->payment, 2) }}</span>
                    </div>

                    <div class="flex justify-between font-medium text-gray-900 dark:text-white">
                        <span>Change</span>
                        <span>{{ number_format($change, 2) }}</span>
                    </div>
                </div>

                <div class="mt-6 flex justify-end">
                    <button wire:click="$set('show', false)" type="button"
                        class="inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-medium text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm transition-colors duration-150">
                        Done
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>