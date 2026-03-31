@extends('layouts.client')

@section('content')
<div class="container mx-auto px-4 py-20">
    <div class="max-w-2xl mx-auto text-center bg-white p-12 rounded-3xl shadow-2xl border border-gray-50">
        {{-- Icon tích xanh --}}
        <div class="mb-8 flex justify-center">
            <div class="w-24 h-24 bg-green-100 text-green-600 rounded-full flex items-center justify-center text-5xl animate-bounce">
                <i class="fa-solid fa-check"></i>
            </div>
        </div>

        <h1 class="text-3xl font-black text-gray-800 mb-4 uppercase">Đặt hàng thành công!</h1>
        <p class="text-gray-600 mb-8 leading-relaxed">
            Cảm ơn bạn đã tin tưởng lựa chọn sản phẩm của chúng mình.<br>
            Mã đơn hàng của bạn là: <span class="font-bold text-blue-600">#TGDD-{{ rand(100000, 999999) }}</span>
        </p>

        <div class="bg-gray-50 rounded-2xl p-6 mb-10 text-left border border-dashed border-gray-300">
            <h4 class="font-bold text-sm uppercase mb-3 text-gray-500">Dự kiến giao hàng:</h4>
            <p class="font-bold text-gray-800">Trước 10:00 - Ngày mai ({{ date('d/m/Y', strtotime('+1 day')) }})</p>
            <p class="text-sm text-gray-500 mt-2 italic">* Nhân viên sẽ gọi điện xác nhận trước khi giao.</p>
        </div>

        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="/" class="bg-blue-600 text-white px-8 py-4 rounded-xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-100">
                Tiếp tục mua sắm
            </a>
            <a href="#" class="border-2 border-gray-200 text-gray-600 px-8 py-4 rounded-xl font-bold hover:bg-gray-50 transition text-center">
                Xem lịch sử đơn hàng
            </a>
        </div>
    </div>
</div>
@endsection