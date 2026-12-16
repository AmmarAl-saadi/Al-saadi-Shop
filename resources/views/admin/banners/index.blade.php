@extends('admin.layout')

@section('breadcrumb', 'Promotional Banners')

@section('content')
    
    <div class="flex items-center justify-between mb-10">
        <div>
            <h2 class="text-3xl font-black text-gray-900 leading-none uppercase">Banners</h2>
            <p class="text-gray-400 font-medium mt-2 text-sm">Manage your homepage sliders and promotional graphics.</p>
        </div>
        <a href="{{ route('portal.banners.create') }}" class="px-6 py-3 bg-[#154992] text-white text-xs font-black uppercase tracking-widest rounded-xl hover:bg-blue-700 transition-all shadow-lg shadow-blue-200 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 6v6m0 0v6m0-6h6m-6 0H6" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path></svg>
            Add New Banner
        </a>
    </div>

    <!-- BANNER GRID -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($banners as $banner)
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden group">
            <div class="aspect-video bg-gray-50 relative overflow-hidden">
                <img src="/uploads/{{ $banner->image }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-6">
                    <div class="flex gap-2">
                        <a href="{{ route('portal.banners.edit', $banner->id) }}" class="w-10 h-10 bg-white/20 backdrop-blur-md rounded-lg flex items-center justify-center text-white hover:bg-blue-500 transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                        </a>
                        <form action="{{ route('portal.banners.delete', $banner->id) }}" method="POST" onsubmit="return confirm('Delete this banner?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-10 h-10 bg-white/20 backdrop-blur-md rounded-lg flex items-center justify-center text-white hover:bg-red-500 transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="p-6">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-sm font-bold text-gray-900 uppercase truncate">{{ $banner->title }}</h3>
                    <span class="text-[10px] font-black text-blue-600 bg-blue-50 px-2 py-0.5 rounded uppercase tracking-widest">Type {{ $banner->type }}</span>
                </div>
                <p class="text-[10px] font-mono text-gray-400 truncate">{{ $banner->url }}</p>
            </div>
        </div>
        @endforeach
    </div>

@endsection
