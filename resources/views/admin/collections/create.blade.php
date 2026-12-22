@extends('admin.layout')

@section('breadcrumb', 'Add New Collection')

@section('content')

    <div class="flex items-center justify-between mb-10">
        <div>
            <h2 class="text-3xl font-black text-gray-900 leading-none uppercase italic">New Collection</h2>
            <p class="text-gray-400 font-medium mt-2 text-sm">Create a new product collection to highlight on the homepage or landing pages.</p>
        </div>
        <a href="{{ route('portal.collections') }}" class="px-6 py-3 bg-gray-100 text-gray-600 text-xs font-black uppercase tracking-widest rounded-xl hover:bg-gray-200 transition-all flex items-center gap-2">
            Cancel
        </a>
    </div>

    @if($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-100 text-red-600 rounded-2xl text-sm font-bold">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('portal.collections.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- LEFT COLUMN: MAIN INFO -->
            <div class="lg:col-span-2 space-y-8">
                
                <!-- BASIC INFO -->
                <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                    <h3 class="text-xs font-black text-gray-900 mb-6 uppercase tracking-widest">Basic Information</h3>
                    <div class="space-y-6">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Collection Title</label>
                            <input type="text" id="collection_title" name="title" required value="{{ old('title') }}" placeholder="e.g. TOP SELLING, RECOMMENDED FOR YOU" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Slug (URL Path)</label>
                            <input type="text" id="collection_slug" name="slug" value="{{ old('slug') }}" placeholder="top-selling" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                            <span class="text-[9px] text-gray-400 mt-1 block">Leave empty to auto-generate from title.</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- RIGHT COLUMN: STATUS & ACTION -->
            <div class="space-y-8">
                
                <!-- SAVE BOX -->
                <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm space-y-4">
                    <button type="submit" name="save_and_edit" value="1" class="w-full py-4 bg-blue-50 text-blue-600 text-xs font-black uppercase tracking-widest rounded-xl hover:bg-blue-100 transition-all flex items-center justify-center gap-2 border border-blue-100">
                        Save & Add Products
                    </button>
                    <button type="submit" class="w-full py-4 bg-[#66001F] text-white text-xs font-black uppercase tracking-widest rounded-xl hover:bg-blue-700 transition-all shadow-lg shadow-blue-200 flex items-center justify-center gap-2">
                        Save Collection
                    </button>
                </div>

                <!-- RULES BOX -->
                <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                    <h3 class="text-xs font-black text-gray-900 mb-6 uppercase tracking-widest">Visibility</h3>
                    <div class="space-y-6">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Status</label>
                            <select name="status" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                                <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Public</option>
                                <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Private</option>
                            </select>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </form>

    <script>
        // SLUG GENERATOR
        document.getElementById('collection_title').addEventListener('input', function() {
            let title = this.value;
            let slug = title.toLowerCase()
                            .replace(/[^\w\s-]/g, '')
                            .replace(/[\s_-]+/g, '-')
                            .replace(/^-+|-+$/g, '');
            document.getElementById('collection_slug').value = slug;
        });
    </script>

@endsection
