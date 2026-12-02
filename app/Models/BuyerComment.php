<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BuyerComment extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $table = 'buyers_comments';



    public function order()
    {
        return $this->belongsTo(Order::class);
    }



    public function cart_item()
    {
        return $this->belongsTo(CartItem::class);
    }
}
