@extends('admin.layout')

@section('breadcrumb', 'Order Management')

@section('content')

<div class="mb-8 flex items-center justify-between">
    <div>
        <h2 class="text-3xl font-black text-gray-900 leading-none">Order Management</h2>
        <p class="text-gray-400 font-medium mt-2">Track, update, and manage your customer purchases in real-time.</p>
    </div>
</div>

{{-- STATS CARDS --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <a href="{{ route('portal.orders') }}" class="bg-white p-5 rounded-2xl border {{ $statusFilter === 'all' ? 'border-[#66001F] ring-2 ring-blue-100' : 'border-gray-100' }} shadow-sm hover:shadow-md transition-all">
        <div class="text-3xl font-black text-gray-900">{{ $stats['total'] }}</div>
        <div class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">All Orders</div>
    </a>
    <a href="{{ route('portal.orders', ['status' => 'processing']) }}" class="bg-white p-5 rounded-2xl border {{ $statusFilter === 'processing' ? 'border-orange-400 ring-2 ring-orange-100' : 'border-gray-100' }} shadow-sm hover:shadow-md transition-all">
        <div class="text-3xl font-black text-orange-500">{{ $stats['processing'] }}</div>
        <div class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">⏳ Processing</div>
    </a>
    <a href="{{ route('portal.orders', ['status' => 'shipped']) }}" class="bg-white p-5 rounded-2xl border {{ $statusFilter === 'shipped' ? 'border-purple-400 ring-2 ring-purple-100' : 'border-gray-100' }} shadow-sm hover:shadow-md transition-all">
        <div class="text-3xl font-black text-purple-500">{{ $stats['shipped'] }}</div>
        <div class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">📦 Shipped</div>
    </a>
    <a href="{{ route('portal.orders', ['status' => 'delivered']) }}" class="bg-white p-5 rounded-2xl border {{ $statusFilter === 'delivered' ? 'border-green-400 ring-2 ring-green-100' : 'border-gray-100' }} shadow-sm hover:shadow-md transition-all">
        <div class="text-3xl font-black text-green-500">{{ $stats['delivered'] }}</div>
        <div class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">✅ Delivered</div>
    </a>
</div>

{{-- SEARCH & FILTERS --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm mb-6 p-5">
    <form method="GET" action="{{ route('portal.orders') }}" class="flex flex-wrap gap-3 items-center">
        <input type="hidden" name="status" value="{{ $statusFilter }}">
        <div class="relative flex-grow min-w-[240px]">
            <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by Order ID, name, email..." class="w-full pl-10 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-200 focus:border-[#66001F] transition-all">
        </div>
        <button type="submit" class="px-5 py-2.5 bg-[#66001F] text-white text-sm font-bold rounded-xl hover:bg-blue-800 transition-all">Search</button>
        @if(request('q'))
            <a href="{{ route('portal.orders', ['status' => $statusFilter]) }}" class="px-5 py-2.5 bg-gray-100 text-gray-600 text-sm font-bold rounded-xl hover:bg-gray-200 transition-all">Clear</a>
        @endif
    </form>
</div>

{{-- SESSION MESSAGES --}}
@if(session('success'))
    <div class="mb-5 p-4 bg-green-50 border border-green-200 rounded-xl text-green-700 text-sm font-semibold flex items-center gap-3">
        <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"></path></svg>
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="mb-5 p-4 bg-red-50 border border-red-200 rounded-xl text-red-700 text-sm font-semibold flex items-center gap-3">
        <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm-1-9v4a1 1 0 002 0V9a1 1 0 00-2 0zm0-4a1 1 0 112 0 1 1 0 01-2 0z"></path></svg>
        {{ session('error') }}
    </div>
@endif

<!-- Real-time Refresh Bar -->
<div id="refresh-bar" class="hidden mb-6 px-8 py-4 bg-blue-50 border border-blue-100 rounded-2xl flex items-center justify-between animate-pulse">
    <div class="flex items-center gap-3">
        <div class="w-2.5 h-2.5 bg-blue-600 rounded-full"></div>
        <span class="text-xs font-bold text-blue-700 uppercase tracking-wider">New orders received!</span>
    </div>
    <button onclick="window.location.reload()" class="text-[10px] font-black text-blue-600 uppercase tracking-widest hover:underline">Refresh List</button>
</div>

{{-- ORDERS TABLE --}}
<div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="px-8 py-5 border-b border-gray-50 flex items-center justify-between">
        <h3 class="text-base font-black text-gray-900 uppercase tracking-wide">Recent Orders ({{ $orders->total() }})</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-[10px] font-black text-gray-400 uppercase tracking-widest">
                <tr>
                    <th class="px-8 py-4">Order ID</th>
                    <th class="px-8 py-4">Customer</th>
                    <th class="px-8 py-4">Amount</th>
                    <th class="px-8 py-4">Date & Time</th>
                    <th class="px-8 py-4">Delivery</th>
                    <th class="px-8 py-4">Payment</th>
                    <th class="px-8 py-4 text-right">Action</th>
                </tr>
            </thead>
            <tbody id="orders-table-body" class="divide-y divide-gray-50">
                @forelse($orders as $order)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-8 py-5 text-sm font-bold text-gray-900">#{{ $order->order }}</td>
                    <td class="px-8 py-5 text-sm font-semibold text-gray-600">
                        <div class="font-bold text-gray-900">{{ $order->user->name ?? $order->guest_user->name ?? 'Guest' }}</div>
                        <div class="text-[10px] text-gray-400 truncate w-32 mt-0.5">{{ $order->user->email ?? $order->guest_user->email ?? 'No email' }}</div>
                    </td>
                    <td class="px-8 py-5 text-sm font-bold text-gray-900">{{ number_format($order->total_amount, 2) }} JOD</td>
                    <td class="px-8 py-5 text-xs text-gray-400 font-medium">
                        <div class="font-bold text-gray-700">{{ $order->created_at->format('M d, Y') }}</div>
                        <div class="text-gray-400 mt-0.5">{{ $order->created_at->format('h:i A') }}</div>
                    </td>
                    <td class="px-8 py-5">
                        @php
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
                        @endphp
                        <span class="text-[10px] font-black uppercase px-2.5 py-1 rounded border {{ $sc }}">
                            {{ $shippingStatus }}
                        </span>
                    </td>
                    <td class="px-8 py-5">
                        @if($order->payment_done)
                            <span class="text-[10px] font-black uppercase px-2.5 py-1 rounded border bg-green-50 text-green-600 border-green-100">Paid / Cash</span>
                        @else
                            <span class="text-[10px] font-black uppercase px-2.5 py-1 rounded border bg-orange-50 text-orange-600 border-orange-100">Unpaid / Pending</span>
                        @endif
                    </td>
                    <td class="px-8 py-5 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('portal.orders.show', $order->id) }}" class="px-3 py-1.5 bg-[#66001F] text-white text-xs font-bold rounded-lg hover:bg-blue-800 transition-all inline-flex items-center gap-1.5 group">
                                View Details
                            </a>
                            <form action="{{ route('portal.orders.delete', $order->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this order? This action cannot be undone.')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 bg-red-50 text-red-500 text-xs font-bold rounded-lg hover:bg-red-100 transition-all border border-red-200">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-8 py-16 text-center">
                        <div class="text-gray-300 text-6xl mb-4">📭</div>
                        <div class="text-gray-400 font-semibold">No orders found.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($orders->hasPages())
        <div class="px-8 py-5 border-t border-gray-50">
            {{ $orders->appends(request()->query())->links() }}
        </div>
    @endif
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (window.AdminEcho) {
            window.AdminEcho.channel('admin-notifications')
                .listen('.new-order', (e) => {
                    const order = e.order;
                    const tableBody = document.getElementById('orders-table-body');
                    
                    if (!tableBody) return;

                    // Remove empty message if it exists
                    if (tableBody.innerText.includes('No orders found')) {
                        tableBody.innerHTML = '';
                    }

                    // Create the new row
                    const newRow = document.createElement('tr');
                    newRow.className = 'bg-blue-50/30 hover:bg-gray-50/50 transition-colors border-l-4 border-blue-500 animate-pulse';
                    
                    // Formatted date/time
                    const now = new Date();
                    const dateStr = now.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
                    const timeStr = now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', hour12: true });

                    newRow.innerHTML = `
                        <td class="px-8 py-5 text-sm font-bold text-gray-900">#${order.order}</td>
                        <td class="px-8 py-5 text-sm font-semibold text-gray-600">
                            <div class="font-bold text-gray-900">New Customer</div>
                            <div class="text-[10px] text-gray-400 truncate w-32 mt-0.5">Just placed an order</div>
                        </td>
                        <td class="px-8 py-5 text-sm font-bold text-gray-900">${parseFloat(order.total_amount).toFixed(2)} JOD</td>
                        <td class="px-8 py-5 text-[11px] font-medium text-gray-500">
                            <div class="font-bold text-gray-700">${dateStr}</div>
                            <div class="text-gray-400 mt-0.5">${timeStr}</div>
                        </td>
                        <td class="px-8 py-5">
                            <span class="text-[10px] font-black uppercase px-2.5 py-1 rounded border bg-blue-50 text-blue-600 border-blue-100">processing</span>
                        </td>
                        <td class="px-8 py-5">
                            <span class="text-[10px] font-black uppercase px-2.5 py-1 rounded border bg-orange-50 text-orange-600 border-orange-100">Unpaid / Pending</span>
                        </td>
                        <td class="px-8 py-5 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="/portal/orders/${order.id}" class="px-3 py-1.5 bg-[#66001F] text-white text-xs font-bold rounded-lg hover:bg-blue-800 transition-all inline-flex items-center gap-1.5 group">
                                    View Details
                                </a>
                                <form action="/portal/orders/delete/${order.id}" method="POST" onsubmit="return confirm('Are you sure you want to delete this order? This action cannot be undone.')" class="inline">
                                    <input type="hidden" name="_token" value="${document.querySelector('meta[name=&quot;csrf-token&quot;]')?.getAttribute('content') || ''}">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="px-3 py-1.5 bg-red-50 text-red-500 text-xs font-bold rounded-lg hover:bg-red-100 transition-all border border-red-200">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    `;
                    
                    // Prepend the new row
                    tableBody.insertBefore(newRow, tableBody.firstChild);

                    // Remove highlighting after 10 seconds
                    setTimeout(() => {
                        newRow.classList.remove('bg-blue-50/30', 'border-l-4', 'border-blue-500', 'animate-pulse');
                    }, 10000);
                });
        }
    });
</script>

@endsection
