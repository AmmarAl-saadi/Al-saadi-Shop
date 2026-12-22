@extends('admin.layout')

@section('breadcrumb', 'Edit Site Feature')

@section('content')
<style>
    .ck-editor__editable {
        min-height: 150px;
    }
</style>

    <div class="flex items-center justify-between mb-10">
        <div>
            <h2 class="text-3xl font-black text-gray-900 leading-none uppercase italic font-mono">Edit Site Feature</h2>
            <p class="text-gray-400 font-medium mt-2 text-sm">Update text details, image/icon, and set target URL link.</p>
        </div>
        <a href="{{ route('portal.site_features') }}" class="px-6 py-3 bg-gray-100 text-gray-600 text-xs font-black uppercase tracking-widest rounded-xl hover:bg-gray-200 transition-all flex items-center gap-2">
            Cancel
        </a>
    </div>

    @if(session('error'))
        <div class="mb-6 p-4 bg-red-50 border border-red-100 text-red-600 rounded-2xl text-sm font-bold flex items-center gap-3">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l-1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"></path></svg>
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('portal.site_features.update', $feature->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- LEFT COLUMN: MAIN INFO -->
            <div class="lg:col-span-2 space-y-8">
                
                <!-- CONTENT & DETAILS -->
                <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                    <h3 class="text-xs font-black text-gray-900 mb-6 uppercase tracking-widest">Details & Content</h3>
                    <div class="space-y-6">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Feature Text details (Title & Description)</label>
                            <textarea name="detail" id="detail" class="tinymce-editor">{{ old('detail', $feature->detail) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- CLICKABLE LINK -->
                <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                    <h3 class="text-xs font-black text-gray-900 mb-6 uppercase tracking-widest">Clickable Link URL</h3>
                    <div class="space-y-6">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Target Link URL</label>
                            <input type="text" name="url" value="{{ old('url', $feature->url) }}" placeholder="e.g. /all/computer-systems, https://instagram.com/my-store, etc." class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                            <p class="text-[10px] text-gray-400 font-medium mt-2 leading-relaxed">
                                Enter a relative link (like <code class="bg-gray-100 px-1 py-0.5 rounded text-gray-800">/all/computer-systems</code>) or an absolute link (like <code class="bg-gray-100 px-1 py-0.5 rounded text-gray-800">https://instagram.com/al_saadi_shop</code>). Leave blank to make it non-clickable.
                            </p>
                        </div>
                    </div>
                </div>

            </div>

            <!-- RIGHT COLUMN: IMAGE & ACTION -->
            <div class="space-y-8">
                
                <!-- SAVE BOX -->
                <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm space-y-4">
                    <button type="submit" class="w-full py-4 bg-[#66001F] text-white text-xs font-black uppercase tracking-widest rounded-xl hover:bg-blue-700 transition-all shadow-lg shadow-blue-200 flex items-center justify-center gap-2">
                        Save Changes
                    </button>
                </div>

                <!-- IMAGE BOX -->
                <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                    <h3 class="text-xs font-black text-gray-900 mb-6 uppercase tracking-widest">Feature Icon / Image</h3>
                    <div class="flex flex-col items-center">
                        <div id="upload_ui" class="w-full aspect-square bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200 flex flex-col items-center justify-center gap-3 cursor-pointer hover:bg-gray-100 transition-all overflow-hidden relative" onclick="document.getElementById('feature_image').click()">
                            <img id="preview" src="{{ $feature->image ? asset('uploads/' . $feature->image) : '' }}" class="absolute inset-0 w-full h-full object-contain {{ $feature->image ? '' : 'hidden' }}">
                            <svg class="w-8 h-8 text-gray-300 {{ $feature->image ? 'hidden' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                            <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest {{ $feature->image ? 'hidden' : '' }}">Click to change</span>
                        </div>
                        <input type="file" id="feature_image" name="image" class="hidden" onchange="previewImage(this)">
                        <p class="text-[10px] text-gray-400 font-medium mt-4 text-center">Use a high-quality icon image (preferably SVG, PNG or WebP with transparent background).</p>
                    </div>
                </div>

            </div>

        </div>
    </form>

    <script src="https://cdn.ckeditor.com/ckeditor5/36.0.1/classic/ckeditor.js"></script>
    <script>
        const editors = {};
        document.querySelectorAll('.tinymce-editor').forEach(el => {
            ClassicEditor
                .create(el, {
                    toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', '|', 'undo', 'redo']
                })
                .then(editor => {
                    editors[el.id] = editor;
                })
                .catch(error => {
                    console.error(error);
                });
        });

        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('preview').src = e.target.result;
                    document.getElementById('preview').classList.remove('hidden');
                    document.getElementById('upload_ui').querySelector('svg')?.classList.add('hidden');
                    document.getElementById('upload_ui').querySelector('span')?.classList.add('hidden');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endsection
