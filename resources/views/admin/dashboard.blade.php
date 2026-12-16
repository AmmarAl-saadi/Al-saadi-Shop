@extends('admin.layout')

@section('breadcrumb', 'Dashboard Overview')

@section('content')
    
    <div class="mb-10">
        <h2 class="text-2xl lg:text-3xl font-bold text-gray-900 leading-none">Welcome back, admin!</h2>
        <p class="text-gray-400 font-medium mt-2">Here is what is happening with your store today.</p>
    </div>

    <!-- STATS GRID -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
        
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                </div>
                <div class="text-[10px] font-black text-green-500 bg-green-50 px-2 py-1 rounded uppercase tracking-widest">+12%</div>
            </div>
            <div class="text-3xl font-black text-gray-900">{{ $stats['total_products'] }}</div>
            <div class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">Total Products</div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center text-purple-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                </div>
                <div class="text-[10px] font-black text-gray-400 bg-gray-50 px-2 py-1 rounded uppercase tracking-widest">Active</div>
            </div>
            <div class="text-3xl font-black text-gray-900">{{ $stats['total_categories'] }}</div>
            <div class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">Total Categories</div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-orange-50 rounded-xl flex items-center justify-center text-orange-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                </div>
                <div class="text-[10px] font-black text-orange-500 bg-orange-50 px-2 py-1 rounded uppercase tracking-widest">Pending</div>
            </div>
            <div class="text-3xl font-black text-gray-900">{{ $stats['total_orders'] }}</div>
            <div class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">Total Orders</div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center text-green-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                </div>
                <div class="text-[10px] font-black text-green-500 bg-green-50 px-2 py-1 rounded uppercase tracking-widest">Verified</div>
            </div>
            <div class="text-3xl font-black text-gray-900">{{ $stats['total_users'] }}</div>
            <div class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">Total Customers</div>
        </div>

    </div>

    {{-- QUOTATIONS ALERT BANNER --}}
    @if($stats['new_quotations'] > 0)
    <a href="{{ route('portal.quotations', ['status' => 'new']) }}" class="flex items-center gap-4 bg-orange-50 border border-orange-200 rounded-2xl px-6 py-4 mb-8 hover:bg-orange-100 transition-all group">
        <div class="w-10 h-10 bg-orange-500 rounded-xl flex items-center justify-center text-white font-black text-lg shrink-0">
            {{ $stats['new_quotations'] }}
        </div>
        <div class="flex-grow">
            <div class="font-black text-orange-700">New Price Quotation Request{{ $stats['new_quotations'] > 1 ? 's' : '' }}!</div>
            <div class="text-xs text-orange-500 mt-0.5">Click to view and reply to {{ $stats['new_quotations'] }} pending request{{ $stats['new_quotations'] > 1 ? 's' : '' }} from customers.</div>
        </div>
        <svg class="w-5 h-5 text-orange-400 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
    </a>
    @endif

    <!-- SECOND ROW: RECENT ORDERS -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-8 py-6 border-b border-gray-50 flex items-center justify-between">
            <h3 class="text-lg font-bold text-gray-900">Recent orders</h3>
            <a href="#" class="text-xs font-bold text-blue-600 hover:underline">View all orders →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-[11px] font-bold text-gray-400">
                    <tr>
                        <th class="px-8 py-4">Order ID</th>
                        <th class="px-8 py-4">Customer</th>
                        <th class="px-8 py-4">Date</th>
                        <th class="px-8 py-4">Status</th>
                        <th class="px-8 py-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($stats['recent_orders'] as $order)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-8 py-5 text-sm font-bold text-gray-900">#{{ $order->id }}</td>
                        <td class="px-8 py-5 text-sm font-semibold text-gray-600">{{ $order->user->name ?? 'Guest' }}</td>
                        <td class="px-8 py-5 text-xs font-medium text-gray-400">{{ $order->created_at->format('M d, Y') }}</td>
                        <td class="px-8 py-5">
                            <span class="text-[10px] font-black uppercase px-2 py-1 rounded bg-blue-50 text-blue-600">In Progress</span>
                        </td>
                        <td class="px-8 py-5 text-right">
                            <button class="text-gray-400 hover:text-gray-900 transition-colors">
                                <svg class="w-5 h-5 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M5 12h.01M12 12h.01M19 12h.01M6 12a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-10 text-center text-gray-400 font-medium">No orders found yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
