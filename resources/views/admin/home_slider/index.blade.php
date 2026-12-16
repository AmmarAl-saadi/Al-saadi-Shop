@extends('admin.layout')

@section('breadcrumb', 'Home Hero Sliders')

@section('content')
    
    <div class="flex items-center justify-between mb-10">
        <div>
            <h2 class="text-3xl font-black text-gray-900 leading-none uppercase">Home Sliders</h2>
            <p class="text-gray-400 font-medium mt-2 text-sm">Manage the main hero images at the top of your website.</p>
        </div>
        <a href="{{ route('portal.home_slider.create') }}" class="px-6 py-3 bg-[#154992] text-white text-xs font-black uppercase tracking-widest rounded-xl hover:bg-blue-700 transition-all shadow-lg shadow-blue-200 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 6v6m0 0v6m0-6h6m-6 0H6" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path></svg>
            Add New Slider
        </a>
    </div>

    @if($sliders->isEmpty())
    <div class="bg-white rounded-3xl border border-dashed border-gray-300 p-20 text-center">
        <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 00-2 2z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
        </div>
        <h3 class="text-lg font-bold text-gray-900 uppercase">No Sliders Found</h3>
        <p class="text-gray-400 text-sm mt-2">Start by adding your first hero image for the homepage.</p>
        <a href="{{ route('portal.home_slider.create') }}" class="mt-6 inline-block text-blue-600 font-bold uppercase text-xs tracking-widest hover:underline">Click here to add</a>
    </div>
    @else
    <!-- SLIDER GRID -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($sliders as $slider)
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden group">
            <div class="aspect-video bg-gray-50 relative overflow-hidden">
                <img src="/uploads/{{ $slider->image }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">

            </div>
            <div class="p-6">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-sm font-bold text-gray-900 uppercase truncate">{{ $slider->title }}</h3>
                    <span class="text-[10px] font-black text-blue-600 bg-blue-50 px-2 py-0.5 rounded uppercase tracking-widest">Type {{ $slider->type }}</span>
                </div>
                <p class="text-[10px] font-mono text-gray-400 truncate mb-4">{{ $slider->url }}</p>
                
                <div class="grid grid-cols-2 gap-3 pt-5 mt-2 border-t border-gray-100">
                    <a href="{{ route('portal.home_slider.edit', $slider->id) }}" class="flex items-center justify-center px-4 py-3 bg-gray-100 text-gray-700 text-[11px] font-black uppercase tracking-wider rounded-xl hover:bg-blue-600 hover:text-white transition-all">
                        Edit
                    </a>
                    <form action="{{ route('portal.home_slider.delete', $slider->id) }}" method="POST" class="m-0 p-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Delete this slider?')" class="w-full flex items-center justify-center px-4 py-3 bg-red-50 text-red-600 text-[11px] font-black uppercase tracking-wider rounded-xl hover:bg-red-600 hover:text-white transition-all cursor-pointer border-none outline-none">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-10">
        {{ $sliders->links() }}
    </div>
    @endif

@endsection
