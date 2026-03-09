<x-filament-panels::page>
    <!-- Main container with responsive adjustments -->
    <div class="mx-auto max-w-8xl bg-transparent flex flex-col lg:flex-row justify-between gap-4">

        <!-- Product + Category Section -->
        <div class="w-1/2 lg:w-1/2 flex-1 order-1 lg:order-2">
            
            <!-- Categories Section (Scrollable on mobile) -->
            <div class="flex overflow-x-auto pb-2 mb-4 hide-scrollbar">
                <div class="flex gap-2 flex-nowrap">
                    <button wire:click="$set('selectedCategory', null)"
                            class="px-4 py-2 rounded text-sm font-semibold whitespace-nowrap
                            {{ is_null($selectedCategory) ? 'bg-primary-600 text-white' : 'bg-white dark:bg-gray-800 dark:text-white border dark:border-gray-700' }}">
                        All
                    </button>
                    @foreach($categories as $category)
                        <button wire:click="$set('selectedCategory', {{ $category->id }})"
                                class="px-4 py-2 rounded text-sm font-semibold whitespace-nowrap 
                                {{ $selectedCategory === $category->id ? 'bg-primary-600 text-white' : 'bg-white dark:bg-gray-800 dark:text-white border dark:border-gray-700' }}">
                            {{ $category->name }}
                        </button>
                    @endforeach
                </div>
            </div>

            @livewire('product-select') 

            <!-- Products Grid - 3 columns on desktop, 2 on tablet, 1 on mobile -->
            <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-3 gap-2 py-2">
                @foreach($products as $product)
                    <div class="bg-white dark:bg-gray-900 p-4 rounded-lg shadow dark:shadow-lg flex flex-col justify-between">
                        <img src="{{ asset('storage/' . $product->image) }}" class="w-sm h-40 object-cover rounded-lg mb-2">
                        <div class="flex-1 py-2">
                            <h3 class="font-semibold dark:text-white">{{ $product->name }}</h3>
                            <p class="text-gray-600 dark:text-gray-200">{{ $product->category->name }}</p>
                            <p class="text-gray-600 dark:text-gray-200 text-sm">{{ $product->quantity }} | Unit</p>
                            <h3 class="font-semibold mt-2 dark:text-white">Rp {{ number_format($product->price) }}</h3>
                        </div>
                        <button
                            wire:click="addToCart({{ $product->id }})"
                            class="w-full bg-primary-600 text-white rounded py-2 mt-auto transform active:scale-95 transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2"
                        >
                            Add to Cart
                        </button>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Shopping Cart Section -->
        <div class="w-1/2 lg:w-1/3 bg-white dark:bg-gray-900 rounded-lg shadow-lg p-4 order-2 lg:order-2 mt-4 lg:mt-0 sticky top-0 lg:top-4 self-start">
            <h2 class="text-xl font-bold mb-2 dark:text-white">Shopping Cart</h2>
              
            @livewire('customer-select') 

            <div class="flex justify-between items-start py-4">
                <!-- Add Member Button + Modal -->
                <div>
                    <button wire:click="$set('showCustomerModal', true)"
                        class="px-4 py-2 bg-primary-600 text-white font-semibold font-mono rounded-lg hover:bg-primary-700 transition">
                        + Add Member
                    </button>
            
                    @if ($showCustomerModal)
                    <!-- Modal Overlay -->
                    <div x-data="{ isOpen: $wire.entangle('showCustomerModal') }"
                         x-show="isOpen"
                         x-transition:enter="ease-out duration-300"
                         x-transition:enter-start="opacity-0"
                         x-transition:enter-end="opacity-100"
                         x-transition:leave="ease-in duration-200"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-[2px] transition-opacity">
            
                        <!-- Modal Container -->
                        <div x-show="isOpen"
                             x-transition:enter="ease-out [transition:all_400ms_cubic-bezier(0.34,1.56,0.64,1)]"
                             x-transition:enter-start="opacity-0 scale-90 translate-y-5"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="ease-in duration-200"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="relative bg-white dark:bg-gray-700 rounded-xl shadow-xl w-full max-w-xl mx-4 p-4 space-y-2 overflow-y-auto max-h-[90vh] border border-gray-200 dark:border-gray-600"
                             @click.outside="$wire.set('showCustomerModal', false)">
            
                            <!-- Close Button -->
                            <button wire:click="$set('showCustomerModal', false)"
                                    class="absolute top-3 right-3 p-1 rounded-full transition-all hover:bg-gray-100 dark:hover:bg-gray-600 active:scale-90">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-500 dark:text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
            
                            <!-- Header -->
                            <h2 class="text-2xl font-bold text-gray-800 dark:text-white pb-4 mx-3 py-3">Add Member</h2>
            
                            <!-- Content -->
                            <div class="transition-opacity duration-150 w-sm">
                                @livewire('customer-form')
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            
                <!-- Scan Barcode -->
                {{-- <div class="w-48 items-start py-2">
                    @livewire('scan-barcode')
                </div> --}}
            </div>              

            <!-- Cart Items - Scrollable on mobile/tablet -->
            <div class="space-y-4 mb-2 max-h-60 sm:max-h-80 overflow-y-auto pr-1">
                @if (!empty($this->cart))
                    @foreach($this->cart as $item)
                        <div class="flex items-center gap-2 p-2 border-b dark:border-gray-700">
                            <img src="{{ asset('storage/' . $item['image']) }}" class="w-10 h-10 rounded">
                            <div class="flex-1 min-w-0">
                                <h3 class="font-semibold dark:text-white">{{ $item['name'] }}</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-200">Rp {{ number_format($item['price']) }}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <button wire:click="updateQuantity({{ $item['id'] }}, {{ $item['quantity'] - 1 }})"
                                    class="p-1 rounded hover:bg-gray-100 dark:hover:bg-gray-700">
                                    <x-heroicon-o-minus-circle class="w-4 h-4"/>
                                </button>
                                <span class="w-8 text-center dark:text-white">{{ $item['quantity'] }}</span>
                                <button wire:click="updateQuantity({{ $item['id'] }}, {{ $item['quantity'] + 1 }})"
                                    class="p-1 rounded hover:bg-gray-100 dark:hover:bg-gray-700">
                                    <x-heroicon-o-plus-circle class="w-4 h-4"/>
                                </button>
                                <button wire:click="removeFromCart({{ $item['id'] }})"
                                    class="p-1 rounded hover:bg-gray-100 dark:hover:bg-gray-700">
                                    <x-heroicon-o-x-circle class="w-4 h-4"/>
                                </button>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-gray-500 dark:text-gray-400 py-4">Cart is empty.</p>
                @endif
            </div>

            <!-- Calculations Section -->
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span class="dark:text-white">Subtotal </span>
                    <span class="dark:text-white">Rp {{ number_format($this->subtotal) }}</span>
                </div>
                <div class="flex gap-2">
                    <span class="dark:text-white">Discount ({{ number_format($this->getApplicableDiscount(), 0) }}%)</span>
                    <span class="flex-1 text-right dark:text-white">
                        Rp {{ number_format($this->discountAmount) }}
                    </span>
                </div>
                       
                @if($this->selectedCustomer)
                 <div class="flex flex-col gap-2 mt-2">
                     <div class="flex justify-between text-green-600 dark:text-green-400">
                         <span>Point : {{ $this->getCustomerPointProperty() }}</span>
                         <span class="text-right">Rp {{ number_format($this->getCustomerPointProperty() * 100) }}</span>
                     </div>
             
                     <div class="flex items-center justify-between">
                         <span class="text-sm">Use points as a discount</span>
             
                         <input
                             type="checkbox"
                             wire:model="usePoints"
                             class="w-5 h-5 text-green-600 bg-gray-100 border-gray-300 rounded focus:ring-green-500 focus:ring-2 dark:bg-gray-700 dark:border-gray-600 dark:focus:ring-green-600 transition"
                         >
                     </div>
             
                     @if($usePoints)
                         <div class="text-red-500 text-sm">
                            A cut from the points: Rp {{ number_format($this->getPointsDiscountProperty(), 0, ',', '.') }}
                         </div>
                     @endif
                 </div>
                @endif

                <div class="flex justify-between font-bold">
                    <span class="dark:text-white">Total </span>
                    <span class="dark:text-white">Rp {{ number_format($this->getFinalTotalProperty(), 0, ',', '.') }}</span>
                </div>              

                <div class="flex flex-col sm:flex-row items-center justify-between gap-2 py-3">
                    <span class="font-semibold text-gray-700 py-2 dark:text-white self-start sm:self-center">Cash :</span>
                    <div class="relative flex-1 w-full">
                        <span class="absolute inset-y-0 left-3 flex items-center text-gray-500 dark:text-gray-300">Rp</span>
                
                        <input
                            type="text"
                            class="w-full pl-10 pr-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg text-right text-gray-700 dark:text-white dark:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300"
                            placeholder="0"
                            x-data="{
                                displayValue: '',
                                formatNumber(value) {
                                    let number = value.replace(/[^0-9]/g, '');
                                    return new Intl.NumberFormat('id-ID').format(number);
                                },
                                get rawValue() {
                                    return this.displayValue.replace(/[^0-9]/g, '');
                                }
                            }"
                            x-model="displayValue"
                            x-init="
                                $watch('displayValue', value => $wire.set('payment', rawValue));
                                Livewire.on('paymentProcessed', () => displayValue = '0'); // Reset saat pembayaran berhasil
                            "
                            @input="displayValue = formatNumber(displayValue)"
                        />
                    </div>
                </div>
                
                <!-- Payment Button -->
                <button
                    class="w-full bg-primary-600 text-white font-semibold rounded-lg py-3 shadow-md hover:shadow-lg transform transition-all duration-150 ease-in-out active:scale-95 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2"
                    wire:click="processPayment"
                    wire:loading.attr="disabled"
                    x-data="{ isProcessing: false }"
                    @click="isProcessing = true"
                    @payment-processed.window="isProcessing = false" 
                    @payment-failed.window="isProcessing = false"
                >
                    <span x-show="!isProcessing">Payment</span>
                    <span x-show="isProcessing">
                        Processing...
                        <svg class="animate-spin h-5 w-5 text-white inline-block ml-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </span>
                </button>
            </div>          
        </div>
    </div>

    <!-- CSS for hiding scrollbars but maintaining functionality -->
    <style>
        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</x-filament-panels::page>