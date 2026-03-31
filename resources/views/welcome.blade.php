<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập & Đăng ký - Thế Giới Di Động</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700;900&display=swap');
        body { font-family: 'Roboto', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white shadow-2xl rounded-[30px] overflow-hidden flex max-w-5xl w-full min-h-[650px]" x-data="{ isLogin: true }">
        
        <div class="hidden lg:flex lg:w-1/2 bg-[#ffbc05] p-12 flex-col justify-between text-black relative">
            <div class="relative z-10">
                <img src="https://mwg.vn/wp-content/uploads/2016/01/logo-the-gioi-di-dong.png" class="w-48 mb-6">
                <h2 class="text-4xl font-black uppercase tracking-tighter leading-tight">
                    Mua sắm <br> Trải nghiệm <br> Đẳng cấp
                </h2>
                <p class="mt-6 text-lg font-medium opacity-80">
                    Đăng ký thành viên để nhận ngay nhiều ưu đãi hấp dẫn và quản lý đơn hàng dễ dàng hơn.
                </p>
            </div>

            <div class="relative z-10">
                <div class="flex items-center space-x-4 mb-4">
                    <i class="fas fa-shield-alt text-2xl"></i>
                    <span class="text-sm font-bold">Bảo mật thông tin khách hàng 100%</span>
                </div>
                <p class="text-xs opacity-60">© 2026 Thế Giới Di Động - Toàn quyền sở hữu</p>
            </div>

            <div class="absolute top-[-10%] right-[-10%] w-64 h-64 bg-black/5 rounded-full"></div>
            <div class="absolute bottom-[-5%] left-[-5%] w-40 h-40 bg-black/5 rounded-full"></div>
        </div>

        <div class="w-full lg:w-1/2 p-10 md:p-16 flex flex-col justify-center bg-white">
            
            <div class="flex border-b border-gray-100 mb-10">
                <button @click="isLogin = true" 
                        :class="isLogin ? 'border-[#ffbc05] text-black font-black' : 'border-transparent text-gray-400'"
                        class="flex-1 pb-4 text-sm tracking-widest border-b-4 transition-all duration-300">
                    ĐĂNG NHẬP
                </button>
                <button @click="isLogin = false" 
                        :class="!isLogin ? 'border-[#ffbc05] text-black font-black' : 'border-transparent text-gray-400'"
                        class="flex-1 pb-4 text-sm tracking-widest border-b-4 transition-all duration-300">
                    ĐĂNG KÝ MỚI
                </button>
            </div>

            <div x-show="isLogin" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-x-4">
                <div class="mb-8">
                    <h3 class="text-2xl font-bold text-gray-800">Chào mừng trở lại!</h3>
                    <p class="text-gray-500 mt-2">Nhập thông tin để tiếp tục mua sắm</p>
                </div>

                <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Email / Số điện thoại</label>
                        <div class="relative">
                            <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-gray-300"></i>
                            <input type="email" name="email" placeholder="admin@tgdd.com" required
                                   class="w-full pl-12 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#ffbc05] focus:bg-white outline-none transition-all">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Mật khẩu</label>
                        <div class="relative">
                            <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-300"></i>
                            <input type="password" name="password" placeholder="••••••••" required
                                   class="w-full pl-12 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#ffbc05] focus:bg-white outline-none transition-all">
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-xs">
                        <label class="flex items-center cursor-pointer text-gray-500">
                            <input type="checkbox" class="mr-2 accent-[#ffbc05]"> Ghi nhớ tôi
                        </label>
                        <a href="#" class="text-blue-600 font-bold">Quên mật khẩu?</a>
                    </div>

                    <button type="submit" class="w-full bg-[#ffbc05] hover:bg-black hover:text-[#ffbc05] text-black font-black py-4 rounded-xl shadow-lg transition-all active:scale-95 uppercase">
                        Vào mua hàng
                    </button>
                </form>
            </div>

            <div x-show="!isLogin" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-x-4">
                <div class="mb-8">
                    <h3 class="text-2xl font-bold text-gray-800">Tạo tài khoản mới</h3>
                    <p class="text-gray-500 mt-2">Trở thành thành viên của TGDD ngay hôm nay</p>
                </div>

                <form action="{{ route('register') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Họ tên của bạn</label>
                        <input type="text" name="name" placeholder="Nguyễn Văn A" required
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#ffbc05] outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Địa chỉ Email</label>
                        <input type="email" name="email" placeholder="example@gmail.com" required
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#ffbc05] outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Mật khẩu mới</label>
                        <input type="password" name="password" placeholder="Tối thiểu 8 ký tự" required
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#ffbc05] outline-none">
                    </div>

                    <button type="submit" class="w-full bg-black text-[#ffbc05] hover:bg-[#ffbc05] hover:text-black font-black py-4 rounded-xl shadow-lg transition-all active:scale-95 uppercase mt-4">
                        Đăng ký thành viên
                    </button>
                </form>
            </div>

            <div class="mt-8 pt-6 border-t border-gray-50 text-center">
                <a href="{{ route('home') }}" class="text-sm text-gray-400 hover:text-black transition">
                    <i class="fas fa-arrow-left mr-2"></i> Tiếp tục mua sắm mà không đăng nhập
                </a>
            </div>
        </div>
    </div>

</body>
</html>