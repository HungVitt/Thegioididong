<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    protected $table = 'order_details';
    public $timestamps = false; // Bảng chi tiết không có timestamps

    protected $fillable = ['orderID', 'productID', 'quantity', 'price'];

    public function product()
    {
        return $this->belongsTo(Product::class, 'productID', 'productID');
    }
}