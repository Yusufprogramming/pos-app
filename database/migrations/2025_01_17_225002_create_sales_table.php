<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->string('customer_name');
            $table->unsignedBigInteger('discount');
            $table->unsignedBigInteger('total_amount');
            $table->unsignedBigInteger('payment'); 
            $table->unsignedBigInteger('change');
            $table->date('date');
            $table->string('reference')->unique();
            $table->timestamps();
        });
    }
    
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};

// $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
// $table->unsignedBigInteger('amount_paid')->default(0); // Jumlah yang sudah dibayar.
// $table->unsignedBigInteger('remaining_balance')->nullable(); // Sisa saldo (jika ada).
// $table->string('payment_method')->nullable(); // Metode pembayaran (cash, card, dll.).
// $table->enum('status', ['pending', 'paid'])->default('pending'); // Status transaksi.
