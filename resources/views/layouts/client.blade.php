<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <title>Thế Giới Di Động | Luxury Watch</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap');
        body { font-family: 'Roboto', sans-serif; }
    </style>
</head>
<body class="bg-gray-100">
    <header class="bg-[#fed100] py-3 shadow-sm sticky top-0 z-50">
        <div class="container mx-auto flex items-center justify-between px-4">
            <div class="text-2xl font-black italic text-black uppercase cursor-pointer select-none" onclick="window.location.href='/'">
                THEGIOIDIDONG
            </div>
            
            <div class="flex-1 mx-10">
                <form action="{{ route('search') }}" method="GET" class="relative">
                    <input type="text" name="keyword" placeholder="Bạn tìm gì..." 
                           value="{{ request('keyword') }}"
                           class="w-full p-2 pl-4 pr-10 rounded-lg border-none focus:ring-2 focus:ring-orange-400 outline-none shadow-sm text-sm">
                    <button type="submit" class="absolute right-3 top-2 text-gray-400 hover:text-orange-500 transition">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </form>
            </div>

            <div class="flex gap-6 font-medium text-sm text-black items-center">
                <a href="{{ route('home') }}" class="cursor-pointer hover:underline hidden md:block">
                    Lịch sử đơn hàng
                </a>
                
                <a href="{{ route('cart') }}" class="relative bg-orange-500 px-4 py-2 rounded-lg text-white flex items-center gap-2 cursor-pointer hover:bg-orange-600 transition shadow-md">
                    <i class="fa-solid fa-cart-shopping text-lg"></i> 
                    <span class="font-bold">Giỏ hàng</span>
                    
                    @if(session('cart') && count(session('cart')) > 0)
                        <span class="absolute -top-2 -right-2 bg-red-600 text-white text-[10px] w-5 h-5 flex items-center justify-center rounded-full border-2 border-[#fed100] font-bold shadow-sm">
                            {{ count(session('cart')) }}
                        </span>
                    @endif
                </a>
            </div>
        </div>
    </header>

    <main class="min-h-screen container mx-auto px-4 mt-8">
        @yield('content')
    </main>

    <footer class="bg-white border-t border-gray-200 pt-10 pb-5 mt-16">
        <div class="container mx-auto px-4 text-gray-600 text-sm text-left">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-10">
                <div>
                    <h4 class="font-bold text-gray-800 mb-4 uppercase text-xs tracking-wider">Hỗ trợ khách hàng</h4>
                    <ul class="space-y-2">
                        <li class="hover:text-blue-600 cursor-pointer">Hướng dẫn mua online</li>
                        <li class="hover:text-blue-600 cursor-pointer">Chính sách trả góp</li>
                        <li class="hover:text-blue-600 cursor-pointer">Chính sách bảo hành</li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-gray-800 mb-4 uppercase text-xs tracking-wider">Về chúng tôi</h4>
                    <ul class="space-y-2">
                        <li class="hover:text-blue-600 cursor-pointer">Giới thiệu công ty</li>
                        <li class="hover:text-blue-600 cursor-pointer">Tuyển dụng</li>
                        <li class="hover:text-blue-600 cursor-pointer">Gửi góp ý, khiếu nại</li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-gray-800 mb-4 uppercase text-xs tracking-wider">Tổng đài hỗ trợ</h4>
                    <div class="space-y-2">
                        <p>Gọi mua: <span class="text-blue-600 font-bold">1900.232.460</span></p>
                        <p>Khiếu nại: <span class="text-blue-600 font-bold">1800.1062</span></p>
                    </div>
                </div>

                <div>
                    <h4 class="font-bold text-gray-800 mb-4 uppercase text-xs tracking-wider">Kết nối với chúng tôi</h4>
                    <div class="flex gap-4 text-2xl">
                        <i class="fa-brands fa-facebook cursor-pointer text-blue-600 hover:text-blue-800 transition"></i>
                        <i class="fa-brands fa-youtube cursor-pointer text-red-600 hover:text-red-700 transition"></i>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-100 pt-5 text-center text-[11px] text-gray-400 leading-relaxed">
                © 2026. Công ty cổ phần Thế Giới Di Động. <br>
                Địa chỉ: 128 Trần Quang Khải, P. Tân Định, Q.1, TP.Hồ Chí Minh.
            </div>
        </div>
    </footer>

    @if(session('success'))
        <div id="success-toast" class="fixed top-24 right-5 z-[100] bg-green-500 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center gap-3 transform transition-all duration-500">
            <i class="fa-solid fa-circle-check text-xl"></i> 
            <span class="font-bold">{{ session('success') }}</span>
        </div>
        <script>
            setTimeout(() => {
                const toast = document.getElementById('success-toast');
                if(toast) {
                    toast.style.opacity = '0';
                    toast.style.transform = 'translateX(100px)';
                    setTimeout(() => toast.remove(), 500);
                }
            }, 3000);
        </script>
    @endif

</body>
</html>