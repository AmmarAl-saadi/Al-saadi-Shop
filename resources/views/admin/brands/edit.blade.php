@extends('admin.layout')

@section('breadcrumb', 'Edit Brand')

@section('content')

    <div class="flex items-center justify-between mb-10">
        <div>
            <h2 class="text-3xl font-black text-gray-900 leading-none uppercase italic">Edit Brand: {{ $brand->title }}</h2>
            <p class="text-gray-400 font-medium mt-2 text-sm">Update the details and logo for this brand.</p>
        </div>
        <a href="{{ route('portal.brands', request()->query()) }}" class="px-6 py-3 bg-gray-100 text-gray-600 text-xs font-black uppercase tracking-widest rounded-xl hover:bg-gray-200 transition-all flex items-center gap-2">
            Cancel
        </a>
    </div>

    <form action="{{ route('portal.brands.update', array_merge(['id' => $brand->id], request()->query())) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- LEFT COLUMN: MAIN INFO -->
            <div class="lg:col-span-2 space-y-8">
                
                <!-- BASIC INFO -->
                <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                    <h3 class="text-xs font-black text-gray-900 mb-6 uppercase tracking-widest">Basic Information</h3>
                    <div class="space-y-6">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Brand Title</label>
                            <input type="text" id="brand_title" name="title" required value="{{ old('title', $brand->title) }}" placeholder="e.g. Dahua, Hikvision" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Slug (URL Path)</label>
                            <input type="text" id="brand_slug" name="slug" required value="{{ old('slug', $brand->slug) }}" placeholder="dahua" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                        </div>
                    </div>
                </div>

            </div>

            <!-- RIGHT COLUMN: IMAGE & ACTION -->
            <div class="space-y-8">
                
                <!-- SAVE BOX -->
                <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm space-y-4">
                    <button type="submit" name="save_and_edit" value="1" class="w-full py-4 bg-blue-50 text-blue-600 text-xs font-black uppercase tracking-widest rounded-xl hover:bg-blue-100 transition-all flex items-center justify-center gap-2 border border-blue-100">
                        Update & Continue
                    </button>
                    <button type="submit" class="w-full py-4 bg-[#66001F] text-white text-xs font-black uppercase tracking-widest rounded-xl hover:bg-blue-700 transition-all shadow-lg shadow-blue-200 flex items-center justify-center gap-2">
                        Save Changes
                    </button>
                </div>

                <!-- RULES BOX -->
                <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                    <h3 class="text-xs font-black text-gray-900 mb-6 uppercase tracking-widest">Visibility & Rules</h3>
                    <div class="space-y-6">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Status</label>
                            <select name="status" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                                <option value="1" {{ $brand->status == 1 ? 'selected' : '' }}>Public</option>
                                <option value="0" {{ $brand->status == 0 ? 'selected' : '' }}>Private</option>
                            </select>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex flex-col">
                                <span class="text-[10px] font-black text-gray-400 uppercase">Featured</span>
                                <span class="text-[8px] text-gray-400 font-medium">Show on homepage brands bar</span>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="featured" value="1" class="sr-only peer" {{ $brand->featured == 1 ? 'checked' : '' }}>
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- IMAGE BOX -->
                <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                    <h3 class="text-xs font-black text-gray-900 mb-6 uppercase tracking-widest">Brand Logo</h3>
                    <div class="flex flex-col items-center">
                        <div id="upload_ui" class="w-full aspect-square bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200 flex flex-col items-center justify-center gap-3 cursor-pointer hover:bg-gray-100 transition-all overflow-hidden relative" onclick="document.getElementById('brand_image').click()">
                            <img id="preview" src="{{ $brand->image ? asset('uploads/' . $brand->image) : '' }}" class="absolute inset-0 w-full h-full object-contain {{ $brand->image ? '' : 'hidden' }}">
                            <svg class="w-8 h-8 text-gray-300 {{ $brand->image ? 'hidden' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                            <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest {{ $brand->image ? 'hidden' : '' }}">Click to change</span>
                        </div>
                        <input type="file" id="brand_image" name="image" class="hidden" onchange="previewImage(this)">
                        <p class="text-[10px] text-gray-400 font-medium mt-4 text-center">Use a high-quality logo with transparent background if possible.</p>
                    </div>
                </div>

            </div>

        </div>
    </form>

    <script>
        // SLUG GENERATOR
        document.getElementById('brand_title').addEventListener('input', function() {
            let title = this.value;
            let slug = title.toLowerCase()
                            .replace(/[^\w\s-]/g, '')
                            .replace(/[\s_-]+/g, '-')
                            .replace(/^-+|-+$/g, '');
            document.getElementById('brand_slug').value = slug;
        });

        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('preview').src = e.target.result;
                    document.getElementById('preview').classList.remove('hidden');
                    document.getElementById('upload_ui').querySelector('svg').classList.add('hidden');
                    document.getElementById('upload_ui').querySelector('span').classList.add('hidden');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>

@endsection
