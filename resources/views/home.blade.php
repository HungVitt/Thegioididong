@extends('layouts.client')

@section('content')
    {{-- Banner quảng cáo --}}
    <div class="w-full h-48 bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl mb-10 flex items-center px-10 text-white shadow-lg">
        <div>
            <h1 class="text-3xl font-bold uppercase">Tuần lễ Samsung</h1>
            <p class="mt-2">Giảm giá đến 30% cho các dòng Galaxy S24</p>
            <button class="mt-4 bg-yellow-400 text-black px-6 py-2 rounded-full font-bold hover:bg-yellow-300">Mua ngay</button>
        </div>
    </div>

    {{-- Phần Điện thoại --}}
    <div class="mb-12">
        <h2 class="text-xl font-bold mb-6 flex items-center gap-2 uppercase">
            <span class="bg-yellow-400 w-2 h-6 rounded-full"></span> Điện thoại mới nhất
        </h2>
        <div class="grid grid-cols-2 md:grid-cols-5 gap-5">
            {{-- Thêm ->values() để reset index, tránh lỗi truyền biến vào component --}}
            @foreach($ds_san_pham->where('categoryID', 1)->values() as $sp)
                @include('components.product-card', ['sp' => $sp])
            @endforeach
        </div>
    </div>

    {{-- Phần Laptop --}}
    <div class="mb-12">
        <h2 class="text-xl font-bold mb-6 flex items-center gap-2 uppercase">
            <span class="bg-blue-600 w-2 h-6 rounded-full"></span> Laptop bán chạy
        </h2>
        <div class="grid grid-cols-2 md:grid-cols-5 gap-5">
            {{-- Thêm ->values() để reset index --}}
            @foreach($ds_san_pham->where('categoryID', 2)->values() as $sp)
                @include('components.product-card', ['sp' => $sp])
            @endforeach
        </div>
    </div>
@endsection