<?php

namespace App\Filament\Pages;

use App\Filament\Resources\CustomerResource;
use App\Models\Category;
use App\Models\Company;
use App\Models\Customer;
use App\Models\Product;
use Filament\Pages\Page;
use Livewire\Attributes\On;
use App\Models\DiscountEvent;
use App\Models\District;
use App\Models\Province;
use App\Models\Regency;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Village;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Notifications\Actions\Action;
use Illuminate\Support\Facades\Log;

class Shop extends Page
{
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationLabel = 'Shop';
    protected static ?string $navigationGroup = 'Shop Management';
    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static string $view = 'livewire.shop';

    public $searchCustomer = '';
    public $customers = [];
    public $selectedCustomer = null;
    public $selectedCategory = null;
    public $categories = [];
    public $products = [];
    public $cart = [];
    public $payment = 0;
    public $sale;
    public $showPaymentSuccess = false;
    public $paymentSale;
    public $paymentProducts;
    public $paymentChange;
    public $paymentCompany;
    // public $barcode;

    protected $listeners = [
        'refreshCart' => '$refresh',
        'customerSelected' => 'setSelectedCustomer',
        'openNotaModal' => 'showNotaModal',
        'productSelectedByBarcode' => 'addToCartByBarcode',
    ];

    public bool $isNotaModalOpen = false;
    public bool $usePoints = false;
    public $search = '';

    public $showCustomerModal = false;

    public $customer = [
        'name' => '',
        'email' => '',
        'phone' => '',
        'address' => '',
        'province_id' => '',
        'regency_id' => '',
        'district_id' => '',
        'village_id' => '',
    ];

    public $provinces = [];
    public $regencies = [];
    public $districts = [];
    public $villages = [];

    public function updatedCustomerProvinceId($value)
    {
        $this->regencies = Regency::where('province_id', $value)->get();
        $this->customer['regency_id'] = '';
        $this->districts = [];
        $this->villages = [];
    }

    public function updatedCustomerRegencyId($value)
    {
        $this->districts = District::where('regency_id', $value)->get();
        $this->customer['district_id'] = '';
        $this->villages = [];
    }

    public function updatedCustomerDistrictId($value)
    {
        $this->villages = Village::where('district_id', $value)->get();
        $this->customer['village_id'] = '';
    }

    public function createCustomer()
    {
        Customer::create($this->customer);
        $this->reset('customer', 'showCustomerModal');
        $this->dispatch('customerCreated'); // Optional untuk refresh select
    }

    protected function getFormSchema(): array
    {
        return CustomerResource::getCustomerFormSchema(); // Bisa juga dipakai kalau perlu
    }


    #[On('productSelectedByBarcode')]
    public function addProductByBarcode($productId)
    {
        $this->addToCart($productId);
    }

    public function addToCartByBarcode($productId)
    {
        $this->addToCart($productId);
    }


    public function mount(Sale $sale)
    {
        $this->provinces = Province::all();
        $this->sale = $sale;
        $this->customers = collect();
        $this->categories = Category::all();
        $this->products = collect();
        $this->loadProducts();
    }

