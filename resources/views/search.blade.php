@extends('layouts.client')

@section('content')
<div class="container mx-auto px-4 py-8 text-left">
    <div class="mb-6">
        <h2 class="text-2xl font-bold">Kết quả tìm kiếm cho: <span class="text-blue-600">"{{ $keyword }}"</span></h2>
        <p class="text-gray-500 text-sm">Tìm thấy {{ $products->count() }} sản phẩm</p>
    </div>
    
    @if($products->isEmpty())
        <div class="bg-white p-10 rounded-2xl text-center shadow-sm border border-gray-100">
            <img src="https://cdn-icons-png.flaticon.com/512/6134/6134065.png" class="w-32 mx-auto mb-4 opacity-50">
            <p class="text-gray-500 text-lg">Rất tiếc, không tìm thấy sản phẩm nào phù hợp.</p>
            <a href="{{ route('home') }}" class="text-blue-600 font-bold hover:underline mt-4 block italic">Quay lại trang chủ để xem các mẫu khác nhé Hùng!</a>
        </div>
    @else
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
            @foreach($products as $product)
                <div class="bg-white p-4 rounded-xl shadow-sm hover:shadow-md transition border border-gray-100 group">
                    <a href="{{ route('product.detail', $product->slug) }}">
                        <div class="overflow-hidden mb-3">
                            <img src="{{ asset('images/' . $product->slug . '.png') }}" class="w-full h-40 object-contain group-hover:scale-105 transition duration-300">
                        </div>
                        <h3 class="font-bold text-sm line-clamp-2 h-10 text-gray-800">{{ $product->name }}</h3>
                        <p class="text-red-600 font-black mt-2 text-lg">{{ number_format($product->price) }}₫</p>
                    </a>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection