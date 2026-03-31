<div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm hover:shadow-lg transition flex flex-col justify-between h-full group">
    {{-- 1. Vùng click Ảnh và Tên --}}
    <a href="/san-pham/{{ $sp->slug }}" class="block mb-3">
        <div class="h-40 flex items-center justify-center bg-gray-50 rounded-lg overflow-hidden">
            <img src="{{ asset('images/' . $sp->slug . '.png') }}" 
                 class="max-h-full group-hover:scale-105 transition duration-300 object-contain"
                 onerror="this.src='https://via.placeholder.com/150'">
        </div>
        <div class="mt-2">
            {{-- Hiển thị ID thương hiệu --}}
            <span class="text-[10px] bg-blue-100 text-blue-600 px-2 py-0.5 rounded font-bold uppercase">
                ID: {{ $sp->brandID }}
            </span>
            <h3 class="font-bold text-sm h-10 line-clamp-2 text-gray-800 italic mt-1">{{ $sp->name }}</h3>
        </div>
    </a>

    {{-- 2. Vùng Giá và Nút bấm --}}
    <div class="mt-auto pt-2 border-t border-gray-50">
        <p class="text-red-600 font-bold text-lg mb-2">{{ number_format($sp->price) }}đ</p>
        
        <div class="flex justify-between items-center">
            <span class="text-[11px] text-gray-400 font-medium italic">Kho: {{ $sp->stock }}</span>
            
            {{-- Nút Thêm vào giỏ hàng - ĐÃ SỬA THÀNH productID --}}
            <a href="{{ route('add.to.cart', $sp->productID) }}"
               class="bg-blue-600 text-white w-9 h-9 rounded-lg hover:bg-blue-700 transition flex items-center justify-center shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </a>
        </div>
    </div>
</div>