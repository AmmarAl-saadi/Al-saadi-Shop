@extends('admin.layout')

@section('breadcrumb', 'Product Inventory')

@section('content')
    
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6 mb-10">
        <div>
            <h2 class="text-2xl lg:text-3xl font-bold text-gray-900 leading-none">Products</h2>
            <p class="text-gray-400 font-medium mt-2 text-sm">Manage your entire inventory, prices, and stock levels.</p>
        </div>
        <a href="{{ route('portal.products.create') }}" class="w-full sm:w-auto px-6 py-3 bg-[#66001F] text-white text-xs font-bold rounded-xl hover:bg-blue-700 transition-all shadow-lg shadow-blue-200 flex items-center justify-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 6v6m0 0v6m0-6h6m-6 0H6" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path></svg>
            <span>Add new product</span>
        </a>
    </div>

    <!-- SEARCH BAR -->
    <div class="mb-6 relative" id="search-container">
        <form action="{{ route('portal.products') }}" method="GET" class="flex gap-3 max-w-md">
            <div class="relative flex-grow">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <input type="text" name="search" id="search-input" value="{{ request('search') }}" placeholder="Search products..." autocomplete="off" class="block w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-xl text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#66001F]/20 focus:border-[#66001F] transition-all bg-white font-medium text-gray-900">
            </div>
            @if(request('search'))
                <a href="{{ route('portal.products') }}" class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl transition-all flex items-center justify-center">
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
            const suggestUrl = "{{ route('portal.products.suggest') }}?search=" + encodeURIComponent(query);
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
                                          <img src="${imgSrc}" class="w-full h-full object-contain" onerror="this.src='/images/placeholder.png'">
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

    <!-- PRODUCT TABLE -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden mb-8">
        <div class="overflow-x-auto">
            <table class="w-full text-left min-w-[600px] lg:min-w-0">
                <thead class="bg-gray-50 text-[11px] font-bold text-gray-400">
                    <tr>
                        <th class="px-4 lg:px-8 py-4">Product</th>
                        <th class="px-4 lg:px-8 py-4">Category</th>
                        <th class="px-4 lg:px-8 py-4 text-right lg:text-left">Price</th>
                        <th class="px-4 lg:px-8 py-4 hidden sm:table-cell">Status</th>
                        <th class="px-4 lg:px-8 py-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($products as $product)
                    <tr id="product-{{ $product->id }}" class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-4 lg:px-8 py-5">
                            <div class="flex items-center gap-3 lg:gap-4">
                                <div class="w-10 h-10 lg:w-14 lg:h-14 bg-gray-50 rounded-lg lg:rounded-xl border border-gray-100 overflow-hidden flex-shrink-0 flex items-center justify-center p-1 lg:p-2">
                                    <img src="/uploads/{{ $product->image }}" class="w-full h-full object-contain" onerror="this.src='/images/placeholder.png'">
                                </div>
                                <div>
                                    <div class="text-xs lg:text-sm font-bold text-gray-900 leading-tight mb-0.5 lg:mb-1">{{ $product->title }}</div>
                                    <div class="text-[9px] lg:text-[10px] font-mono text-gray-400 uppercase">SKU: {{ $product->id }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 lg:px-8 py-5">
                            <span class="text-[10px] lg:text-xs font-bold text-gray-600 bg-blue-50 px-2 lg:px-3 py-1 rounded-full border border-blue-100">{{ $product->category->title ?? 'Uncategorized' }}</span>
                        </td>
                        <td class="px-4 lg:px-8 py-5 text-right lg:text-left">
                            <div class="text-xs lg:text-sm font-black text-[#66001F] leading-none">${{ number_format($product->selling, 2) }}</div>
                        </td>
                        <td class="px-4 lg:px-8 py-5 hidden sm:table-cell">
                            <span class="inline-flex items-center gap-1.5 py-1 px-2 rounded text-[10px] font-bold bg-green-50 text-green-600 uppercase tracking-wide">
                                <span class="w-1 h-1 rounded-full bg-green-500"></span>
                                In Stock
                            </span>
                        </td>
                        <td class="px-4 lg:px-8 py-5 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('portal.products.edit', array_merge(['id' => $product->id], request()->query())) }}" class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                </a>
                                <form action="{{ route('portal.products.delete', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- PAGINATION -->
    <div class="flex items-center justify-center">
        {{ $products->withQueryString()->links() }}
    </div>

@endsection
