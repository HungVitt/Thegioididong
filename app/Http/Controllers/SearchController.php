<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // Nhớ dòng này để dùng được Model Product

class SearchController extends Controller
{
    public function index(Request $request)
    {
        // Lấy từ khóa từ ô nhập liệu "keyword"
        $keyword = $request->input('keyword');

        // Tìm sản phẩm có tên giống với từ khóa
        $products = Product::where('name', 'LIKE', "%{$keyword}%")->get();

        // Trả về view tìm kiếm cùng với danh sách sản phẩm tìm được
        return view('search', compact('products', 'keyword'));
    }
}