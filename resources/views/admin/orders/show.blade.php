@extends('admin.layout')

@section('breadcrumb', 'Order Details')

@section('content')
@php
    $paymentMethods = [
        5 => 'Cash on delivery',
        6 => 'CliQ',
    ];
    $methodName = $paymentMethods[$order->order_method] ?? 'Cash on delivery';

    $statusMap = [
        1 => 'processing',
        2 => 'shipped',
        3 => 'delivered',
    ];
    $shippingStatus = $statusMap[$order->status] ?? 'processing';
    
    $shippingColors = [
        'pending' => 'bg-yellow-50 text-yellow-600 border-yellow-100',
        'processing' => 'bg-blue-50 text-blue-600 border-blue-100',
        'shipped' => 'bg-purple-50 text-purple-600 border-purple-100',
        'delivered' => 'bg-green-50 text-green-600 border-green-100',
        'cancelled' => 'bg-red-50 text-red-600 border-red-100',
    ];
    $sc = $shippingColors[$shippingStatus] ?? 'bg-gray-50 text-gray-600';

    $subtotal = 0;
    $shippingTotal = 0;
    foreach ($order->ordered_products as $item) {
        $subtotal += $item->selling * $item->quantity;
        $shippingTotal += $item->shipping_price;
    }

    $customerName  = $order->user->name ?? $order->address->name ?? 'Guest';
    $customerEmail = $order->user->email ?? $order->address->email ?? 'N/A';
    $customerPhone = $order->address->phone ?? 'N/A';
    $addressLine   = trim(($order->address->address_1 ?? '') . ' ' . ($order->address->address_2 ?? ''));
    $cityLine      = trim($order->address->city ?? '');
@endphp

<style>
    @media print {
        body * { visibility: hidden; }
        #printable, #printable * { visibility: visible; }
        #printable { position: fixed; top: 0; left: 0; width: 100%; }
        .no-print { display: none !important; }
    }
</style>

