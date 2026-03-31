<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderDetail;

class CartController extends Controller
{
    public function index() {
        $cart = session()->get('cart', []);
        return view('cart', compact('cart'));
    }

    public function checkout() {
        $cart = session()->get('cart', []);
        return empty($cart) ? redirect()->route('cart') : view('checkout', compact('cart'));
    }

    public function addToCart($id) {
        $this->handleCart($id);
        return redirect()->back()->with('success', 'Đã thêm vào giỏ!');
    }

    public function buyNow($id) {
        $this->handleCart($id);
        return redirect()->route('checkout');
    }

    private function handleCart($id) {
        $product = Product::where('productID', $id)->first();
        if(!$product) return;
        $cart = session()->get('cart', []);
        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "product_id" => $id, 
                "name" => $product->name,
                "quantity" => 1, 
                "price" => $product->price, 
                "slug" => $product->slug
            ];
        }
        session()->put('cart', $cart);
    }

    public function processOrder(Request $request) {
        $request->validate([
            'fullname' => 'required',
            'phone' => 'required',
            'address' => 'required'
        ]);

        $cart = session()->get('cart', []);
        if(empty($cart)) return redirect()->route('home');

        $total = 0;
        foreach($cart as $item) { 
            $total += $item['price'] * $item['quantity']; 
        }

        // Bước A: Tạo Order mới
        $order = new Order();
        $randomHex = strtoupper(bin2hex(random_bytes(3)));
        
        // SỬA TẠI ĐÂY: Tạo ID bằng số (dùng timestamp) để khớp kiểu dữ liệu bigint
        $order->orderID = time() . rand(10, 99); 
        $order->order_code = 'TGDD-' . $randomHex;
        $order->userID = 'admin-001'; // Khớp với tài khoản admin-001 của Hùng
        $order->totalAmount = $total; 
        $order->address = $request->address;
        $order->status = 'pending';
        $order->save();

        // Bước B: Lưu chi tiết đơn hàng
        foreach($cart as $id => $item) {
            $detail = new OrderDetail();
            $detail->orderID = $order->orderID; // Truyền ID dạng số sang
            $detail->productID = $id;
            $detail->quantity = $item['quantity'];
            $detail->price = $item['price'];
            $detail->save();
        }

        session()->forget('cart');
        return redirect()->route('order.success')->with('order_code', $order->order_code);
    }
}