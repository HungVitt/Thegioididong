<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kho hàng - Thế Giới Di Động</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 flex min-h-screen">
    <div class="w-64 bg-black text-white p-6 hidden lg:flex flex-col">
        <h1 class="text-2xl font-black text-[#ffbc05] mb-10">TGDD WAREHOUSE</h1>
        <nav class="space-y-6 flex-1">
            <a href="#" class="flex items-center space-x-3 text-white border-r-4 border-[#ffbc05] -mr-6 pr-6"><i class="fas fa-box"></i> <span>Tồn kho hiện tại</span></a>
            <a href="#" class="flex items-center space-x-3 text-gray-400 hover:text-white transition"><i class="fas fa-file-import"></i> <span>Lịch sử nhập kho</span></a>
            <a href="#" class="flex items-center space-x-3 text-gray-400 hover:text-white transition"><i class="fas fa-exclamation-triangle"></i> <span>Hàng sắp hết</span></a>
        </nav>
        <div class="pt-6 border-t border-gray-800">
            <a href="{{ route('login') }}" class="text-red-500 flex items-center space-x-2 font-bold"><i class="fas fa-sign-out-alt"></i> <span>Đăng xuất</span></a>
        </div>
    </div>

    <div class="flex-1 p-10">
        <div class="flex justify-between items-center mb-10">
            <div>
                <h2 class="text-3xl font-black uppercase italic">Kiểm kê hàng hóa</h2>
                <p class="text-gray-500 font-medium">Hệ thống quản lý kho thời gian thực</p>
            </div>
            <div class="flex space-x-4">
                <button class="bg-white border-2 border-black px-6 py-2 rounded-xl font-bold hover:bg-gray-100">XUẤT FILE EXCEL</button>
                <button class="bg-black text-[#ffbc05] px-6 py-2 rounded-xl font-bold shadow-lg">+ NHẬP LÔ HÀNG MỚI</button>
            </div>
        </div>

        <div class="bg-white rounded-[30px] shadow-xl overflow-hidden border border-gray-100">
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-gray-400 uppercase text-[11px] font-black tracking-widest">
                    <tr>
                        <th class="p-6">Sản phẩm</th>
                        <th class="p-6 text-center">Số lượng tồn</th>
                        <th class="p-6">Vị trí kho</th>
                        <th class="p-6">Trạng thái</th>
                        <th class="p-6 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <tr class="hover:bg-yellow-50/30 transition">
                        <td class="p-6 flex items-center space-x-4">
                            <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center text-xl text-blue-500"><i class="fas fa-mobile-alt"></i></div>
                            <div>
                                <div class="font-black text-gray-800">iPhone 15 Pro Max 256GB</div>
                                <div class="text-[10px] text-gray-400">ID: SP-TGDD-001</div>
                            </div>
                        </td>
                        <td class="p-6 text-center font-black text-xl">124</td>
                        <td class="p-6"><span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-[10px] font-black uppercase">Khu A-01</span></td>
                        <td class="p-6"><span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-[10px] font-black uppercase">Còn hàng nhiều</span></td>
                        <td class="p-6 text-right"><button class="p-2 hover:bg-gray-200 rounded-lg"><i class="fas fa-sync-alt text-gray-400"></i></button></td>
                    </tr>
                    <tr class="hover:bg-yellow-50/30 transition">
                        <td class="p-6 flex items-center space-x-4">
                            <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center text-xl text-yellow-500"><i class="fas fa-tablet-alt"></i></div>
                            <div>
                                <div class="font-black text-gray-800">iPad Pro M2 11-inch</div>
                                <div class="text-[10px] text-gray-400">ID: SP-TGDD-042</div>
                            </div>
                        </td>
                        <td class="p-6 text-center font-black text-xl text-red-500">03</td>
                        <td class="p-6"><span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-[10px] font-black uppercase">Khu B-12</span></td>
                        <td class="p-6"><span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-[10px] font-black uppercase italic">Sắp hết hàng</span></td>
                        <td class="p-6 text-right"><button class="p-2 hover:bg-gray-200 rounded-lg"><i class="fas fa-sync-alt text-gray-400"></i></button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>