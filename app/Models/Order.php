<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Morilog\Jalali\Jalalian;

class Order extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'status' => OrderStatus::class,
        'customer' => 'array',
        'notes' => 'array'
    ];



    public function displayNotes(): array
    {
        return array_filter(is_array($this->notes) ? $this->notes : [], function ($value, $key) {
            return !in_array($key, ['torobpay', 'gateway_fee', 'gateway_fee_percent'], true)
                && is_scalar($value);
        }, ARRAY_FILTER_USE_BOTH);
    }

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }



    public function transaction()
    {
        return $this->hasOne(Transaction::class);
    }



    public function address()
    {
        return $this->belongsTo(Address::class);
    }



    public function satisfactions()
    {
        return $this->hasMany(BuyerComment::class, 'order_id');
    }



    public function scopeWithCheckUser($query)
    {
        return $query->whereHas('cart', function($query){
            $query->where('user_id', auth()->guard('customer')->id());
        });
    }



    public static function createFactorNum()
    {
        $orderCount = self::whereDate('created_at', Carbon::today())->count();
        $length = strlen((string)$orderCount);
        $extraCode = '';
        for ($i = 0; $i < 4 - $length; $i++){
            $extraCode .= '0';
        }

        return Jalalian::fromCarbon(Carbon::today())->format('ymd').$extraCode.($orderCount+1);
    }
}
