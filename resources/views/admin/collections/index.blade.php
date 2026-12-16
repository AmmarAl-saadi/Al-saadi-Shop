@extends('admin.layout')
 
@section('breadcrumb', 'Manage Collections')
 
@section('content')
 
    <div class="flex items-center justify-between mb-10">
        <div>
            <h2 class="text-3xl font-black text-gray-900 leading-none uppercase italic">Collections</h2>
            <p class="text-gray-400 font-medium mt-2 text-sm">Organize and highlight lists of products like Top Selling or Recommended.</p>
        </div>
        <div class="flex gap-4">
             <a href="{{ route('portal.collections.create') }}" class="px-6 py-3 bg-[#154992] text-white text-xs font-black uppercase tracking-widest rounded-xl hover:bg-blue-700 transition-all shadow-lg shadow-blue-200 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                Add New Collection
            </a>
        </div>
    </div>
 
    <!-- SEARCH BAR -->
    <div class="mb-6 relative" id="search-container">
        <form action="{{ route('portal.collections') }}" method="GET" class="flex gap-3 max-w-md">
            <div class="relative flex-grow">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <input type="text" name="search" id="search-input" value="{{ request('search') }}" placeholder="Search collections..." autocomplete="off" class="block w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-xl text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#154992]/20 focus:border-[#154992] transition-all bg-white font-medium text-gray-900">
            </div>
            @if(request('search'))
                <a href="{{ route('portal.collections') }}" class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl transition-all flex items-center justify-center">
                    Reset
                </a>
            @endif
            <button type="submit" class="px-6 py-2.5 bg-[#154992] hover:bg-blue-700 text-white text-xs font-bold rounded-xl transition-all shadow-lg shadow-blue-200">
                Search
            </button>
        </form>
    </div>
 
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-100 text-green-600 rounded-2xl text-sm font-bold flex items-center gap-3">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293l-4 4a1 1 0 01-1.414 0l-2-2a1 1 0 111.414-1.414L9 10.586l3.293-3.293a1 1 0 011.414 1.414z"></path></svg>
            {{ session('success') }}
        </div>
    @endif
 
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50/50">
                    <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-50">Collection Name</th>
                    <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-50">Slug</th>
                    <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-50 text-center">Status</th>
                    <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-50 text-center">Products Count</th>
                    <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-50 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($collections as $collection)
                    <tr class="hover:bg-gray-50/30 transition-all group">
                        <td class="px-8 py-5">
                            <span class="text-sm font-black text-gray-900 uppercase tracking-tight">{{ $collection->title }}</span>
                        </td>
                        <td class="px-8 py-5">
                            <span class="text-xs font-medium text-gray-400">{{ $collection->slug }}</span>
                        </td>
                        <td class="px-8 py-5 text-center">
                            @if($collection->status == 1)
                                <span class="px-3 py-1 bg-green-50 text-green-600 text-[9px] font-black uppercase tracking-widest rounded-full border border-green-100">Public</span>
                            @else
                                <span class="px-3 py-1 bg-gray-50 text-gray-400 text-[9px] font-black uppercase tracking-widest rounded-full border border-gray-100">Private</span>
                            @endif
                        </td>
                        <td class="px-8 py-5 text-center">
                            <span class="px-3 py-1 bg-blue-50 text-blue-600 text-xs font-bold rounded-full">{{ $collection->products()->count() }}</span>
                        </td>
                        <td class="px-8 py-5 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('portal.collections.edit', $collection->id) }}" class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all" title="Edit & Manage Products">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                </a>
                                <form action="{{ route('portal.collections.delete', $collection->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this collection? All product relationships will be removed.');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all" title="Delete Collection">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-8 py-20 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <svg class="w-12 h-12 text-gray-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                <p class="text-sm font-bold text-gray-300 uppercase tracking-widest">No collections found</p>
                                <a href="{{ route('portal.collections.create') }}" class="mt-2 text-blue-600 text-xs font-black uppercase tracking-widest hover:underline">Add your first collection</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
 
    <div class="mt-8">
        {{ $collections->withQueryString()->links() }}
    </div>
 
@endsection
