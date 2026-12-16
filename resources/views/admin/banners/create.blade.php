@extends('admin.layout')

@section('breadcrumb', 'Add New Banner')

@section('content')
    
    <div class="flex items-center justify-between mb-10">
        <div>
            <h2 class="text-3xl font-black text-gray-900 leading-none uppercase">Add New Banner</h2>
            <p class="text-gray-400 font-medium mt-2 text-sm">Create a new promotional graphic for your homepage.</p>
        </div>
        <a href="{{ route('portal.banners') }}" class="px-6 py-3 bg-gray-100 text-gray-600 text-xs font-black uppercase tracking-widest rounded-xl hover:bg-gray-200 transition-all flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
            Back to Banners
        </a>
    </div>

    <div class="max-w-4xl">
        <form action="{{ route('portal.banners.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                    
                    <div class="space-y-6">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Banner Title</label>
                            <input type="text" name="title" required placeholder="e.g., GAMING MOUSE" class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 font-bold text-gray-900 placeholder-gray-300 transition-all">
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Target URL</label>
                            <input type="text" name="url" placeholder="/all/gaming" class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 font-bold text-gray-900 placeholder-gray-300 transition-all">
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Banner Type</label>
                            <select name="type" class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 font-bold text-gray-900 transition-all">
                                <option value="1">Main Slider (1600x800)</option>
                                <option value="2">Side Banner (1000x500)</option>
                                <option value="3">Promo Card</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Upload Image</label>
                        <div class="relative group h-full">
                            <input type="file" name="image" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                            <div class="w-full h-[240px] px-6 py-8 bg-blue-50 border-2 border-dashed border-blue-200 rounded-3xl flex flex-col items-center justify-center group-hover:bg-blue-100 transition-all">
                                <svg class="w-12 h-12 text-blue-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                <span class="text-xs font-black text-blue-600 uppercase tracking-widest">Click to Upload Image</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-10 py-4 bg-[#154992] text-white text-sm font-black uppercase tracking-widest rounded-2xl hover:bg-blue-700 transition-all shadow-xl shadow-blue-200 flex items-center gap-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 6v6m0 0v6m0-6h6m-6 0H6" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                    Create Banner
                </button>
            </div>

        </form>
    </div>

@endsection
