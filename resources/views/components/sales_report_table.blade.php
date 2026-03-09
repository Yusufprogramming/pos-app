@if ($sales->isNotEmpty())
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm border border-gray-200 rounded-lg">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-2 text-left">Invoice #</th>
                    <th class="px-4 py-2 text-left">Date</th>
                    <th class="px-4 py-2 text-left">Customer</th>
                    <th class="px-4 py-2 text-right">Subtotal</th>
                    <th class="px-4 py-2 text-right">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($sales as $sale)
                <tr class="hover:bg-gray-200 text-gray-800 transition-colors duration-200">
                        <td class="px-4 py-2">{{ $sale->reference ?? '-' }}</td>
                        <td class="px-4 py-2">{{ \Carbon\Carbon::parse($sale->created_at)->format('d M Y') }}</td>
                        <td class="px-4 py-2">{{ $sale->customer_name ?? 'Customer' }}</td>
                        <td class="px-4 py-2 text-right">
                            Rp{{ number_format($sale->subtotal ?? ($sale->total_amount * 0.9), 2, ',', '.') }}
                        </td>
                        <td class="px-4 py-2 text-right">
                            Rp{{ number_format($sale->total_amount, 2, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Summary --}}
    <div class="mt-4 p-4 bg-gray-50 rounded-lg shadow-sm text-sm text-gray-900">
        <p class="mb-1 font-semibold">
            <strong>Gross Revenue:</strong>
            Rp{{ number_format($sales->sum('total_amount'), 2, ',', '.') }}
        </p>
        <p class="font-semibold">
            <strong>Net Revenue:</strong>
            Rp{{ number_format(
                $sales->sum(function ($s) {
                    return $s->subtotal ?? ($s->total_amount * 0.9);
                }),
                2, ',', '.'
            ) }}
        </p>
    </div>
@else
    <p class="text-sm text-gray-500 italic">No sales data available.</p>
@endif
