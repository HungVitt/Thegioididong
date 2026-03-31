<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Khai báo tên bảng chính xác trong Database của bạn
    protected $table = 'products'; 
    
    // Khai báo khóa chính (vì bạn không dùng ID mặc định)
    protected $primaryKey = 'productID'; 
    
    // Tắt timestamps nếu bảng của bạn không có cột created_at và updated_at
    public $timestamps = false; 
}