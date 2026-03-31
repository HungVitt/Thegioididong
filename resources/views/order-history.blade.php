@extends('layouts.client')

@section('content')
<div class="container mx-auto px-4 py-10 text-left">
    <h1 class="text-2xl font-black mb-6 uppercase">Lịch sử mua hàng</h1>
    @forelse($orders as $order)
        <div class="bg-white p-6 rounded-xl shadow-sm border mb-4">
            <div class="flex justify-between border-b pb-2 mb-4">
                <span class="font-bold text-blue-600">{{ $order->order_code }}</span>
                <span class="text-gray-400 text-sm">{{ $order->created_at }}</span>
            </div>
            @foreach($order->details as $detail)
                <div class="flex justify-between mb-2">
                    <span>{{ $detail->product->name }} (x{{ $detail->quantity }})</span>
                    <span class="font-bold">{{ number_format($detail->price) }}₫</span>
                </div>
            @endforeach
            <div class="border-t pt-2 text-right">
                <span class="text-red-600 font-black text-xl">Tổng: {{ number_format($order->totalAmount) }}₫</span>
            </div>
        </div>
    @empty
        <p>Hùng chưa có đơn hàng nào.</p>
    @endforelse
</div>
@endsection