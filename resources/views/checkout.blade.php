@extends('layouts.client')

@section('content')
@php 
    $total = 0; 
    foreach(session('cart', []) as $item) {
        $total += $item['price'] * $item['quantity'];
    }
@endphp

<div class="container mx-auto px-4 py-10 max-w-5xl text-left">
    {{-- Quay lại --}}
    <div class="mb-6">
        <a href="{{ route('cart') }}" class="text-blue-600 hover:underline flex items-center gap-2 font-medium">
            <i class="fa-solid fa-chevron-left text-xs"></i> Quay lại giỏ hàng
        </a>
    </div>

    <form action="{{ route('process.order') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            {{-- CỘT TRÁI: THÔNG TIN KHÁCH HÀNG --}}
            <div class="lg:col-span-7 space-y-6">
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                    <h3 class="text-xl font-bold mb-6 flex items-center gap-3 text-gray-800 uppercase italic">
                        <span class="bg-blue-600 text-white w-7 h-7 flex items-center justify-center rounded-full text-sm not-italic">1</span>
                        Thông tin khách hàng
                    </h3>
                    
                    <div class="space-y-4">
                        <div class="flex gap-6 mb-2">
                            <label class="flex items-center gap-2 cursor-pointer font-medium">
                                <input type="radio" name="gender" checked class="w-4 h-4 text-blue-600"> Anh
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer font-medium">
                                <input type="radio" name="gender" class="w-4 h-4 text-blue-600"> Chị
                            </label>
                        </div>

                        {{-- Ô Họ tên --}}
                        <div>
                            <input type="text" name="fullname" value="{{ old('fullname') }}" placeholder="Họ và tên (Bắt buộc)" 
                                   class="w-full border @error('fullname') border-red-500 @else border-gray-200 @enderror p-4 rounded-xl outline-none focus:border-blue-500 transition">
                            @error('fullname') <p class="text-red-500 text-xs mt-1 font-bold italic">{{ $message }}</p> @enderror
                        </div>

                        {{-- Ô Số điện thoại --}}
                        <div>
                            <input type="text" name="phone" value="{{ old('phone') }}" placeholder="Số điện thoại" 
                                   class="w-full border @error('phone') border-red-500 @else border-gray-200 @enderror p-4 rounded-xl outline-none focus:border-blue-500 transition">
                            @error('phone') <p class="text-red-500 text-xs mt-1 font-bold italic">{{ $message }}</p> @enderror
                        </div>

                        {{-- Ô Địa chỉ --}}
                        <div>
                            <input type="text" name="address" value="{{ old('address') }}" placeholder="Số nhà, tên đường, phường xã..." 
                                   class="w-full border @error('address') border-red-500 @else border-gray-200 @enderror p-4 rounded-xl outline-none focus:border-blue-500 transition">
                            @error('address') <p class="text-red-500 text-xs mt-1 font-bold italic">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <h3 class="text-xl font-bold mt-10 mb-6 flex items-center gap-3 text-gray-800 uppercase italic">
                        <span class="bg-blue-600 text-white w-7 h-7 flex items-center justify-center rounded-full text-sm not-italic">2</span>
                        Hình thức nhận hàng
                    </h3>
                    <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100 space-y-4">
                        <div class="flex gap-6">
                            <label class="flex items-center gap-2 font-bold text-blue-600 uppercase">
                                <input type="radio" name="delivery" checked> Giao tận nơi
                            </label>
                            <label class="flex items-center gap-2 font-medium text-gray-400 uppercase">
                                <input type="radio" name="delivery"> Nhận tại siêu thị
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            {{-- CỘT PHẢI: ĐƠN HÀNG & MÃ GIẢM GIÁ --}}
            <div class="lg:col-span-5">
                <div class="bg-white p-6 rounded-3xl shadow-lg border border-gray-50 sticky top-5">
                    <h3 class="font-bold text-lg mb-6 pb-4 border-b uppercase">Đơn hàng của bạn</h3>
                    
                    {{-- Danh sách sản phẩm --}}
                    <div class="space-y-4 mb-6 max-h-60 overflow-y-auto pr-2">
                        @foreach(session('cart', []) as $id => $details)
                            <div class="flex gap-4 items-center">
                                <img src="{{ asset('images/' . $details['slug'] . '.png') }}" class="w-12 h-12 object-contain border rounded-lg p-1 bg-gray-50">
                                <div class="flex-1 text-left">
                                    <p class="text-sm font-bold text-gray-800 line-clamp-1">{{ $details['name'] }}</p>
                                    <p class="text-xs text-gray-500">Số lượng: {{ $details['quantity'] }}</p>
                                </div>
                                <span class="font-bold text-sm">{{ number_format($details['price'] * $details['quantity']) }}đ</span>
                            </div>
                        @endforeach
                    </div>

                    {{-- Ô NHẬP MÃ GIẢM GIÁ (ĐÃ QUAY TRỞ LẠI) --}}
                    <div class="bg-orange-50 p-5 rounded-2xl border border-orange-100 mb-6 text-left">
                        <label class="block text-sm font-bold text-orange-700 mb-2 uppercase flex items-center gap-2">
                            <i class="fa-solid fa-ticket"></i> Mã giảm giá / Quà tặng
                        </label>
                        <div class="flex gap-2">
                            <input type="text" id="coupon_code" 
                                   class="flex-1 border border-orange-200 p-3 rounded-xl outline-none focus:border-orange-500 text-sm font-bold uppercase" 
                                   placeholder="Nhập mã (LUXURY)">
                            <button type="button" onclick="applyCoupon()" 
                                    class="bg-orange-500 text-white px-5 py-2 rounded-xl font-bold text-sm hover:bg-orange-600 transition shadow-md shadow-orange-100">
                                Áp dụng
                            </button>
                        </div>
                        <p id="coupon_msg" class="text-xs mt-2 hidden font-bold"></p>
                    </div>

                    {{-- TỔNG TIỀN --}}
                    <div class="space-y-3 pt-2">
                        <div class="flex justify-between text-gray-600 font-medium">
                            <span>Tạm tính:</span>
                            <span>{{ number_format($total) }}đ</span>
                        </div>
                        <div id="discount_row" class="flex justify-between text-green-600 hidden font-bold">
                            <span>Giảm giá (10%):</span>
                            <span id="discount_amount">-0đ</span>
                        </div>
                        <div class="flex justify-between items-center pt-4 border-t mt-4">
                            <span class="text-lg font-bold text-gray-800 uppercase tracking-tighter">Tổng tiền:</span>
                            <span id="final_total" class="text-2xl font-black text-red-600">{{ number_format($total) }}đ</span>
                        </div>
                    </div>

                    {{-- NÚT XÁC NHẬN --}}
                    <button type="submit" 
                       class="w-full bg-red-600 hover:bg-red-700 text-white py-5 rounded-2xl font-black text-xl mt-8 transition-all active:scale-95 shadow-xl shadow-red-100 uppercase tracking-wider">
                        Xác nhận đặt hàng
                    </button>
                    <p class="text-center text-xs text-gray-400 mt-4 italic italic">Bấm "Xác nhận" để hoàn tất đơn hàng</p>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function applyCoupon() {
    const code = document.getElementById('coupon_code').value.toUpperCase();
    const msg = document.getElementById('coupon_msg');
    const discountRow = document.getElementById('discount_row');
    const discountAmount = document.getElementById('discount_amount');
    const finalTotal = document.getElementById('final_total');
    
    let currentTotal = Number("{{ $total }}");
    
    if (code === 'LUXURY') {
        let discount = currentTotal * 0.1;
        let newTotal = currentTotal - discount;
        
        msg.innerHTML = "🎉 Áp dụng thành công! Giảm 10%";
        msg.className = "text-xs mt-2 text-green-600 font-bold";
        msg.classList.remove('hidden');
        
        discountRow.classList.remove('hidden');
        discountAmount.innerHTML = "-" + discount.toLocaleString('vi-VN') + "đ";
        finalTotal.innerHTML = newTotal.toLocaleString('vi-VN') + "đ";
    } else {
        msg.innerHTML = "❌ Mã không hợp lệ hoặc đã hết hạn";
        msg.className = "text-xs mt-2 text-red-500 font-medium";
        msg.classList.remove('hidden');
        discountRow.classList.add('hidden');
        finalTotal.innerHTML = currentTotal.toLocaleString('vi-VN') + "đ";
    }
}
</script>
@endsection