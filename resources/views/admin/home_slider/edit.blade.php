@extends('admin.layout')

@section('breadcrumb', 'Edit Home Slider')

@section('content')
    
    <div class="max-w-4xl">
        <div class="mb-10">
            <h2 class="text-3xl font-black text-gray-900 leading-none uppercase">Edit Home Slider</h2>
            <p class="text-gray-400 font-medium mt-2 text-sm">Modify the details of your hero image.</p>
        </div>

        <form action="{{ route('portal.home_slider.update', $slider->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            
            <div class="bg-white rounded-3xl border border-gray-100 p-8 shadow-sm space-y-6">
                <!-- Title -->
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Slider Title</label>
                    <input type="text" name="title" required value="{{ old('title', $slider->title) }}" 
                           class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none font-semibold text-sm transition-all"
                           placeholder="e.g. Summer Gaming Sale">
                </div>

                <!-- URL -->
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Target URL (Optional)</label>
                    <input type="text" name="url" value="{{ old('url', $slider->url) }}" 
                           class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none font-semibold text-sm transition-all"
                           placeholder="e.g. /all/gaming">
                </div>

                <!-- Type Selection -->
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Position / Type</label>
                    <select name="type" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none font-semibold text-sm transition-all">
                        <option value="1" {{ $slider->type == 1 ? 'selected' : '' }}>Main Hero Slider (Large Center)</option>
                        <option value="2" {{ $slider->type == 2 ? 'selected' : '' }}>Right Top Banner (Small)</option>
                        <option value="3" {{ $slider->type == 3 ? 'selected' : '' }}>Right Bottom Banner (Small)</option>
                    </select>
                </div>

                <!-- Image Upload -->
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Current Hero Image</label>
                    <div class="mb-4 rounded-2xl overflow-hidden border border-gray-100 w-64 aspect-video">
                        <img src="/uploads/{{ $slider->image }}" class="w-full h-full object-cover">
                    </div>

                    <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Change Image (Leave blank to keep current)</label>
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-100 border-dashed rounded-2xl hover:border-blue-400 transition-colors cursor-pointer group relative">
                        <div class="space-y-1 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-300 group-hover:text-blue-500 transition-colors" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <div class="flex text-sm text-gray-600">
                                <span class="relative cursor-pointer rounded-md font-black text-blue-600 hover:text-blue-500">Upload a new file</span>
                                <p class="pl-1">or drag and drop</p>
                            </div>
                            <p class="text-xs text-gray-400 font-medium uppercase tracking-tighter">PNG, JPG, WEBP up to 5MB</p>
                        </div>
                        <input type="file" name="image" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                    </div>
                </div>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="px-10 py-4 bg-[#154992] text-white text-xs font-black uppercase tracking-widest rounded-xl hover:bg-blue-700 transition-all shadow-lg shadow-blue-200">
                    Update Slider
                </button>
                <a href="{{ route('portal.home_slider') }}" class="px-10 py-4 bg-white border border-gray-200 text-gray-400 text-xs font-black uppercase tracking-widest rounded-xl hover:bg-gray-50 transition-all text-center">
                    Cancel
                </a>
            </div>
        </form>
    </div>

@endsection
