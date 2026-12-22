@extends('admin.layout')

@section('breadcrumb', 'Edit Banner')

@section('content')
    
    <div class="flex items-center justify-between mb-10">
        <div>
            <h2 class="text-3xl font-black text-gray-900 leading-none uppercase">Edit Banner</h2>
            <p class="text-gray-400 font-medium mt-2 text-sm">Update the promotional graphic for your homepage.</p>
        </div>
        <a href="{{ route('portal.banners') }}" class="px-6 py-3 bg-gray-100 text-gray-600 text-xs font-black uppercase tracking-widest rounded-xl hover:bg-gray-200 transition-all flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
            Back to Banners
        </a>
    </div>

    <div class="max-w-4xl">
        <form action="{{ route('portal.banners.update', $banner->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            
            <!-- CURRENT PREVIEW -->
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                    
                    <!-- LEFT: UPLOAD -->
                    <div class="space-y-6">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Banner Title</label>
                            <input type="text" name="title" value="{{ $banner->title }}" required class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 font-bold text-gray-900 placeholder-gray-300 transition-all">
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Target URL</label>
                            <input type="text" name="url" value="{{ $banner->url }}" placeholder="/all/gaming" class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 font-bold text-gray-900 placeholder-gray-300 transition-all">
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Upload New Image (Optional)</label>
                            <div class="relative group">
                                <input type="file" name="image" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                                <div class="w-full px-6 py-8 bg-blue-50 border-2 border-dashed border-blue-200 rounded-3xl flex flex-col items-center justify-center group-hover:bg-blue-100 transition-all">
                                    <svg class="w-8 h-8 text-blue-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                    <span class="text-xs font-black text-blue-600 uppercase tracking-widest">Click to Upload</span>
                                </div>
                            </div>
                            <p class="text-[10px] text-gray-400 mt-3 font-medium">Recommended size: 1600x800 for sliders, 1000x500 for cards.</p>
                        </div>
                    </div>

                    <!-- RIGHT: CURRENT VIEW -->
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Current Banner Image</label>
                        <div class="aspect-video bg-gray-50 rounded-2xl overflow-hidden border border-gray-100 shadow-inner">
                            <img src="/uploads/{{ $banner->image }}" class="w-full h-full object-cover">
                        </div>
                    </div>

                </div>
            </div>

            <!-- SAVE BUTTON -->
            <div class="flex justify-end">
                <button type="submit" class="px-10 py-4 bg-[#66001F] text-white text-sm font-black uppercase tracking-widest rounded-2xl hover:bg-blue-700 transition-all shadow-xl shadow-blue-200 flex items-center gap-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                    Update Banner
                </button>
            </div>

        </form>
    </div>

@endsection
