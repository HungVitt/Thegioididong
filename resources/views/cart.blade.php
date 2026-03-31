@extends('layouts.client')

@section('content')
<div class="container mx-auto px-4 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- Cột bên trái --}}
        <div class="lg:col-span-2 space-y-4">
            <h2 class="text-xl font-bold uppercase mb-4">Giỏ hàng của bạn</h2>
            
            @if(session('cart') && count(session('cart')) > 0)
                @foreach(session('cart') as $id => $details)
                    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center gap-4">
                        <img src="{{ asset('images/' . ($details['slug'] ?? '') . '.png') }}" 
                             class="w-20 h-20 object-contain bg-gray-50 rounded-lg"
                             onerror="this.src='https://via.placeholder.com/150'">
                        
                        <div class="flex-1">
                            <h3 class="font-bold text-gray-800">{{ $details['name'] }}</h3>
                            <p class="text-red-600 font-bold">{{ number_format($details['price']) }}đ</p>
                            
                            {{-- Nút Xóa nằm ở đây --}}
                            <a href="{{ route('cart.remove', $id) }}" 
                               class="text-xs text-gray-400 hover:text-red-500 italic mt-2 inline-block">
                                <i class="fa-solid fa-trash-can"></i> Xóa khỏi giỏ
                            </a>
                        </div>

                        {{-- Bộ nút Tăng/Giảm --}}
                        <div class="flex items-center border border-gray-200 rounded-lg overflow-hidden shadow-sm">
                            <a href="{{ route('cart.update', ['id' => $id, 'type' => 'minus']) }}" 
                               class="px-3 py-1 bg-gray-50 hover:bg-gray-200 text-gray-600 font-bold">-</a>
                            
                            <span class="px-4 py-1 font-bold text-blue-600 bg-white">
                                {{ $details['quantity'] }}
                            </span>
                            
                            <a href="{{ route('cart.update', ['id' => $id, 'type' => 'plus']) }}" 
                               class="px-3 py-1 bg-gray-50 hover:bg-gray-200 text-gray-600 font-bold">+</a>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="text-center bg-white p-10 rounded-2xl shadow-sm border border-dashed border-gray-300">
                    <p class="text-gray-500">Giỏ hàng đang trống!</p>
                    <a href="/" class="bg-blue-600 text-white px-8 py-2 rounded-full font-bold mt-4 inline-block">Mua ngay</a>
                </div>
            @endif
        </div>

        {{-- Cột bên phải --}}
        @if(session('cart') && count(session('cart')) > 0)
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 h-fit">
                <h3 class="font-bold text-lg mb-4">Tạm tính</h3>
                @php $total = 0; @endphp
                @foreach((array) session('cart') as $id => $details)
                    @php $total += $details['price'] * $details['quantity']; @endphp
                @endforeach
                <div class="flex justify-between mb-6">
                    <span>Tổng cộng:</span>
                    <span class="text-2xl font-black text-red-600">{{ number_format($total) }}đ</span>
                </div>
                <button class="w-full bg-orange-500 text-white py-4 rounded-xl font-bold uppercase">Thanh toán ngay</button>
            </div>
        @endif

    </div>
</div>
@endsection