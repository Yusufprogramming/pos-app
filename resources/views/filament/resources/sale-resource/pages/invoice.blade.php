<x-filament-panels::page>
    <div class="max-w-4xl mx-auto p-6 bg-gray-200 shadow-md rounded-lg">
        <!-- Header -->
        <div class="flex justify-between items-center border-b pb-4 mb-4">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Invoice</h1>
                <p class="text-gray-700">Invoice #{{ $sale->reference }}</p>
                <p class="text-gray-700">Date: {{ \Carbon\Carbon::parse($sale->date)->format('d-m-Y') }}</p>
            </div>
            {{-- <div>
                <img src="/path/to/logo.png" alt="Company Logo" class="h-10">
            </div> --}}
        </div>

        <!-- Billing Section -->
        <div class="grid grid-cols-2 gap-6 mb-6">
            <!-- Billed To -->
            <div>
                <h2 class="text-lg font-semibold text-gray-900">Billed To</h2>
                <p class="text-gray-700">{{ $sale->customer_name }}</p>
                <p class="text-gray-700">{{ $sale->customer->address ?? '-' }}</p>
                <p class="text-gray-700">{{ $sale->customer->city ?? '-' }}</p>
            </div>

            <!-- Company Info (Static) -->
            {{-- <div class="text-right">
                <h2 class="text-lg font-semibold text-gray-900">Company</h2>
                <p class="text-gray-700">Nama Perusahaan Anda</p>
                <p class="text-gray-700">Alamat Perusahaan</p>
                <p class="text-gray-700">Kota, Provinsi, Kode Pos</p>
                <p class="text-gray-700">Email: company@example.com</p>
            </div> --}}
        </div>

        <!-- Invoice Table -->
        <table class="w-full border-collapse border border-gray-300 mb-6 bg-white">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border border-gray-300 px-4 py-2 text-left text-gray-900">Product</th>
                    <th class="border border-gray-300 px-4 py-2 text-right text-gray-900">Quantity</th>
                    <th class="border border-gray-300 px-4 py-2 text-right text-gray-900">Unit Price</th>
                </tr>
            </thead>
            <tbody>
                @if ($sale->items)
                    @foreach ($sale->items as $item)
                        <tr class="bg-gray-100">
                            <td class="border border-gray-300 px-4 py-2 text-gray-700">{{ $item->product_name }}</td>
                            <td class="border border-gray-300 px-4 py-2 text-right text-gray-700">{{ $item->quantity }}</td>
                            <td class="border border-gray-300 px-4 py-2 text-right text-gray-700">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="4" class="border border-gray-300 px-4 py-2 text-center text-gray-700">No items found.</td>
                    </tr>
                @endif
            </tbody>
        </table>

        <!-- Summary Section -->
        <div class="flex justify-end">
            <div class="w-full max-w-md">
                <div class="flex justify-between border-t pt-2 text-gray-700">
                    <span>Subtotal</span>
                    <span>Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</span>
                </div>
                @if($sale->discount > 0)
                <div class="flex justify-between text-gray-700">
                    <span>Discount ({{ number_format($sale->discount, 0) }}%)</span>
                    <span>Rp {{ number_format(($sale->total_amount * $sale->discount / 100), 0, ',', '.') }}</span>
                </div>
                @endif
                <div class="flex justify-between font-bold border-t pt-2 text-gray-900">
                    <span>Total</span>
                    <span>Rp {{ number_format($sale->net_total, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-gray-700">
                    <span>Change</span>
                    <span>Rp {{ number_format(max(0, $sale->cash_received - $sale->net_total), 0, ',', '.') }}</span>
                </div>                               
            </div>
        </div>      
    </div>    
</x-filament-panels::page>
