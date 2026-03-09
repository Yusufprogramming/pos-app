  @php
    use App\Models\Company;
    $company = Company::first();
  @endphp
  <style>
    @page {
        size: 80mm 200mm; /* Sesuaikan dengan ukuran struk thermal */
        margin: 5mm;
    }
    body {
        font-family: Arial, sans-serif;
        font-size: 12px;
        text-align: center;
    }
    .receipt {
        width: 100%;
        max-width: 80mm;
        margin: auto;
    }
    h2, h3, p {
        text-align: center;
        margin: 0;
        padding: 2px 0;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
    }
    td {
        padding: 2px 0;
        vertical-align: top;
    }
    .text-right {
        text-align: right;
    }
    .dashed {
        border-top: 1px dashed black;
        margin: 5px 0;
    }
</style>

<div class="receipt">
    <h2>{{ $company->name }}</h2>
    <p>{{ $company->address }}</p>
    <p>Telp: {{ $company->phone }}</p>

    <div class="dashed"></div>

    <h3>BUKTI PEMBAYARAN</h3>

    <table>
        <tr>
            <td>No. Transaksi:</td>
            <td class="text-right">#{{ $sale->id }}</td>
        </tr>
        <tr>
            <td>Tanggal:</td>
            <td class="text-right">{{ $sale->created_at?->format('d M Y') ?? '-' }}</td>
        </tr>
        <tr>
            <td>Jam:</td>
            <td class="text-right">{{ $sale->created_at->format('H:i') }}</td>
        </tr>
        <tr>
            <td>Kasir:</td>
            <td class="text-right">{{ $sale->user->username ?? 'Admin' }}</td>
        </tr>
        <tr>
            <td>Pelanggan:</td>
            <td class="text-right">{{ $sale->customer_name ?? 'Guest' }}</td>
        </tr>
    </table>

    <div class="dashed"></div>

    <h3>DETAIL PESANAN</h3>

    <table>
        @foreach ($sale->saleDetails as $detail)
            <tr>
                <td colspan="2"><strong>{{ $detail->product_name }}</strong></td>
            </tr>
            <tr>
                <td>{{ $detail->quantity }} x Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </table>

    <div class="dashed"></div>

    <table>
        <tr>
            <td><strong>Total Belanja:</strong></td>
            <td class="text-right">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td><strong>Tunai:</strong></td>
            <td class="text-right">Rp {{ number_format($sale->payment, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td><strong>Kembali:</strong></td>
            <td class="text-right"><strong>Rp {{ number_format($sale->change, 0, ',', '.') }}</strong></td>
        </tr>
    </table>

    <div class="dashed"></div>

    <p>Terima kasih atas kunjungan Anda</p>
    <p><small>Produk yang dibeli tidak dapat dikembalikan.</small></p>
</div>
<script>
    window.onload = function() {
        window.print();
    }
</script>