<div class="no-print mb-6 flex items-center justify-between">
    <a href="{{ route('portal.orders') }}" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-[#154992] font-bold transition-colors uppercase tracking-widest">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
        Back to Orders
    </a>
    <div class="flex items-center gap-4">
        <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Order Status:</span>
        <span class="px-3 py-1 rounded-full border text-[10px] font-black uppercase {{ $sc }}">
            {{ $shippingStatus }}
        </span>
    </div>
</div>

<div id="printable" class="space-y-6">
    
    <!-- HEADER & STATUS BAR -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 lg:p-8">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div>
                <h1 class="text-2xl font-black text-gray-900 tracking-tight">Order #{{ $order->order }}</h1>
                <p class="text-xs text-gray-400 font-bold uppercase tracking-widest mt-1">Placed on {{ $order->created_at->format('M d, Y \a\t h:i A') }}</p>
            </div>
            
            <div class="no-print flex flex-wrap items-center gap-3">
                <form action="{{ route('portal.orders.update', $order->id) }}" method="POST" class="flex items-center gap-2">
                    @csrf
                    <select name="status" class="px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-bold text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                        <option value="1" {{ $order->status == 1 ? 'selected' : '' }}>Processing</option>
                        <option value="2" {{ $order->status == 2 ? 'selected' : '' }}>Shipped</option>
                        <option value="3" {{ $order->status == 3 ? 'selected' : '' }}>Delivered</option>
                    </select>
                    <button type="submit" class="px-5 py-2 bg-[#154992] hover:bg-[#1a5bb6] text-white text-xs font-black uppercase tracking-widest rounded-xl transition-all shadow-lg shadow-blue-500/20">
                        Update Status
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- INFO GRID -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Customer Card -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center text-[#154992]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                </div>
                <h3 class="text-sm font-black uppercase tracking-widest text-gray-900">Customer</h3>
            </div>
            <div class="space-y-4">
                <div>
                    <p class="text-[10px] text-gray-400 font-black uppercase mb-1">Full Name</p>
                    <p class="text-sm font-bold text-gray-800">{{ $customerName }}</p>
                </div>
                <div>
                    <p class="text-[10px] text-gray-400 font-black uppercase mb-1">Email Address</p>
                    <p class="text-sm font-bold text-blue-600">{{ $customerEmail }}</p>
                </div>
                <div>
                    <p class="text-[10px] text-gray-400 font-black uppercase mb-1">Phone Number</p>
                    <p class="text-sm font-bold text-gray-800">{{ $customerPhone }}</p>
                </div>
            </div>
        </div>

        <!-- Address Card -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 bg-orange-50 rounded-xl flex items-center justify-center text-orange-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                </div>
                <h3 class="text-sm font-black uppercase tracking-widest text-gray-900">Delivery Address</h3>
            </div>
            <div class="space-y-4 text-sm font-bold text-gray-800">
                @if($addressLine) <p>{{ $addressLine }}</p> @endif
                @if($cityLine) <p>{{ $cityLine }}</p> @endif
                @if(!$addressLine && !$cityLine) <p class="text-gray-400 italic">No address provided</p> @endif
            </div>
        </div>

        <!-- Payment Card -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 bg-green-50 rounded-xl flex items-center justify-center text-green-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                </div>
                <h3 class="text-sm font-black uppercase tracking-widest text-gray-900">Payment Status</h3>
            </div>
            <div class="space-y-4">
                <div>
                    <p class="text-[10px] text-gray-400 font-black uppercase mb-1">Method</p>
                    <p class="text-sm font-bold text-gray-800">{{ $methodName }}</p>
                </div>
                <div>
                    <p class="text-[10px] text-gray-400 font-black uppercase mb-1">Status</p>
                    <div class="no-print">
                        <form action="{{ route('portal.orders.payment_status', $order->id) }}" method="POST">
                            @csrf
                            <select name="payment_done" onchange="this.form.submit()" class="mt-1 block w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-bold text-gray-700">
                                <option value="1" {{ $order->payment_done ? 'selected' : '' }}>Paid / Cash Received</option>
                                <option value="0" {{ !$order->payment_done ? 'selected' : '' }}>Unpaid / Pending</option>
                            </select>
                        </form>
                    </div>
                    <div class="hidden print:block text-sm font-bold text-gray-800">
                        {{ $order->payment_done ? 'Paid' : 'Unpaid' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- PRODUCTS TABLE -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-8 py-6 border-b border-gray-50 flex items-center justify-between">
            <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest">Ordered Products</h3>
            <span class="bg-gray-100 text-gray-500 text-[10px] font-black px-2 py-0.5 rounded-full uppercase">{{ count($order->ordered_products) }} Items</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-[10px] font-black text-gray-400 uppercase tracking-widest">
                    <tr>
                        <th class="px-8 py-4">Product Info</th>
                        <th class="px-8 py-4">Ship To</th>
                        <th class="px-8 py-4 text-center">Qty</th>
                        <th class="px-8 py-4 text-right">Unit Price</th>
                        <th class="px-8 py-4 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($order->ordered_products as $item)
                        @php
                            $shipName = (int)$item->shipping_type === 1 ? ($order->address->address_1 ?? 'Location') : ($item->shipping_place->name ?? 'Pickup');
                        @endphp
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-8 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl border border-gray-100 bg-gray-50 flex items-center justify-center overflow-hidden shrink-0">
                                        @if($item->product && $item->product->image)
                                            <img src="{{ asset('uploads/' . $item->product->image) }}" class="w-full h-full object-contain">
                                        @else
                                            <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="font-bold text-gray-900">{{ $item->product->title ?? 'Product deleted' }}</div>
                                        <div class="text-[10px] text-gray-400 uppercase font-black tracking-tighter">SKU: {{ $item->product->sku ?? 'N/A' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-4 text-gray-500 font-semibold">{{ $shipName }}</td>
                            <td class="px-8 py-4 text-center font-black text-gray-900">{{ $item->quantity }}</td>
                            <td class="px-8 py-4 text-right font-bold text-gray-900">{{ number_format($item->selling, 2) }} JOD</td>
                            <td class="px-8 py-4 text-right font-black text-[#154992]">{{ number_format($item->selling * $item->quantity, 2) }} JOD</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- SUMMARY SECTION -->
    <div class="flex flex-col lg:flex-row justify-between items-start gap-8">
        <div class="bg-gray-50 rounded-2xl p-6 flex-grow max-w-md border border-gray-100">
            <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-4">Internal Notes</h4>
            <p class="text-xs text-gray-600 font-medium leading-relaxed">This order is placed via {{ $methodName }}. Please ensure delivery address is verified before shipping.</p>
        </div>
        
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 w-full lg:w-96 space-y-4">
            <div class="flex justify-between text-sm text-gray-500 font-bold">
                <span>Subtotal</span>
                <span class="text-gray-900">{{ number_format($subtotal, 2) }} JOD</span>
            </div>
            <div class="flex justify-between text-sm text-gray-500 font-bold">
                <span>Shipping Cost</span>
                <span class="text-gray-900">{{ number_format($shippingTotal, 2) }} JOD</span>
            </div>
            <div class="pt-4 border-t border-gray-100 flex justify-between">
                <span class="text-sm font-black text-gray-900 uppercase tracking-widest">Grand Total</span>
                <span class="text-xl font-black text-[#154992]">{{ number_format($order->total_amount, 2) }} JOD</span>
            </div>
            
            <div class="no-print pt-4">
                <button onclick="window.print()" class="w-full flex items-center justify-center gap-3 px-6 py-3 border border-gray-200 rounded-2xl text-xs font-black text-gray-600 uppercase tracking-widest hover:bg-gray-50 hover:border-gray-300 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                    Print Invoice
                </button>
            </div>
        </div>
    </div>

</div>
@endsection
