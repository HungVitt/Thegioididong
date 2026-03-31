<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>{{ $product->name }} - TGDD</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <main class="max-w-6xl mx-auto my-10 p-8 bg-white rounded-[40px] shadow-2xl border border-gray-100">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16">
            <div>
                <div class="bg-gray-100 rounded-3xl p-10 mb-8 flex justify-center">
                    <img src="https://via.placeholder.com/400x500" class="hover:scale-105 transition duration-500">
                </div>
                <div class="p-6 bg-yellow-50 rounded-3xl border border-yellow-200 shadow-sm">
                    <h3 class="font-black text-gray-800 mb-2 uppercase italic text-sm">⭐ Đánh giá khách hàng</h3>
                    <div class="flex items-center space-x-2">
                        <span class="text-4xl font-black text-yellow-600">4.9/5</span>
                        <div class="text-yellow-400"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    </div>
                </div>
            </div>

            <div class="flex flex-col justify-center">
                <h1 class="text-4xl font-black text-gray-900 leading-tight mb-4 uppercase">{{ $product->name }}</h1>
                <div class="mb-8 font-black text-5xl text-red-600 tracking-tighter">
                    {{ number_format($product->price, 0, ',', '.') }}đ
                </div>

                <div class="p-6 bg-blue-50 rounded-3xl border-l-8 border-blue-500 mb-10 shadow-sm">
                    <p class="text-gray-700 italic leading-relaxed text-sm">"{{ $product->description }}"</p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <a href="{{ route('buy.now', $product->productID) }}" class="bg-red-600 text-white text-center py-5 rounded-2xl font-black uppercase hover:bg-black transition duration-300 shadow-lg">MUA NGAY</a>
                    <a href="{{ route('add.to.cart', $product->productID) }}" class="border-2 border-black text-black text-center py-5 rounded-2xl font-black uppercase hover:bg-black hover:text-white transition duration-300">THÊM GIỎ</a>
                </div>
            </div>
        </div>

        <div class="mt-20">
            <h2 class="text-2xl font-black mb-6 border-b-4 border-[#ffbc05] inline-block uppercase italic">Thông số kỹ thuật</h2>
            <div class="max-w-2xl bg-gray-50 rounded-[30px] overflow-hidden border border-gray-200">
                <table class="w-full text-sm">
                    <tr class="border-b border-gray-200"><td class="p-5 font-bold text-gray-400 bg-gray-100/50 w-1/3">Màn hình:</td><td class="p-5 font-black text-gray-800 italic">OLED, 120Hz</td></tr>
                    <tr class="border-b border-gray-200"><td class="p-5 font-bold text-gray-400 bg-gray-100/50">Chip xử lý:</td><td class="p-5 font-black text-gray-800 italic">A17 Pro / Snapdragon 8 Gen 3</td></tr>
                    <tr><td class="p-5 font-bold text-gray-400 bg-gray-100/50">Pin:</td><td class="p-5 font-black text-gray-800 italic">5,000 mAh</td></tr>
                </table>
            </div>
        </div>
    </main>
</body>
</html>