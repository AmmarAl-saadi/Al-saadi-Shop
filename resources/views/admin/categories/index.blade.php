@extends('admin.layout')

@section('breadcrumb', 'Category Management')

@section('content')
    
    <div class="flex items-center justify-between mb-10">
        <div>
            <h2 class="text-3xl font-black text-gray-900 leading-none uppercase">Categories</h2>
            <p class="text-gray-400 font-medium mt-2 text-sm">Manage your store's department and product organization.</p>
        </div>
        <a href="{{ route('portal.categories.create') }}" class="px-6 py-3 bg-[#66001F] text-white text-xs font-black uppercase tracking-widest rounded-xl hover:bg-blue-700 transition-all shadow-lg shadow-blue-200 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 6v6m0 0v6m0-6h6m-6 0H6" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path></svg>
            Add New Category
        </a>
    </div>

    <!-- SEARCH BAR -->
    <div class="mb-6 relative" id="search-container">
        <form action="{{ route('portal.categories') }}" method="GET" class="flex gap-3 max-w-md">
            <div class="relative flex-grow">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <input type="text" name="search" id="search-input" value="{{ request('search') }}" placeholder="Search categories..." autocomplete="off" class="block w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-xl text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#66001F]/20 focus:border-[#66001F] transition-all bg-white font-medium text-gray-900">
            </div>
            @if(request('search'))
                <a href="{{ route('portal.categories') }}" class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl transition-all flex items-center justify-center">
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
            const suggestUrl = "{{ route('portal.categories.suggest') }}?search=" + encodeURIComponent(query);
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
                                          <img src="${imgSrc}" class="w-full h-full object-cover">
                                       </div>`;
                        } else {
                            imgHtml = `<div class="w-8 h-8 rounded-lg border border-gray-100 flex-shrink-0 flex items-center justify-center bg-gray-50 text-gray-400">
                                          <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z"></path></svg>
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

    <!-- CATEGORY LIST -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-[10px] font-black text-gray-400 uppercase tracking-widest">
                    <tr>
                        <th class="px-8 py-4">Image</th>
                        <th class="px-8 py-4">Title</th>
                        <th class="px-8 py-4">Slug</th>
                        <th class="px-8 py-4 text-center">Products</th>
                        <th class="px-8 py-4">Status</th>
                        <th class="px-8 py-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($categories as $category)
                    <tr id="category-{{ $category->id }}" class="hover:bg-gray-50/50 transition-colors group">
                        <td class="px-8 py-4">
                            <div class="w-12 h-12 bg-gray-50 rounded-lg border border-gray-100 overflow-hidden flex items-center justify-center">
                                @if($category->image)
                                    <img src="/uploads/{{ $category->image }}" class="w-full h-full object-cover">
                                @else
                                    <svg class="w-6 h-6 text-gray-200" fill="currentColor" viewBox="0 0 20 20"><path d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z"></path></svg>
                                @endif
                            </div>
                        </td>
                        <td class="px-8 py-4">
                            <div class="text-sm font-bold text-gray-900">{{ $category->title }}</div>
                        </td>
                        <td class="px-8 py-4 text-xs font-mono text-gray-400">/all/{{ $category->slug }}</td>
                        <td class="px-8 py-4 text-center">
                            <span class="text-xs font-black text-gray-600 bg-gray-100 px-2 py-0.5 rounded-full">{{ $category->products_count }}</span>
                        </td>
                        <td class="px-8 py-4">
                            <span class="inline-flex items-center gap-1.5 py-1 px-2 rounded text-xs font-bold bg-green-50 text-green-600 uppercase tracking-wide">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                Active
                            </span>
                        </td>
                        <td class="px-8 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('portal.categories.edit', array_merge(['id' => $category->id], request()->query())) }}" class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                </a>
                                <button onclick="deleteCategory({{ $category->id }})" class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- HIDDEN DELETE FORM -->
    <form id="delete-category-form" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    <script>
        function deleteCategory(id) {
            if (confirm('Are you sure you want to delete this category? All its subcategories will also be affected.')) {
                const form = document.getElementById('delete-category-form');
                form.action = "{{ url('portal/categories/delete') }}/" + id;
                form.submit();
            }
        }
    </script>

@endsection
