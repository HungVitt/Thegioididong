<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ thống Quản trị - Thế Giới Di Động</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700;900&display=swap');
        body { font-family: 'Roboto', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex" x-data="{ tab: 'overview', openSide: true }">

    <aside class="bg-[#1a1a1a] text-white transition-all duration-300 shadow-2xl flex-shrink-0" 
           :class="openSide ? 'w-64' : 'w-20'">
        <div class="h-20 flex items-center justify-center bg-[#ffbc05] text-black font-black text-2xl">
            <span x-show="openSide">TGDD ADMIN</span>
            <span x-show="!openSide">TG</span>
        </div>
        
        <nav class="mt-8 px-4 space-y-2">
            <button @click="tab = 'overview'" 
                    :class="tab === 'overview' ? 'bg-[#ffbc05] text-black' : 'text-gray-400 hover:bg-gray-800'" 
                    class="w-full flex items-center p-3 rounded-xl font-bold transition">
                <i class="fas fa-chart-line w-6"></i>
                <span class="ml-3" x-show="openSide">Tổng quan</span>
            </button>

            <button @click="tab = 'best_seller'" 
                    :class="tab === 'best_seller' ? 'bg-[#ffbc05] text-black' : 'text-gray-400 hover:bg-gray-800'" 
                    class="w-full flex items-center p-3 rounded-xl font-bold transition">
                <i class="fas fa-fire w-6"></i>
                <span class="ml-3" x-show="openSide">Hàng bán chạy</span>
            </button>

            <button @click="tab = 'users'" 
                    :class="tab === 'users' ? 'bg-[#ffbc05] text-black' : 'text-gray-400 hover:bg-gray-800'" 
                    class="w-full flex items-center p-3 rounded-xl font-bold transition">
                <i class="fas fa-users w-6"></i>
                <span class="ml-3" x-show="openSide">Người dùng</span>
            </button>

            <div class="pt-10 border-t border-gray-700 mt-10">
                <a href="{{ route('home') }}" class="flex items-center p-3 text-gray-500 hover:text-white transition">
                    <i class="fas fa-home w-6"></i>
                    <span class="ml-3" x-show="openSide">Về trang chủ</span>
                </a>
            </div>
        </nav>
    </aside>

    <main class="flex-1 flex flex-col overflow-hidden">
        <header class="bg-white shadow-sm h-20 flex items-center justify-between px-8 z-10">
            <button @click="openSide = !openSide" class="text-gray-500 hover:text-black">
                <i class="fas fa-bars text-xl"></i>
            </button>
            <div class="flex items-center space-x-4">
                <div class="text-right">
                    <p class="text-sm font-bold">Hùng Admin</p>
                    <p class="text-[10px] text-green-500 font-bold uppercase tracking-widest">Online</p>
                </div>
                <img src="https://ui-avatars.com/api/?name=Hung&background=ffbc05&color=000" class="w-10 h-10 rounded-full border-2 border-[#ffbc05]">
            </div>
        </header>

        <div class="p-8 overflow-y-auto">
            
            <div x-show="tab === 'overview'" x-transition>
                <h2 class="text-2xl font-black uppercase mb-6">Báo cáo doanh thu</h2>
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                    <div class="lg:col-span-2 bg-white p-6 rounded-3xl shadow-sm border">
                        <h3 class="font-bold text-gray-500 mb-4 uppercase text-xs tracking-wider">Xu hướng doanh thu theo thời gian</h3>
                        <canvas id="revenueChart" height="120"></canvas>
                    </div>
                    <div class="bg-black text-[#ffbc05] p-8 rounded-3xl shadow-xl flex flex-col justify-center border-b-8 border-[#ffbc05]">
                        <p class="text-xs uppercase font-bold opacity-60">Tổng doanh thu năm 2026</p>
                        <p class="text-5xl font-black mt-4 italic">12.8 tỷ</p>
                        <div class="mt-6 flex items-center text-white text-sm">
                            <span class="bg-green-500 p-1 rounded mr-2"><i class="fas fa-arrow-up"></i></span>
                            <span>+15% so với cùng kỳ</span>
                        </div>
                    </div>
                </div>
            </div>

            <div x-show="tab === 'best_seller'" x-transition>
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-black uppercase">🔥 Sản phẩm bán chạy nhất</h2>
                    <div class="flex bg-white rounded-lg p-1 shadow-sm border">
                        <button class="px-4 py-1 text-xs font-bold bg-[#ffbc05] rounded-md">Tuần</button>
                        <button class="px-4 py-1 text-xs font-bold hover:bg-gray-100 rounded-md">Tháng</button>
                    </div>
                </div>

                <div class="bg-white rounded-3xl shadow-sm border overflow-hidden">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 border-b">
                            <tr class="text-gray-400 text-[11px] uppercase tracking-widest">
                                <th class="px-8 py-5">Hạng</th>
                                <th class="px-8 py-5">Sản phẩm</th>
                                <th class="px-8 py-5">Đã bán</th>
                                <th class="px-8 py-5">Tỷ lệ thị phần</th>
                                <th class="px-8 py-5 text-right">Doanh thu</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm font-medium">
                            <tr class="hover:bg-gray-50 transition border-b border-gray-50">
                                <td class="px-8 py-6"><span class="bg-yellow-400 text-black w-8 h-8 flex items-center justify-center rounded-full font-black">1</span></td>
                                <td class="px-8 py-6 flex items-center">
                                    <img src="https://cdn.tgdd.vn/Products/Images/42/305658/iphone-15-pro-max-blue-thumb-600x600.jpg" class="w-12 h-12 rounded-lg mr-4 border">
                                    <div>
                                        <p class="font-bold">iPhone 15 Pro Max</p>
                                        <p class="text-[10px] text-gray-400 italic">ID: #IP15PM</p>
                                    </div>
                                </td>
                                <td class="px-8 py-6 font-black">842</td>
                                <td class="px-8 py-6 w-64">
                                    <div class="w-full bg-gray-100 rounded-full h-2">
                                        <div class="bg-[#ffbc05] h-full rounded-full" style="width: 85%"></div>
                                    </div>
                                    <p class="text-[10px] mt-1 text-gray-400 font-bold">85.0%</p>
                                </td>
                                <td class="px-8 py-6 text-right font-black text-gray-900 text-lg">25.2 tỷ</td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-8 py-6"><span class="bg-gray-200 text-black w-8 h-8 flex items-center justify-center rounded-full font-black">2</span></td>
                                <td class="px-8 py-6 flex items-center">
                                    <img src="https://cdn.tgdd.vn/Products/Images/42/307174/samsung-galaxy-s24-ultra-grey-thumb-600x600.jpg" class="w-12 h-12 rounded-lg mr-4 border">
                                    <div>
                                        <p class="font-bold">Samsung Galaxy S24 Ultra</p>
                                        <p class="text-[10px] text-gray-400 italic">ID: #S24U</p>
                                    </div>
                                </td>
                                <td class="px-8 py-6 font-black">615</td>
                                <td class="px-8 py-6 w-64">
                                    <div class="w-full bg-gray-100 rounded-full h-2">
                                        <div class="bg-black h-full rounded-full" style="width: 60%"></div>
                                    </div>
                                    <p class="text-[10px] mt-1 text-gray-400 font-bold">60.2%</p>
                                </td>
                                <td class="px-8 py-6 text-right font-black text-gray-900 text-lg">18.4 tỷ</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div x-show="tab === 'users'" x-transition>
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-black uppercase text-gray-800">Quản lý người dùng</h2>
                    <button class="bg-black text-[#ffbc05] px-6 py-2 rounded-xl font-bold hover:bg-[#ffbc05] hover:text-black transition uppercase text-xs">+ Thêm tài khoản</button>
                </div>
                
                <div class="bg-white rounded-3xl shadow-sm border overflow-hidden">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 border-b text-gray-400 text-[11px] uppercase tracking-widest font-bold">
                            <tr>
                                <th class="px-8 py-5">Thông tin khách</th>
                                <th class="px-8 py-5">Vai trò</th>
                                <th class="px-8 py-5">Chi tiêu</th>
                                <th class="px-8 py-5">Trạng thái</th>
                                <th class="px-8 py-5 text-center">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm font-medium divide-y divide-gray-50">
                            <tr>
                                <td class="px-8 py-6 flex items-center">
                                    <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold mr-4">HA</div>
                                    <div>
                                        <p class="text-gray-900 font-bold">Hùng Admin</p>
                                        <p class="text-xs text-gray-400">admin@tgdd.com</p>
                                    </div>
                                </td>
                                <td class="px-8 py-6"><span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-[10px] font-black uppercase">Admin</span></td>
                                <td class="px-8 py-6 font-bold">--</td>
                                <td class="px-8 py-6"><span class="flex items-center text-green-500 font-bold text-xs"><i class="fas fa-circle text-[8px] mr-2"></i> Hoạt động</span></td>
                                <td class="px-8 py-6 text-center">
                                    <button class="text-blue-500 mr-4 hover:scale-110 transition"><i class="fas fa-edit"></i></button>
                                    <button class="text-red-400 hover:scale-110 transition"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>

    <script>
        // Biểu đồ doanh thu
        const ctx = document.getElementById('revenueChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['T1', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'T8', 'T9', 'T10', 'T11', 'T12'],
                datasets: [{
                    label: 'Doanh thu (Triệu VNĐ)',
                    data: [500, 750, 450, 1100, 1400, 1300, 1800, 1600, 2100, 2500, 2300, 3100],
                    borderColor: '#ffbc05',
                    backgroundColor: 'rgba(255, 188, 5, 0.1)',
                    borderWidth: 4,
                    pointBackgroundColor: '#000',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { 
                    y: { beginAtZero: true, grid: { color: '#f3f4f6' } },
                    x: { grid: { display: false } }
                }
            }
        });
    </script>
</body>
</html>