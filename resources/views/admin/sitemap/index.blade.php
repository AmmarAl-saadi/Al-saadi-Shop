@extends('admin.layout')

@section('breadcrumb', 'Manage Sitemap')

@section('content')

    <div class="flex items-center justify-between mb-10">
        <div>
            <h2 class="text-3xl font-black text-gray-900 leading-none uppercase italic">Sitemap Manager</h2>
            <p class="text-gray-400 font-medium mt-2 text-sm">View, edit, and update your site's sitemap.xml directly on the server.</p>
        </div>
        <div>
            <a href="/sitemap.xml" target="_blank" class="flex items-center justify-center gap-2 px-5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs font-bold text-gray-600 hover:bg-gray-100 transition-all">
                <span>View Live sitemap.xml</span>
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-100 text-green-600 rounded-2xl text-sm font-bold flex items-center gap-3">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293l-4 4a1 1 0 01-1.414 0l-2-2a1 1 0 111.414-1.414L9 10.586l3.293-3.293a1 1 0 011.414 1.414z"></path></svg>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 p-4 bg-red-50 border border-red-100 text-red-600 rounded-2xl text-sm font-bold flex items-center gap-3">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Editor Column -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 lg:p-8">
                <form action="{{ route('portal.sitemap.update') }}" method="POST">
                    @csrf
                    
                    <div class="mb-6">
                        <label for="content" class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">sitemap.xml Content</label>
                        <textarea 
                            name="content" 
                            id="content" 
                            rows="25" 
                            class="w-full font-mono text-sm p-5 bg-gray-900 text-green-400 border border-gray-800 rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#66001F]"
                            placeholder="Enter valid XML sitemap content..."
                            required
                        >{{ old('content', $content) }}</textarea>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="px-6 py-3 bg-[#66001F] text-white text-xs font-bold uppercase tracking-widest rounded-xl hover:bg-blue-700 transition-all shadow-md">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Instructions / Help Column -->
        <div class="space-y-6">
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 lg:p-8">
                <h3 class="text-sm font-black text-gray-800 uppercase tracking-widest mb-4">SEO Guidelines</h3>
                <ul class="space-y-4 text-xs font-medium text-gray-500">
                    <li class="flex gap-3">
                        <span class="w-1.5 h-1.5 bg-[#66001F] rounded-full mt-1.5 flex-shrink-0"></span>
                        <span>Ensure the XML is well-formed. Missing tags or unescaped characters (like & instead of &amp;) will break the sitemap parsing for Google.</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="w-1.5 h-1.5 bg-[#66001F] rounded-full mt-1.5 flex-shrink-0"></span>
                        <span>Keep priority values between 0.1 and 1.0 (with 1.0 being the homepage).</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="w-1.5 h-1.5 bg-[#66001F] rounded-full mt-1.5 flex-shrink-0"></span>
                        <span>Avoid listing URLs that redirect or return 404 error codes. Only include canonical indexable pages.</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="w-1.5 h-1.5 bg-[#66001F] rounded-full mt-1.5 flex-shrink-0"></span>
                        <span>Search engines like Google search for this file automatically at your domain root (e.g. <code>/sitemap.xml</code>).</span>
                    </li>
                </ul>
            </div>

            <div class="bg-gray-50 rounded-3xl border border-gray-200/50 p-6 lg:p-8">
                <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Live Path References</h3>
                <p class="text-xs font-medium text-gray-500 leading-relaxed mb-4">
                    Saving this page will automatically write and overwrite both:
                </p>
                <div class="space-y-2 font-mono text-[11px] text-gray-600">
                    <div class="p-2 bg-white rounded border border-gray-200 truncate">al-saadi-shop.example.com/sitemap.xml</div>
                    <div class="p-2 bg-white rounded border border-gray-200 truncate">frontend/public/sitemap.xml</div>
                </div>
            </div>
        </div>

    </div>

@endsection
