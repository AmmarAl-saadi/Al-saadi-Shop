@extends('admin.layout')

@section('breadcrumb', 'Edit Collection')

@section('content')

    <div class="flex items-center justify-between mb-10">
        <div>
            <h2 class="text-3xl font-black text-gray-900 leading-none uppercase italic">Edit Collection: {{ $collection->title }}</h2>
            <p class="text-gray-400 font-medium mt-2 text-sm">Update collection details and manage the associated products.</p>
        </div>
        <a href="{{ route('portal.collections') }}" class="px-6 py-3 bg-gray-100 text-gray-600 text-xs font-black uppercase tracking-widest rounded-xl hover:bg-gray-200 transition-all flex items-center gap-2">
            Back to List
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-100 text-green-600 rounded-2xl text-sm font-bold flex items-center gap-3">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293l-4 4a1 1 0 01-1.414 0l-2-2a1 1 0 111.414-1.414L9 10.586l3.293-3.293a1 1 0 011.414 1.414z"></path></svg>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-100 text-red-600 rounded-2xl text-sm font-bold">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- LEFT COLUMN: EDIT MAIN DETAILS & ASSOCIATED PRODUCTS -->
        <div class="lg:col-span-2 space-y-8">
            
            <!-- BASIC INFO FORM -->
            <form action="{{ route('portal.collections.update', $collection->id) }}" method="POST">
                @csrf
                <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm space-y-6">
                    <h3 class="text-xs font-black text-gray-900 uppercase tracking-widest">Collection Details</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Collection Title</label>
                            <input type="text" id="collection_title" name="title" required value="{{ old('title', $collection->title) }}" placeholder="e.g. TOP SELLING" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Slug (URL Path)</label>
                            <input type="text" id="collection_slug" name="slug" required value="{{ old('slug', $collection->slug) }}" placeholder="top-selling" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-50">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Status</label>
                            <select name="status" class="px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-xs font-semibold">
                                <option value="1" {{ $collection->status == 1 ? 'selected' : '' }}>Public</option>
                                <option value="0" {{ $collection->status == 0 ? 'selected' : '' }}>Private</option>
                            </select>
                        </div>
                        <button type="submit" class="px-6 py-3 bg-[#154992] text-white text-xs font-black uppercase tracking-widest rounded-xl hover:bg-blue-700 transition-all shadow-lg shadow-blue-200">
                            Save Details
                        </button>
                    </div>
                </div>
            </form>

            <!-- PRODUCTS IN THIS COLLECTION -->
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm space-y-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-xs font-black text-gray-900 uppercase tracking-widest">Products in Collection</h3>
                        <p class="text-gray-400 text-[10px] mt-1">Currently assigned products. The frontend will display these in order.</p>
                    </div>
                    <span class="px-3 py-1 bg-blue-50 text-blue-600 text-xs font-bold rounded-full">{{ $currentProducts->count() }} Products</span>
                </div>

                <div class="overflow-hidden border border-gray-50 rounded-2xl">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/50">
                                <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">Product</th>
                                <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($currentProducts as $product)
                                <tr class="hover:bg-gray-50/20 transition-all">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            @if($product->image)
                                                <img src="{{ asset('uploads/' . $product->image) }}" class="w-10 h-10 object-contain rounded-lg border border-gray-100 bg-gray-50">
                                            @else
                                                <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center text-gray-300">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                                </div>
                                            @endif
                                            <div>
                                                <span class="text-sm font-bold text-gray-900 block">{{ $product->title }}</span>
                                                <span class="text-[10px] text-gray-400">SKU: {{ $product->sku ?? 'N/A' }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <form action="{{ route('portal.collections.remove_product', $collection->id) }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <button type="submit" class="px-3 py-1.5 text-red-600 bg-red-50 hover:bg-red-100 rounded-lg text-xs font-bold transition-all">
                                                Remove
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="px-6 py-12 text-center text-gray-400 text-sm">
                                        No products in this collection yet. Add products from the right panel.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <!-- RIGHT COLUMN: ADD PRODUCTS TO THE COLLECTION -->
        <div class="space-y-8">
            
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm space-y-6">
                <div>
                    <h3 class="text-xs font-black text-gray-900 uppercase tracking-widest">Add Product</h3>
                    <p class="text-gray-400 text-[10px] mt-1">Search and select products to add to this collection.</p>
                </div>

                <form action="{{ route('portal.collections.add_product', $collection->id) }}" method="POST" class="space-y-4">
                    @csrf
                    
                    <div class="relative">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Search Products</label>
                        <input type="text" id="product_search" placeholder="Type to search products..." autocomplete="off" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                        
                        <!-- Selected Product Info -->
                        <div id="selected_product_badge" class="mt-3 hidden p-3 bg-blue-50 text-blue-700 rounded-xl flex items-center justify-between text-xs font-bold">
                            <span id="selected_product_title">Selected Product</span>
                            <button type="button" onclick="clearSelectedProduct()" class="text-blue-500 hover:text-blue-900">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                        
                        <input type="hidden" name="product_id" id="hidden_product_id" required>

                        <!-- Suggestions List -->
                        <div id="product_suggestions" class="absolute left-0 right-0 z-50 mt-2 bg-white border border-gray-100 rounded-2xl shadow-xl max-h-60 overflow-y-auto hidden">
                            @foreach($allProducts as $p)
                                <div class="px-4 py-3 hover:bg-gray-50 cursor-pointer text-sm font-medium text-gray-900 transition-all duration-100 select-item" data-id="{{ $p->id }}" data-title="{{ $p->title }}">
                                    {{ $p->title }}
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit" id="add_btn" disabled class="w-full py-4 bg-gray-100 text-gray-400 text-xs font-black uppercase tracking-widest rounded-xl transition-all flex items-center justify-center gap-2 cursor-not-allowed">
                        Add to Collection
                    </button>
                </form>
            </div>

            <!-- QUICK POPULATE BOX -->
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm space-y-6">
                <div>
                    <h3 class="text-xs font-black text-gray-900 uppercase tracking-widest">Quick Actions</h3>
                    <p class="text-gray-400 text-[10px] mt-1">Automatically populate this collection with all active products in your store at once.</p>
                </div>
                <form action="{{ route('portal.collections.add_all_products', $collection->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to add all active products in the store to this collection? This will replace the current list of products in this collection.');">
                    @csrf
                    <button type="submit" class="w-full py-4 bg-red-50 hover:bg-red-100 text-red-600 border border-red-100 text-xs font-black uppercase tracking-widest rounded-xl transition-all flex items-center justify-center gap-2">
                        Add All Store Products
                    </button>
                </form>
            </div>

            <!-- POPULATE BY CATEGORY BOX -->
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm space-y-6">
                <div>
                    <h3 class="text-xs font-black text-gray-900 uppercase tracking-widest">Add Category Products</h3>
                    <p class="text-gray-400 text-[10px] mt-1">Batch add a custom number of products from specific categories.</p>
                </div>
                <form action="{{ route('portal.collections.add_category_products', $collection->id) }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Select Categories</label>
                        <div class="flex items-center gap-2 mb-3">
                            <input type="text" id="category_search" placeholder="Search categories..." autocomplete="off" class="flex-grow px-3 py-2 bg-gray-50 border border-gray-100 rounded-lg text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                            <button type="button" id="toggle_all_categories" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-[10px] font-black uppercase tracking-wider rounded-lg transition-all">
                                Select All
                            </button>
                        </div>
                        <div class="w-full max-h-48 overflow-y-auto bg-gray-50 border border-gray-100 rounded-xl p-3 space-y-2">
                            @foreach($categories as $cat)
                                <label class="flex items-center gap-2.5 cursor-pointer text-xs font-semibold text-gray-700 hover:text-gray-900 select-none py-0.5 category-item" data-title="{{ $cat->title }}">
                                    <input type="checkbox" name="category_ids[]" value="{{ $cat->id }}" class="rounded border-gray-200 text-blue-600 focus:ring-blue-500/20 category-checkbox">
                                    <span>{{ $cat->title }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Number of Products to Add</label>
                        <input type="number" name="quantity" required min="1" max="500" value="10" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                    </div>
                    <button type="submit" class="w-full py-4 bg-[#154992] text-white text-xs font-black uppercase tracking-widest rounded-xl hover:bg-blue-700 transition-all shadow-lg shadow-blue-200 flex items-center justify-center gap-2">
                        Add Category Products
                    </button>
                </form>
            </div>

        </div>

    </div>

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

        // SEARCH & FILTER VANILLA JS
        const productSearch = document.getElementById('product_search');
        const productSuggestions = document.getElementById('product_suggestions');
        const hiddenProductId = document.getElementById('hidden_product_id');
        const selectedProductBadge = document.getElementById('selected_product_badge');
        const selectedProductTitle = document.getElementById('selected_product_title');
        const addBtn = document.getElementById('add_btn');
        const items = Array.from(document.querySelectorAll('.select-item'));

        productSearch.addEventListener('focus', () => {
            if (productSearch.value.trim() !== '') {
                productSuggestions.classList.remove('hidden');
            } else if (items.length > 0) {
                productSuggestions.classList.remove('hidden');
            }
        });

        // Close list on click outside
        document.addEventListener('click', (e) => {
            if (!productSearch.contains(e.target) && !productSuggestions.contains(e.target)) {
                productSuggestions.classList.add('hidden');
            }
        });

        productSearch.addEventListener('input', () => {
            const query = productSearch.value.toLowerCase().trim();
            let hasVisibleItems = false;
            
            items.forEach(item => {
                const title = item.getAttribute('data-title').toLowerCase();
                if (title.includes(query)) {
                    item.classList.remove('hidden');
                    hasVisibleItems = true;
                } else {
                    item.classList.add('hidden');
                }
            });

            if (hasVisibleItems && query !== '') {
                productSuggestions.classList.remove('hidden');
            } else if (query === '') {
                // Show all
                items.forEach(item => item.classList.remove('hidden'));
                productSuggestions.classList.remove('hidden');
            } else {
                productSuggestions.classList.add('hidden');
            }
        });

        items.forEach(item => {
            item.addEventListener('click', () => {
                const id = item.getAttribute('data-id');
                const title = item.getAttribute('data-title');
                
                hiddenProductId.value = id;
                selectedProductTitle.textContent = title;
                selectedProductBadge.classList.remove('hidden');
                
                productSearch.classList.add('hidden');
                productSuggestions.classList.add('hidden');
                productSearch.value = '';

                // Enable button
                addBtn.disabled = false;
                addBtn.classList.remove('bg-gray-100', 'text-gray-400', 'cursor-not-allowed');
                addBtn.classList.add('bg-[#154992]', 'text-white', 'hover:bg-blue-700', 'shadow-lg', 'shadow-blue-200');
            });
        });

        function clearSelectedProduct() {
            hiddenProductId.value = '';
            selectedProductBadge.classList.add('hidden');
            productSearch.classList.remove('hidden');
            productSearch.focus();

            // Disable button
            addBtn.disabled = true;
            addBtn.classList.add('bg-gray-100', 'text-gray-400', 'cursor-not-allowed');
            addBtn.classList.remove('bg-[#154992]', 'text-white', 'hover:bg-blue-700', 'shadow-lg', 'shadow-blue-200');
        }

        // CATEGORIES FILTER & TOGGLE ALL
        const categorySearch = document.getElementById('category_search');
        const categoryItems = Array.from(document.querySelectorAll('.category-item'));
        const toggleAllBtn = document.getElementById('toggle_all_categories');

        categorySearch.addEventListener('input', () => {
            const query = categorySearch.value.toLowerCase().trim();
            categoryItems.forEach(item => {
                const title = item.getAttribute('data-title').toLowerCase();
                if (title.includes(query)) {
                    item.classList.remove('hidden');
                } else {
                    item.classList.add('hidden');
                }
            });
        });

        toggleAllBtn.addEventListener('click', () => {
            // Target only currently visible categories
            const visibleCheckboxes = categoryItems
                .filter(item => !item.classList.contains('hidden'))
                .map(item => item.querySelector('.category-checkbox'));

            if (visibleCheckboxes.length === 0) return;

            const allChecked = visibleCheckboxes.every(cb => cb.checked);
            visibleCheckboxes.forEach(cb => {
                cb.checked = !allChecked;
            });

            toggleAllBtn.textContent = allChecked ? 'Select All' : 'Deselect All';
        });
    </script>

@endsection
