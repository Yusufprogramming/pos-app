<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiscountEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'discount_percentage', 
        'points_required', 
        'max_discount',
        'start_date', 
        'end_date'
    ];

    public static function getCurrentDiscount()
    {
        return self::whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now())
            ->orderByDesc('discount_percentage')
            ->value('discount_percentage') ?? 0;
    }
}
