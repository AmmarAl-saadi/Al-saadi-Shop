@extends('admin.layout')

@section('breadcrumb', 'Manage Brands')

@section('content')

    <div class="flex items-center justify-between mb-10">
        <div>
            <h2 class="text-3xl font-black text-gray-900 leading-none uppercase italic">Brands</h2>
            <p class="text-gray-400 font-medium mt-2 text-sm">Manage the manufacturers and partners for your inventory.</p>
        </div>
        <div class="flex flex-wrap gap-4">
            <a href="{{ route('portal.instagram_post.create') }}" class="px-6 py-3 bg-white border border-gray-200 text-gray-700 text-xs font-black uppercase tracking-widest rounded-xl hover:bg-gray-50 transition-all flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                Create Instagram Post
            </a>
             <a href="{{ route('portal.brands.create') }}" class="px-6 py-3 bg-[#66001F] text-white text-xs font-black uppercase tracking-widest rounded-xl hover:bg-blue-700 transition-all shadow-lg shadow-blue-200 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                Add New Brand
            </a>
        </div>
    </div>

    <!-- SEARCH BAR -->
    <div class="mb-6 relative" id="search-container">
        <form action="{{ route('portal.brands') }}" method="GET" class="flex gap-3 max-w-md">
            <div class="relative flex-grow">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <input type="text" name="search" id="search-input" value="{{ request('search') }}" placeholder="Search brands..." autocomplete="off" class="block w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-xl text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#66001F]/20 focus:border-[#66001F] transition-all bg-white font-medium text-gray-900">
            </div>
            @if(request('search'))
                <a href="{{ route('portal.brands') }}" class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl transition-all flex items-center justify-center">
                    Reset
                </a>
            @endif
            <button type="submit" class="px-6 py-2.5 bg-[#66001F] hover:bg-blue-700 text-white text-xs font-bold rounded-xl transition-all shadow-lg shadow-blue-200">
                Search
            </button>
        </form>
        
        <!-- Suggestion Dropdown -->
        <div id="suggestion-dropdown" class="absolute left-0 mt-2 w-full max-w-md bg-white rounded-2xl border border-gray-100 shadow-xl overflow-hidden hidden z-50 transition-all duration-200 origin-top transform scale-95 opacity-0">
            <div class="p-2 divide-y divide-gray-50 max-h-80 overflow-y-auto" id="suggestion-results">
                <!-- Autocomplete suggestions go here -->
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('search-input');
        const dropdown = document.getElementById('suggestion-dropdown');
        const resultsContainer = document.getElementById('suggestion-results');
        let debounceTimer;

        searchInput.addEventListener('input', function () {
            clearTimeout(debounceTimer);
            const query = this.value.trim();

            if (query.length < 2) {
                hideDropdown();
                return;
            }

            debounceTimer = setTimeout(() => {
                fetchSuggestions(query);
            }, 300);
        });

        document.addEventListener('click', function (e) {
            if (!document.getElementById('search-container').contains(e.target)) {
                hideDropdown();
            }
        });

        searchInput.addEventListener('focus', function () {
            if (this.value.trim().length >= 2) {
                showDropdown();
            }
        });

        function showDropdown() {
            if (resultsContainer.children.length > 0) {
                dropdown.classList.remove('hidden');
                setTimeout(() => {
                    dropdown.classList.remove('scale-95', 'opacity-0');
                    dropdown.classList.add('scale-100', 'opacity-100');
                }, 10);
            }
        }

        function hideDropdown() {
            dropdown.classList.remove('scale-100', 'opacity-100');
            dropdown.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                dropdown.classList.add('hidden');
            }, 150);
        }

        function fetchSuggestions(query) {
            const suggestUrl = "{{ route('portal.brands.suggest') }}?search=" + encodeURIComponent(query);
            fetch(suggestUrl, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                resultsContainer.innerHTML = '';
                if (data.length === 0) {
                    const noResult = document.createElement('div');
                    noResult.className = 'p-3 text-xs text-gray-400 font-medium text-center';
                    noResult.textContent = 'No matches found';
                    resultsContainer.appendChild(noResult);
                } else {
                    data.forEach(item => {
                        const option = document.createElement('button');
                        option.type = 'button';
                        option.className = 'w-full flex items-center gap-3 p-2.5 text-left text-sm hover:bg-gray-50 rounded-xl transition-all group';
                        
                        let imgHtml = '';
                        if (item.image) {
                            const imgSrc = '/uploads/' + item.image;
                            imgHtml = `<div class="w-8 h-8 rounded-lg overflow-hidden border border-gray-100 flex-shrink-0 flex items-center justify-center p-0.5 bg-gray-50">
                                          <img src="${imgSrc}" class="w-full h-full object-contain">
                                       </div>`;
                        } else {
                            imgHtml = `<div class="w-8 h-8 rounded-lg border border-gray-100 flex-shrink-0 flex items-center justify-center bg-gray-50 text-gray-400">
                                          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                       </div>`;
                        }

                        option.innerHTML = `
                            ${imgHtml}
                            <div class="flex-grow min-w-0">
                                <div class="font-semibold text-gray-800 truncate group-hover:text-[#66001F]">${item.title}</div>
                            </div>
                        `;

                        option.addEventListener('click', () => {
                            searchInput.value = item.title;
                            hideDropdown();
                            searchInput.form.submit();
                        });

                        resultsContainer.appendChild(option);
                    });
                }
                showDropdown();
            })
            .catch(error => {
                console.error('Error fetching suggestions:', error);
            });
        }
    });
    </script>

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
                    <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-50">Logo</th>
                    <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-50">Brand Name</th>
                    <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-50">Slug</th>
                    <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-50 text-center">Status</th>
                    <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-50 text-center">Featured</th>
                    <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-50 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($brands as $brand)
                    <tr id="brand-{{ $brand->id }}" class="hover:bg-gray-50/30 transition-all group">
                        <td class="px-8 py-5">
                            <div class="w-12 h-12 bg-gray-50 rounded-xl overflow-hidden border border-gray-100 flex items-center justify-center p-2 group-hover:scale-110 transition-transform">
                                @if($brand->image)
                                    <img src="{{ asset('uploads/' . $brand->image) }}" alt="{{ $brand->title }}" class="max-w-full max-h-full object-contain">
                                @else
                                    <svg class="w-6 h-6 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                @endif
                            </div>
                        </td>
                        <td class="px-8 py-5">
                            <span class="text-sm font-black text-gray-900 uppercase tracking-tight">{{ $brand->title }}</span>
                        </td>
                        <td class="px-8 py-5">
                            <span class="text-xs font-medium text-gray-400">{{ $brand->slug }}</span>
                        </td>
                        <td class="px-8 py-5 text-center">
                            @if($brand->status == 1)
                                <span class="px-3 py-1 bg-green-50 text-green-600 text-[9px] font-black uppercase tracking-widest rounded-full border border-green-100">Public</span>
                            @else
                                <span class="px-3 py-1 bg-gray-50 text-gray-400 text-[9px] font-black uppercase tracking-widest rounded-full border border-gray-100">Private</span>
                            @endif
                        </td>
                        <td class="px-8 py-5 text-center">
                            @if($brand->featured == 1)
                                <span class="px-3 py-1 bg-blue-50 text-blue-600 text-[9px] font-black uppercase tracking-widest rounded-full border border-blue-100">Featured</span>
                            @else
                                <span class="text-gray-300">—</span>
                            @endif
                        </td>
                        <td class="px-8 py-5 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('portal.brands.edit', array_merge(['id' => $brand->id], request()->query())) }}" class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all" title="Edit Brand">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                </a>
                                <form action="{{ route('portal.brands.delete', $brand->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this brand?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all" title="Delete Brand">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-8 py-20 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <svg class="w-12 h-12 text-gray-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                <p class="text-sm font-bold text-gray-300 uppercase tracking-widest">No brands found</p>
                                <a href="{{ route('portal.brands.create') }}" class="mt-2 text-blue-600 text-xs font-black uppercase tracking-widest hover:underline">Add your first brand</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-8">
        {{ $brands->withQueryString()->links() }}
    </div>

@endsection
