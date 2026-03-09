<div class="space-y-4">
    <div class="text-center">
        <h2 class="text-lg font-bold text-primary">✅Transaction Successful</h2>
    </div>

    <div>
        <p class="font-semibold py-2">🧾Transaction Details</p>
        <div class="text-sm space-y-1">
            <div class="flex justify-between">
                <span>Date:</span>
                <span>{{ $sale->created_at->format('Y-m-d H:i:s') }}</span>
            </div>
            <div class="flex justify-between">
                <span>Transaction ID:</span>
                <span>#{{ $sale->id }}</span>
            </div>
            <div class="flex justify-between">
                <span>Total:</span>
                <span>Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between">
                <span>Payment:</span>
                <span>Rp {{ number_format($sale->payment, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between text-green-600 font-bold">
                <span>Change:</span>
                <span>Rp {{ number_format($sale->change, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <div>
        <p class="font-semibold py-2">🛍Product Details</p>
        <div class="space-y-3 text-sm">
            @foreach ($sale->saleDetails as $detail)
                <div class="space-y-1 pb-2">
                    <div class="font-medium">
                        {{ $detail->product_name }}
                    </div>
                    <div class="flex justify-between text-gray-200">
                        <span>{{ $detail->quantity }} x Rp {{ number_format($detail->price, 0, ',', '.') }}</span>
                        <span class="font-semibold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                    </div>
                </div>
            @endforeach
        </div>        
    </div>
</div>
