@livewire('pos')
<div class="flex gap-6">
    <!-- Produk Grid -->
    <div class="grid grid-cols-5 gap-4 w-3/5">
        @foreach ($products as $product)
            <div class="p-4 border rounded-lg text-center shadow">
                <img src="{{ asset('storage/' . $product->image) }}" 
                     onerror="this.onerror=null;this.src='{{ asset('images/default-product.png') }}';" 
                     class="w-full h-32 object-cover mb-2 rounded" 
                     alt="Product Image">

                <h3 class="text-lg font-bold">{{ $product->name }}</h3>
                <p class="text-sm text-gray-500">Rp {{ number_format($product->price) }}</p>
                <button wire:click="addToCart({{ $product->id }})"
                        class="bg-blue-500 text-white px-4 py-2 mt-2 rounded">
                    Add to Cart
                </button>
            </div>
        @endforeach
    </div>

    <!-- Keranjang Belanja -->
    <div class="w-2/5 p-4 border rounded-lg shadow">
        <h2 class="text-xl font-bold mb-4">Keranjang Belanja</h2>
        <div class="space-y-4">
            @forelse ($cart as $product)
                <div class="flex items-center justify-between border-b pb-2">
                    <img src="{{ $product['image'] }}" class="w-12 h-12 rounded">
                    <div class="flex-1 ml-2">
                        <p class="font-bold">{{ $product['name'] }}</p>
                        <p>Rp {{ number_format($product['price']) }} x {{ $product['quantity'] }}</p>
                    </div>
                    <div class="flex">
                        <button wire:click="decreaseQuantity({{ $product['id'] }})" 
                                class="px-2 bg-red-500 text-white rounded">-</button>
                        <button wire:click="increaseQuantity({{ $product['id'] }})" 
                                class="px-2 bg-green-500 text-white rounded">+</button>
                        <button wire:click="removeFromCart({{ $product['id'] }})" 
                                class="px-2 bg-yellow-500 text-white rounded">Remove</button>
                    </div>
                </div>
            @empty
                <p class="text-gray-500">Keranjang kosong.</p>
            @endforelse
        </div>

        <!-- Metode Pembayaran -->
        <h3 class="text-lg font-bold mt-4">Metode Pembayaran</h3>
        <select wire:model="paymentMethod" class="w-full border p-2 rounded">
            <option value="cash">Cash</option>
            <option value="gopay">Gopay</option>
            <option value="dana">Dana</option>
            <option value="bri">BRI</option>
            <option value="bca">BCA</option>
        </select>

        <!-- Input Diskon -->
        <h3 class="text-lg font-bold mt-4">Diskon (%)</h3>
        <input type="number" wire:model="discount" class="w-full border p-2 rounded" min="0" max="100">

        <!-- Input Uang Masuk -->
        <h3 class="text-lg font-bold mt-4">Uang Masuk</h3>
        <input type="number" wire:model="cashReceived" class="w-full border p-2 rounded">

        <!-- Total & Kembalian -->
        <h3 class="text-lg font-bold mt-4">Total: Rp {{ number_format($total) }}</h3>
        <h3 class="text-lg font-bold mt-2">Net Total (After Discount): Rp {{ number_format($netTotal) }}</h3>
        <h3 class="text-lg font-bold mt-2">Kembalian: Rp {{ number_format($change) }}</h3>
    </div>
</div>
