<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'orderID';
    
    public $incrementing = false; 
    protected $keyType = 'int'; // Sửa thành int vì DB là bigint

    public $timestamps = true;
    const UPDATED_AT = null; // Tắt updated_at vì DB không có

    protected $fillable = ['orderID', 'order_code', 'userID', 'totalAmount', 'status', 'address'];

    public function details()
    {
        return $this->hasMany(OrderDetail::class, 'orderID', 'orderID');
    }
}