    public function loadProducts()
    {
        $this->products = Product::when($this->selectedCategory, function ($query) {
            return $query->where('category_id', $this->selectedCategory);
        })
            ->when($this->search, function ($query) {
                return $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->get();
    }

    public function updatedSelectedCategory()
    {
        $this->loadProducts();
    }

    public function updatedSearch()
    {
        $this->loadProducts();
    }

    public function getPointsDiscountProperty()
    {
        if (!$this->selectedCustomer) {
            return 0; // Jika bukan member, tidak ada potongan dari poin
        }

        // Ambil customer dari database
        $customer = Customer::find($this->selectedCustomer);

        if (!$customer) {
            return 0;
        }

        // Konversi poin ke diskon (Misalnya: 1 poin = Rp 100)
        $pointValue = 100;
        return $customer->point * $pointValue;
    }


    public function getFinalTotalProperty()
    {
        $subtotal = $this->subtotal;
        $discount = $this->getDiscountAmountProperty();
        $pointsDiscount = $this->usePoints ? $this->getPointsDiscountProperty() : 0;

        return max($subtotal - $discount - $pointsDiscount, 0);
    }


    #[On('productSelected')]
    public function setSelectedProduct($productId)
    {
        $product = Product::find($productId);
        if ($product) {
            $this->search = $product->name; // Set teks nama produk ke input pencarian
            $this->loadProducts(); // Perbarui daftar produk
        }
    }

    // add to cart
    public function addToCart($productId)
    {
        $product = Product::find($productId);
        if (!$product) return;

        if (isset($this->cart[$productId])) {
            $this->cart[$productId]['quantity']++;
        } else {
            $this->cart[$productId] = [
                'id' => $product->id,
                'code' => $product->code,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1,
                'image' => $product->image ?? 'default.jpg',
            ];
        }

        $this->refreshCart();
    }

    public function updateQuantity($productId, $quantity)
    {
        if ($quantity < 1) {
            unset($this->cart[$productId]);
        } else {
            $this->cart[$productId]['quantity'] = $quantity;
        }

        $this->refreshCart();
    }

    public function removeFromCart($productId)
    {
        unset($this->cart[$productId]);
        $this->refreshCart();
    }

    #[On('refreshCart')]
    public function refreshCart()
    {
        $this->dispatch('refreshCart');
    }

    public function getSubtotalProperty()
    {
        return collect($this->cart)->sum(fn($item) => $item['price'] * $item['quantity']);
    }

    public function getApplicableDiscount()
    {
        return DiscountEvent::where('is_active', true)
            ->whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now())
            ->orderByDesc('discount_percentage')
            ->value('discount_percentage') ?? 0;
    }

    public function getDiscountAmountProperty()
    {
        return round(($this->subtotal * $this->getApplicableDiscount()) / 100, 2);
    }

    public function getCustomerPointProperty()
    {
        $customer = Customer::find($this->selectedCustomer);
        return $customer?->point ?? 0;
    }

    public function getTotalAmountProperty()
    {
        return round(max($this->subtotal - $this->getDiscountAmountProperty(), 0), 2);
    }

    public function getChangeProperty()
    {
        return floatval($this->payment) - floatval($this->totalAmount);
    }



    // Payment
    #[On('customerSelected')]
    public function setSelectedCustomer($customerId)
    {
        $this->selectedCustomer = $customerId;
    }


    public function processPayment()
    {
        if (count($this->cart) === 0) {
            Notification::make()
                ->title('Empty Cart')
                ->body('Add the product before making payment.')
                ->danger()
                ->send();
            $this->dispatch('payment-failed');
            return;
        }

        if (empty($this->payment) || $this->payment < $this->getFinalTotalProperty()) {
            Notification::make()
                ->title('Payment Failed')
                ->body('The amount of money is insufficient.')
                ->danger()
                ->send();
            $this->dispatch('payment-failed');
            return;
        }

        // Ambil data customer
        $customer = Customer::find($this->selectedCustomer);
        if ($customer) {
            $before = $customer->point; // point sebelum
            $customer->increment('point', 10);
            $after = Customer::find($customer->id)->point; // Ambil ulang point terbaru dari DB

            Log::info("Point before: $before, after increment: $after", [
                'customer' => $customer->toArray(),
            ]);
        } else {
            Log::warning("Customer dengan ID {$this->selectedCustomer} tidak ditemukan.");
        }


        $date = now()->toDateString();
        $invoiceNumber = Sale::whereDate('date', $date)->count() + 1;
        $reference = 'INV-' . now()->format('Ymd') . '-' . str_pad($invoiceNumber, 3, "0", STR_PAD_LEFT);

        // Hitung total & diskon
        $discount = $this->getDiscountAmountProperty();
        $pointsDiscount = $this->getPointsDiscountProperty();
        $totalAmount = $this->getTotalAmountProperty();
        $finalTotal = $this->getFinalTotalProperty();

        // Kurangi poin jika digunakan 
        if ($this->usePoints) {
            $pointToUse = $pointsDiscount / 100; // 1 poin = Rp100
            $pointToUse = min($pointToUse, $customer->point);
            $customer->decrement('point', $pointToUse);
        }

        // Simpan transaksi
        $sale = Sale::create([
            'customer_id'    => $customer->id ?? null,
            'reference'      => $reference,
            'customer_name'  => $customer->name ?? 'Non Member' . '-' . now()->format('Ymd'),
            'discount'       => $discount,
            'total_amount'   => $totalAmount,
            'payment'        => round($this->payment, 2),
            'change'         => round($this->getChangeProperty(), 2),
            'date'           => $date,
        ]);

        foreach ($this->cart as $item) {
            SaleDetail::create([
                'sale_id'   => $sale->id,
                'product_id' => $item['id'],
                'code' => $item['code'],
                'product_name' => $item['name'],
                'quantity'  => $item['quantity'],
                'price'     => $item['price'],
                'subtotal'  => $item['quantity'] * $item['price'],
            ]);

            // **Kurangi Stok Produk**
            Product::where('id', $item['id'])->decrement('quantity', $item['quantity']);
            $products[] = [
                'name'     => $item['name'],
                'quantity' => $item['quantity'],
                'price'    => $item['price'],
                'subtotal' => $item['quantity'] * $item['price'],
            ];
        }


        Notification::make()
            ->title('✅ Transaction Successful')
            ->body("
        <div style='font-size: 14px;'>
            <strong>📄 Transaction Details</strong><br>
            Date: {$sale->created_at->format('Y-m-d H:i:s')}<br>
            Reference: {$sale->reference}<br>
            Total: Rp " . number_format($sale->total_amount, 0, ',', '.') . "<br>
            Payment: Rp " . number_format($sale->payment, 0, ',', '.') . "<br>
            <strong>Change: Rp " . number_format($sale->change, 0, ',', '.') . "</strong><br><br>

            <strong>🛒 Products :</strong><br>"
                . collect($products)->map(
                    fn($product) =>
                    "{$product['name']}<br>{$product['quantity']} x Rp " .
                        number_format($product['price'], 0, ',', '.') .
                        " = Rp " . number_format($product['subtotal'], 0, ',', '.')
                )->implode('<br>')
                . "</div>
    ")
            ->success()
            ->actions([
                Action::make('print')
                    ->label('🖨 Print Nota')
                    ->color('danger') 
                    ->button()
                    ->url(route('filament.admin.nota.print', ['sale' => $sale->id]))
                    ->openUrlInNewTab(),
            ])            
            ->send();


        $this->resetPaymentData();
        $this->dispatch('paymentProcessed');
        $this->dispatch('payment-processed');
        $this->dispatch('transactionSuccessful');
    }


    public function resetPaymentData()
    {
        $this->cart = [];
        $this->payment = 0;
        $this->selectedCustomer = null;
        $this->usePoints = false;
    }
}
