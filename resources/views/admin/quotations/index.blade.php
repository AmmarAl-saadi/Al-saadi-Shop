@extends('admin.layout')

@section('breadcrumb', 'Price Quotations')

@section('content')

<div class="mb-8 flex items-center justify-between">
    <div>
        <h2 class="text-3xl font-black text-gray-900 leading-none">Price Quotations</h2>
        <p class="text-gray-400 font-medium mt-2">Manage and respond to customer price inquiries.</p>
    </div>
    <div class="flex items-center gap-3">
        <a href="{{ route('portal.quotations.create') }}" class="flex items-center gap-2 px-5 py-2.5 bg-green-600 text-white text-sm font-bold rounded-xl hover:bg-green-700 transition-all shadow-md shadow-green-100">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path></svg>
            Create Quotation
        </a>
        <a href="{{ route('portal.quotations.email_settings') }}" class="flex items-center gap-2 px-5 py-2.5 bg-[#154992] text-white text-sm font-bold rounded-xl hover:bg-blue-800 transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37a1.724 1.724 0 002.572-1.065z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
            Email Settings
        </a>
    </div>
</div>

{{-- STATS --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <a href="{{ route('portal.quotations') }}" class="bg-white p-5 rounded-2xl border {{ $statusFilter === 'all' ? 'border-[#154992] ring-2 ring-blue-100' : 'border-gray-100' }} shadow-sm hover:shadow-md transition-all">
        <div class="text-3xl font-black text-gray-900">{{ $stats['total'] }}</div>
        <div class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">All Quotations</div>
    </a>
    <a href="{{ route('portal.quotations', ['status' => 'new']) }}" class="bg-white p-5 rounded-2xl border {{ $statusFilter === 'new' ? 'border-orange-400 ring-2 ring-orange-100' : 'border-gray-100' }} shadow-sm hover:shadow-md transition-all">
        <div class="text-3xl font-black text-orange-500">{{ $stats['new'] }}</div>
        <div class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">🔴 New / Unread</div>
    </a>
    <a href="{{ route('portal.quotations', ['status' => 'viewed']) }}" class="bg-white p-5 rounded-2xl border {{ $statusFilter === 'viewed' ? 'border-blue-400 ring-2 ring-blue-100' : 'border-gray-100' }} shadow-sm hover:shadow-md transition-all">
        <div class="text-3xl font-black text-blue-500">{{ $stats['viewed'] }}</div>
        <div class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">👁 Viewed</div>
    </a>
    <a href="{{ route('portal.quotations', ['status' => 'replied']) }}" class="bg-white p-5 rounded-2xl border {{ $statusFilter === 'replied' ? 'border-green-400 ring-2 ring-green-100' : 'border-gray-100' }} shadow-sm hover:shadow-md transition-all">
        <div class="text-3xl font-black text-green-500">{{ $stats['replied'] }}</div>
        <div class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">✅ Replied</div>
    </a>
</div>

{{-- SEARCH + FILTERS --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm mb-6 p-5">
    <form method="GET" action="{{ route('portal.quotations') }}" class="flex flex-wrap gap-3 items-center">
        <input type="hidden" name="status" value="{{ $statusFilter }}">
        <div class="relative flex-grow min-w-[240px]">
            <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by name, email, product..." class="w-full pl-10 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-200 focus:border-[#154992] transition-all">
        </div>
        <button type="submit" class="px-5 py-2.5 bg-[#154992] text-white text-sm font-bold rounded-xl hover:bg-blue-800 transition-all">Search</button>
        @if(request('q'))
            <a href="{{ route('portal.quotations', ['status' => $statusFilter]) }}" class="px-5 py-2.5 bg-gray-100 text-gray-600 text-sm font-bold rounded-xl hover:bg-gray-200 transition-all">Clear</a>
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

{{-- TABLE --}}
<form id="bulk-form" action="{{ route('portal.quotations.bulk_delete') }}" method="POST">
    @csrf
    @method('DELETE')
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-8 py-5 border-b border-gray-50 flex items-center justify-between">
            <h3 class="text-base font-black text-gray-900 uppercase tracking-wide">Quotation Requests ({{ $quotations->total() }})</h3>
            <button type="button" id="bulk-delete-btn" onclick="bulkDelete()" class="hidden px-4 py-2 bg-red-50 text-red-600 text-xs font-bold rounded-xl hover:bg-red-100 transition-all border border-red-200">
                🗑 Delete Selected
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-[10px] font-black text-gray-400 uppercase tracking-widest">
                    <tr>
                        <th class="px-6 py-4">
                            <input type="checkbox" id="select-all" onchange="toggleAll(this)" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        </th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Customer</th>
                        <th class="px-6 py-4">Product</th>
                        <th class="px-6 py-4">Date</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($quotations as $q)
                    <tr class="hover:bg-gray-50/50 transition-colors {{ $q->viewed == 0 ? 'bg-blue-50/30' : '' }}">
                        <td class="px-6 py-4">
                            <input type="checkbox" name="ids[]" value="{{ $q->id }}" class="row-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500" onchange="updateBulkBtn()">
                        </td>
                        <td class="px-6 py-4">
                            @if($q->viewed == 0)
                                <span class="inline-flex items-center gap-1 text-[10px] font-black uppercase px-2.5 py-1 rounded-full bg-orange-100 text-orange-600">● New</span>
                            @elseif($q->viewed == 2)
                                <span class="inline-flex items-center gap-1 text-[10px] font-black uppercase px-2.5 py-1 rounded-full bg-green-100 text-green-600">✓ Replied</span>
                            @else
                                <span class="inline-flex items-center gap-1 text-[10px] font-black uppercase px-2.5 py-1 rounded-full bg-gray-100 text-gray-500">👁 Viewed</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-sm text-gray-900">{{ $q->name }}</div>
                            <div class="text-xs text-gray-400 mt-0.5">{{ $q->email }}</div>
                            @if($q->company)
                                <div class="text-xs text-gray-400">{{ $q->company }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-semibold text-sm text-gray-700 max-w-[200px] truncate">{{ $q->product_title }}</div>
                            @if($q->product_price)
                                <div class="text-xs text-[#154992] font-bold mt-0.5">{{ $q->product_price }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-xs text-gray-400 font-medium whitespace-nowrap">
                            {{ $q->created_at->format('M d, Y') }}<br>
                            <span class="text-gray-300">{{ $q->created_at->format('h:i A') }}</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('portal.quotations.download_pdf', $q->id) }}" class="p-1.5 bg-green-50 text-green-600 hover:bg-green-100 rounded-lg border border-green-200 transition-all shrink-0" title="Download PDF">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                </a>
                                <a href="{{ route('portal.quotations.show', $q->id) }}" class="px-3 py-1.5 bg-[#154992] text-white text-xs font-bold rounded-lg hover:bg-blue-800 transition-all whitespace-nowrap">
                                    View & Reply
                                </a>
                                <form action="{{ route('portal.quotations.delete', $q->id) }}" method="POST" onsubmit="return confirm('Delete this quotation?')">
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
                        <td colspan="6" class="px-8 py-16 text-center">
                            <div class="text-gray-300 text-6xl mb-4">📭</div>
                            <div class="text-gray-400 font-semibold">No quotation requests found.</div>
                            <div class="text-gray-300 text-sm mt-1">Customers will appear here when they request a price quote.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($quotations->hasPages())
            <div class="px-8 py-5 border-t border-gray-50">
                {{ $quotations->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</form>

<script>
function toggleAll(source) {
    document.querySelectorAll('.row-checkbox').forEach(cb => cb.checked = source.checked);
    updateBulkBtn();
}
function updateBulkBtn() {
    const checked = document.querySelectorAll('.row-checkbox:checked').length;
    const btn = document.getElementById('bulk-delete-btn');
    if (checked > 0) {
        btn.classList.remove('hidden');
        btn.textContent = `🗑 Delete ${checked} Selected`;
    } else {
        btn.classList.add('hidden');
    }
}
function bulkDelete() {
    const checked = document.querySelectorAll('.row-checkbox:checked').length;
    if (confirm(`Delete ${checked} selected quotation(s)? This cannot be undone.`)) {
        document.getElementById('bulk-form').submit();
    }
}
</script>

@endsection
