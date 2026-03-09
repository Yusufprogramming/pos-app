<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    
    protected $fillable = [
        'user_id',
        'customer_id',
        'customer_name',
        'date',
        'reference',
        'total_amount',
        'discount',
        'net_total',
        'payment',
        'change',
    ];

    public function getTotalAmountFormattedAttribute()
    {
        return number_format($this->total_amount, 0, ',', '.');
    }

    public function setTotalAmountAttribute($value)
    {
        // Bersihkan karakter non angka, simpan sebagai integer
        $this->attributes['total_amount'] = (int) preg_replace('/[^\d]/', '', $value);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function items()
    {
        return $this->hasMany(SaleDetail::class, 'sale_id');
    }

    public function saleDetails()
    {
        return $this->hasMany(SaleDetail::class, 'sale_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function user(): BelongsTo
    {
       return $this->belongsTo(User::class, 'user_id');
    }
}
