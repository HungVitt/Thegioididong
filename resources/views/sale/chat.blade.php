<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sale Center - Thế Giới Di Động</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100 h-screen overflow-hidden">
    <div class="flex h-full">
        <div class="w-80 bg-white border-r flex flex-col">
            <div class="p-6 bg-[#ffbc05] text-black font-black flex justify-between items-center">
                <span>TƯ VẤN KHÁCH HÀNG</span>
                <i class="fas fa-edit"></i>
            </div>
            <div class="p-4 border-b">
                <input type="text" placeholder="Tìm khách hàng..." class="w-full p-2 bg-gray-100 rounded-lg text-sm outline-none">
            </div>
            <div class="flex-1 overflow-y-auto">
                <div class="p-4 flex items-center space-x-3 bg-blue-50 border-l-4 border-blue-500 cursor-pointer">
                    <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold">KH</div>
                    <div class="flex-1">
                        <h4 class="text-sm font-bold">Nguyễn Văn Minh</h4>
                        <p class="text-xs text-gray-500 truncate">iPhone 15 Pro Max còn hàng màu Titan không shop?</p>
                    </div>
                    <span class="text-[10px] text-blue-500 font-bold">2 phút</span>
                </div>
                <div class="p-4 flex items-center space-x-3 hover:bg-gray-50 cursor-pointer border-b border-gray-50">
                    <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center text-white font-bold">TH</div>
                    <div class="flex-1">
                        <h4 class="text-sm font-bold">Trần Thị Hoa</h4>
                        <p class="text-xs text-gray-500 truncate">Đơn hàng #5543 của mình bao giờ giao tới?</p>
                    </div>
                    <span class="text-[10px] text-gray-400">1 giờ</span>
                </div>
            </div>
        </div>

        <div class="flex-1 flex flex-col bg-[#f0f2f5]">
            <header class="h-16 bg-white border-b flex items-center justify-between px-6 shadow-sm">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gray-200 rounded-full"></div>
                    <div>
                        <h4 class="text-sm font-bold">Nguyễn Văn Minh</h4>
                        <p class="text-[10px] text-green-500 font-bold">● Đang trực tuyến</p>
                    </div>
                </div>
                <div class="flex space-x-4 text-gray-400">
                    <i class="fas fa-phone-alt cursor-pointer hover:text-black"></i>
                    <i class="fas fa-video cursor-pointer hover:text-black"></i>
                    <i class="fas fa-info-circle cursor-pointer hover:text-black"></i>
                </div>
            </header>

            <main class="flex-1 p-6 overflow-y-auto space-y-4">
                <div class="flex justify-start">
                    <div class="bg-white p-3 rounded-2xl rounded-tl-none shadow-sm max-w-md text-sm">
                        Chào shop, mình muốn hỏi về chương trình thu cũ đổi mới cho iPhone 15 Pro Max.
                    </div>
                </div>
                <div class="flex justify-end">
                    <div class="bg-[#ffbc05] p-3 rounded-2xl rounded-tr-none shadow-sm max-w-md text-sm font-medium">
                        Dạ chào anh Minh! Hiện tại bên em đang trợ giá lên đến 2 triệu đồng khi anh lên đời iPhone 15 series ạ. Anh đang dùng dòng máy nào thế ạ?
                    </div>
                </div>
            </main>

            <footer class="p-4 bg-white border-t flex items-center space-x-4">
                <button class="text-gray-400 hover:text-[#ffbc05]"><i class="fas fa-plus-circle text-xl"></i></button>
                <input type="text" placeholder="Nhập câu trả lời cho khách hàng..." class="flex-1 p-3 bg-gray-100 border-none rounded-2xl focus:ring-2 focus:ring-yellow-400 outline-none text-sm">
                <button class="bg-[#ffbc05] text-black px-6 py-2 rounded-xl font-black hover:bg-black hover:text-[#ffbc05] transition shadow-md">GỬI</button>
            </footer>
        </div>
    </div>
</body>
</html>