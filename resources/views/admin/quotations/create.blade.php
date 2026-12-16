@extends('admin.layout')

@section('breadcrumb', 'Quotations / Create New')

@section('content')

<div class="mb-6">
    <a href="{{ route('portal.quotations') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-gray-500 hover:text-[#154992] transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
        Back to Quotations
    </a>
</div>

<div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden mb-8">
    <div class="px-8 py-6 border-b border-gray-50 bg-gradient-to-r from-[#154992] to-blue-600">
        <h3 class="text-lg font-black text-white">Create New Price Quotation</h3>
        <p class="text-blue-100 text-sm mt-1">Enter client information, search products, and customize prices manually.</p>
    </div>

    <form action="{{ route('portal.quotations.store') }}" method="POST" enctype="multipart/form-data" id="quotation-form" class="p-8">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            {{-- Client Name --}}
            <div>
                <label for="name" class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">Customer Name *</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                       class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-[#154992] transition-all font-semibold">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Client Email --}}
            <div>
                <label for="email" class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">Customer Email (Optional)</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-[#154992] transition-all font-semibold">
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Client Phone --}}
            <div>
                <label for="phone" class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">Customer Phone (Optional)</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                       class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-[#154992] transition-all font-semibold">
                @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Company Name --}}
            <div>
                <label for="company" class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">Company Name (Optional)</label>
                <input type="text" id="company" name="company" value="{{ old('company') }}"
                       class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-[#154992] transition-all font-semibold">
                @error('company') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <hr class="border-gray-100 my-8">

        {{-- Product Finder & Custom Product Creator --}}
        <div class="mb-8">
            <h4 class="text-sm font-black text-gray-800 uppercase tracking-wide mb-4">Add Products</h4>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                {{-- Search Existing --}}
                <div class="bg-gray-50/50 p-6 rounded-2xl border border-gray-100/60">
                    <h5 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Search Catalog</h5>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                        </div>
                        <input type="text" id="product-search" placeholder="Type product name, slug, or tags to search..." 
                               class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-[#154992] transition-all">
                        
                        {{-- Search Results --}}
                        <div id="search-results" class="hidden absolute left-0 right-0 mt-2 bg-white border border-gray-100 rounded-2xl shadow-xl z-50 max-h-64 overflow-y-auto divide-y divide-gray-50">
                            <!-- Dynamic matches will load here -->
                        </div>
                    </div>
                </div>

                {{-- Add Custom Product --}}
                <div class="bg-gray-50/50 p-6 rounded-2xl border border-gray-100/60" id="custom-product-container">
                    <h5 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Add Custom Product (Not in catalog)</h5>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <input type="text" id="custom-title" placeholder="Product Title *" 
                                   class="w-full px-3 py-2 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-[#154992] transition-all font-semibold font-bold">
                        </div>
                        <div>
                            <input type="number" step="0.01" min="0" id="custom-price" placeholder="Price (JD) *" 
                                   class="w-full px-3 py-2 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-[#154992] transition-all font-semibold font-bold">
                        </div>
                        <div>
                            <input type="number" min="1" id="custom-qty" placeholder="Quantity *" value="1"
                                   class="w-full px-3 py-2 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-[#154992] transition-all font-semibold font-bold">
                        </div>
                        <div class="sm:col-span-2 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex-grow">
                                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1 font-bold">Product Photo (Optional)</label>
                                <input type="file" id="custom-photo" accept="image/*"
                                       class="w-full text-xs text-gray-500 file:mr-4 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-[#154992] hover:file:bg-blue-100">
                            </div>
                            <button type="button" onclick="addCustomProductBtn()" 
                                    class="px-5 py-2.5 bg-green-600 text-white text-xs font-bold rounded-xl hover:bg-green-700 transition-all shadow-md shadow-green-100 self-end shrink-0">
                                Add Custom
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Selected Products Table --}}
        <div class="mb-8">
            <h4 class="text-sm font-black text-gray-800 uppercase tracking-wide mb-4">Selected Products List</h4>
            <div class="border border-gray-100 rounded-2xl overflow-hidden shadow-sm">
                <table class="w-full text-left" id="selected-table">
                    <thead class="bg-gray-50 text-[10px] font-black text-gray-400 uppercase tracking-widest">
                        <tr>
                            <th class="px-6 py-4">Product Info</th>
                            <th class="px-6 py-4 w-36">Standard Price</th>
                            <th class="px-6 py-4 w-40">Your Manual Price *</th>
                            <th class="px-6 py-4 w-28">Quantity</th>
                            <th class="px-6 py-4 w-36 text-right">Line Total</th>
                            <th class="px-6 py-4 w-20 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50" id="selected-items-body">
                        <tr id="empty-row">
                            <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                                <div class="text-3xl mb-2">📦</div>
                                <div class="font-medium text-xs">No products selected. Search or add custom products above.</div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Hidden Containers for submitted items --}}
        <div id="hidden-files-container" style="display: none;"></div>
        <div id="hidden-text-container" style="display: none;"></div>

        {{-- Totals Box --}}
        <div class="flex justify-end mb-8">
            <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100 w-80">
                <div class="flex justify-between items-center mb-3 text-xs text-gray-500 font-semibold uppercase tracking-wider">
                    <span>Subtotal</span>
                    <span id="summary-subtotal">JD 0.00</span>
                </div>
                <div class="flex justify-between items-center mb-3 text-xs text-gray-500 font-semibold uppercase tracking-wider">
                    <span>Tax (16%)</span>
                    <span class="text-gray-400">Included</span>
                </div>
                <div class="border-t border-gray-200/60 pt-4 flex justify-between items-center">
                    <span class="text-sm font-black text-gray-800 uppercase tracking-wider">Grand Total</span>
                    <span class="text-xl font-black text-[#154992]" id="summary-total">JD 0.00</span>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-end gap-4 border-t border-gray-50 pt-6">
            <a href="{{ route('portal.quotations') }}" class="px-6 py-3 bg-gray-100 text-gray-600 text-sm font-bold rounded-xl hover:bg-gray-200 transition-all">
                Cancel
            </a>
            <button type="submit" id="submit-btn" class="px-8 py-3 bg-[#154992] text-white text-sm font-black rounded-xl hover:bg-blue-800 transition-all shadow-lg shadow-blue-100 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                Create Quotation & Download PDF
            </button>
        </div>
    </form>
</div>

{{-- My Created Quotations Table --}}
<div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden mb-8">
    <div class="px-8 py-5 border-b border-gray-50 bg-gray-50 flex items-center justify-between">
        <h3 class="text-base font-black text-gray-900 uppercase tracking-wide">
            {{ $isSuperAdmin ? 'All Price Quotations' : 'My Created Price Quotations' }}
        </h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-[10px] font-black text-gray-400 uppercase tracking-widest">
                <tr>
                    <th class="px-6 py-4">Quote #</th>
                    <th class="px-6 py-4">Customer</th>
                    <th class="px-6 py-4">Product Description</th>
                    <th class="px-6 py-4">Total Amount</th>
                    @if($isSuperAdmin)
                        <th class="px-6 py-4">Created By</th>
                    @endif
                    <th class="px-6 py-4">Date Created</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($myQuotations as $q)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-6 py-4 font-bold text-sm text-gray-900">
                        Q-{{ str_pad($q->id, 6, '0', STR_PAD_LEFT) }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-bold text-sm text-gray-900">{{ $q->name }}</div>
                        <div class="text-xs text-gray-400 mt-0.5">{{ $q->email }}</div>
                        @if($q->phone)
                            <div class="text-xs text-gray-400">{{ $q->phone }}</div>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-semibold text-sm text-gray-700 max-w-[250px] truncate">{{ $q->product_title }}</div>
                        <div class="text-xs text-gray-400 mt-0.5">Qty: {{ $q->quantity }}</div>
                    </td>
                    <td class="px-6 py-4 font-bold text-sm text-[#154992]">
                        JD {{ number_format((float)$q->total_price, 2) }}
                    </td>
                    @if($isSuperAdmin)
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-1.5 py-1 px-2.5 rounded-full text-xs font-bold bg-blue-50 text-blue-600 border border-blue-100">
                                {{ $q->admin ? $q->admin->name : 'Customer Website' }}
                            </span>
                        </td>
                    @endif
                    <td class="px-6 py-4 text-xs text-gray-400 font-medium whitespace-nowrap">
                        {{ $q->created_at->format('M d, Y') }}<br>
                        <span class="text-gray-300">{{ $q->created_at->format('h:i A') }}</span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2 font-bold">
                            <a href="{{ route('portal.quotations.show', $q->id) }}" class="px-3 py-1.5 bg-gray-50 text-gray-700 text-xs font-bold rounded-lg hover:bg-gray-100 transition-all border border-gray-200">
                                View Details
                            </a>
                            <a href="{{ route('portal.quotations.download_pdf', $q->id) }}" class="px-3 py-1.5 bg-[#154992] text-white text-xs font-bold rounded-lg hover:bg-blue-800 transition-all flex items-center gap-1">
                                📥 PDF
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="{{ $isSuperAdmin ? 7 : 6 }}" class="px-6 py-12 text-center text-gray-400">
                        <div class="text-3xl mb-2">📑</div>
                        <div class="font-medium text-xs">No quotations found.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($myQuotations->hasPages())
        <div class="px-8 py-4 border-t border-gray-50">
            {{ $myQuotations->links() }}
        </div>
    @endif
</div>

<script>
    let selectedProducts = [];
    const productSearch = document.getElementById('product-search');
    const searchResults = document.getElementById('search-results');
    const selectedBody = document.getElementById('selected-items-body');
    const emptyRow = document.getElementById('empty-row');
    const hiddenInputs = document.getElementById('hidden-files-container');
    const hiddenTextContainer = document.getElementById('hidden-text-container');
    const summarySubtotal = document.getElementById('summary-subtotal');
    const summaryTotal = document.getElementById('summary-total');
    let searchTimeout = null;
    let customImageCounter = 0;

    // Handle search input events (with debouncing)
    productSearch.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const query = this.value.trim();

        if (query.length < 2) {
            searchResults.innerHTML = '';
            searchResults.classList.add('hidden');
            return;
        }

        searchTimeout = setTimeout(() => {
            fetch(`{{ route('portal.quotations.search_products') }}?search=${encodeURIComponent(query)}`)
                .then(res => res.json())
                .then(products => {
                    renderSearchResults(products);
                })
                .catch(err => console.error("Product search failed", err));
        }, 300);
    });

    // Close results when clicking outside
    document.addEventListener('click', function(e) {
        if (!productSearch.contains(e.target) && !searchResults.contains(e.target)) {
            searchResults.classList.add('hidden');
        }
    });

    function renderSearchResults(products) {
        searchResults.innerHTML = '';
        if (products.length === 0) {
            searchResults.innerHTML = '<div class="p-4 text-center text-xs text-gray-400">No products found</div>';
            searchResults.classList.remove('hidden');
            return;
        }

        products.forEach(p => {
            const item = document.createElement('div');
            item.className = 'p-3 hover:bg-gray-50 flex items-center justify-between cursor-pointer transition-colors';
            
            const imageTag = p.image_url 
                ? `<img src="${p.image_url}" class="w-10 h-10 object-contain rounded-lg border border-gray-100 shrink-0">` 
                : `<div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center shrink-0 text-gray-300 text-xs">No Image</div>`;

            item.innerHTML = `
                <div class="flex items-center gap-3 min-w-0">
                    ${imageTag}
                    <div class="min-w-0">
                        <div class="text-xs font-bold text-gray-900 truncate">${p.title}</div>
                        <div class="text-[10px] text-gray-400 mt-0.5">Price: JD ${parseFloat(p.selling).toFixed(2)}</div>
                    </div>
                </div>
                <button type="button" class="px-3 py-1.5 bg-[#154992]/10 text-[#154992] text-xs font-bold rounded-lg hover:bg-[#154992] hover:text-white transition-all shrink-0">Add</button>
            `;

            item.addEventListener('click', () => {
                addProduct(p);
                searchResults.classList.add('hidden');
                productSearch.value = '';
            });

            searchResults.appendChild(item);
        });

        searchResults.classList.remove('hidden');
    }

    function addProduct(product) {
        // Prevent duplicate products in the list
        if (selectedProducts.some(item => item.id === product.id)) {
            alert('Product is already added. You can change the quantity instead.');
            return;
        }

        selectedProducts.push({
            id: product.id,
            title: product.title,
            image_url: product.image_url,
            selling: parseFloat(product.selling),
            custom_price: parseFloat(product.selling),
            quantity: 1,
            description: '',
            is_custom: false
        });

        renderTable();
    }

    function addCustomProductBtn() {
        const titleEl = document.getElementById('custom-title');
        const priceEl = document.getElementById('custom-price');
        const qtyEl = document.getElementById('custom-qty');
        const photoEl = document.getElementById('custom-photo');

        const title = titleEl.value.trim();
        const price = parseFloat(priceEl.value);
        const qty = parseInt(qtyEl.value) || 1;

        if (!title) {
            alert('Please enter a product title.');
            return;
        }
        if (isNaN(price) || price < 0) {
            alert('Please enter a valid price.');
            return;
        }

        // Generate temporary ID and temp image ID
        const tempId = -1 - selectedProducts.length; // Negative index to represent custom
        let tempImageId = null;

        // If file is selected, move it to form hidden input container
        if (photoEl.files && photoEl.files[0]) {
            tempImageId = `img_${Date.now()}_${customImageCounter++}`;
            
            // Preview image via FileReader
            const reader = new FileReader();
            reader.onload = function(e) {
                const prod = selectedProducts.find(item => item.id === tempId);
                if (prod) {
                    prod.image_url = e.target.result;
                    renderTable();
                }
            };
            reader.readAsDataURL(photoEl.files[0]);

            // Name file input and prepare to move it
            const parentNode = photoEl.parentNode;
            const movedInput = photoEl;
            movedInput.name = `custom_images[${tempImageId}]`;
            movedInput.id = ''; // clear ID to prevent conflict
            movedInput.style.display = 'none';

            // Re-create file input in custom product form
            const newFileInput = document.createElement('input');
            newFileInput.type = 'file';
            newFileInput.id = 'custom-photo';
            newFileInput.accept = 'image/*';
            newFileInput.className = movedInput.className;
            
            // Replace the original input in the parent first, then move the original to hidden inputs container
            parentNode.replaceChild(newFileInput, movedInput);
            hiddenInputs.appendChild(movedInput);
        }

        selectedProducts.push({
            id: tempId,
            title: title,
            image_url: null, // will be loaded as base64 asynchronously if photo exists
            selling: price,
            custom_price: price,
            quantity: qty,
            description: '',
            is_custom: true,
            temp_image_id: tempImageId
        });

        // Reset inputs
        titleEl.value = '';
        priceEl.value = '';
        qtyEl.value = '1';

        renderTable();
    }

    function removeProduct(id) {
        const product = selectedProducts.find(item => item.id === id);
        if (product && product.is_custom && product.temp_image_id) {
            // Find the moved file input inside the hidden container and remove it
            const fileInput = hiddenInputs.querySelector(`[name="custom_images[${product.temp_image_id}]"]`);
            if (fileInput) {
                fileInput.remove();
            }
        }
        selectedProducts = selectedProducts.filter(item => item.id !== id);
        renderTable();
    }

    function updatePrice(id, val) {
        const product = selectedProducts.find(item => item.id === id);
        if (product) {
            product.custom_price = parseFloat(val) || 0;
            updateTotals();
        }
    }

    // Live update calculations
    function updateQty(id, val) {
        const product = selectedProducts.find(item => item.id === id);
        if (product) {
            product.quantity = parseInt(val) || 1;
            updateTotals();
        }
    }

    function updateDescription(id, val) {
        const product = selectedProducts.find(item => item.id === id);
        if (product) {
            product.description = val;
        }
    }

    function updateTotals() {
        let total = 0;
        selectedProducts.forEach(p => {
            const lineTotal = p.custom_price * p.quantity;
            total += lineTotal;
            const lineTotalEl = document.getElementById(`line-total-${p.id}`);
            if (lineTotalEl) {
                lineTotalEl.innerText = `JD ${lineTotal.toFixed(2)}`;
            }
        });

        summarySubtotal.innerText = `JD ${total.toFixed(2)}`;
        summaryTotal.innerText = `JD ${total.toFixed(2)}`;
    }

    function renderTable() {
        if (selectedProducts.length === 0) {
            emptyRow.classList.remove('hidden');
            document.querySelectorAll('.product-row').forEach(row => row.remove());
            updateTotals();
            return;
        }

        emptyRow.classList.add('hidden');
        document.querySelectorAll('.product-row').forEach(row => row.remove());

        selectedProducts.forEach((p, idx) => {
            const tr = document.createElement('tr');
            tr.className = 'product-row hover:bg-gray-50/50 transition-colors';
            
            const imageTag = p.image_url 
                ? `<img src="${p.image_url}" class="w-10 h-10 object-contain rounded-lg border border-gray-100 shrink-0">` 
                : `<div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center shrink-0 text-gray-300 text-xs">No Image</div>`;

            tr.innerHTML = `
                <td class="px-6 py-4">
                    <div class="flex gap-3 min-w-0">
                        ${imageTag}
                        <div class="flex-grow min-w-0">
                            <div class="font-bold text-xs text-gray-900 leading-tight mb-1 truncate">${p.title}</div>
                            <textarea placeholder="Add optional item description (e.g. warranty, specifications, terms)..." 
                                      rows="2"
                                      oninput="updateDescription(${p.id}, this.value)"
                                      class="w-full mt-1.5 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-[#154992] text-gray-700 leading-relaxed resize-y">${p.description || ''}</textarea>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 text-xs font-semibold text-gray-400">
                    ${p.is_custom ? 'N/A' : 'JD ' + p.selling.toFixed(2)}
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-gray-400 font-bold">JD</span>
                        <input type="number" step="0.01" min="0" value="${p.custom_price.toFixed(2)}" 
                               oninput="updatePrice(${p.id}, this.value)" 
                               class="w-28 px-3 py-1.5 border border-gray-200 rounded-lg text-xs font-semibold focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </td>
                <td class="px-6 py-4">
                    <input type="number" min="1" value="${p.quantity}" 
                           oninput="updateQty(${p.id}, this.value)" 
                           class="w-16 px-3 py-1.5 border border-gray-200 rounded-lg text-xs font-semibold focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                </td>
                <td class="px-6 py-4 text-right text-xs font-black text-gray-900" id="line-total-${p.id}">
                    JD ${(p.custom_price * p.quantity).toFixed(2)}
                </td>
                <td class="px-6 py-4 text-center">
                    <button type="button" onclick="removeProduct(${p.id})" class="text-red-500 hover:text-red-700 transition-colors p-1.5 hover:bg-red-50 rounded-lg">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                    </button>
                </td>
            `;

            selectedBody.appendChild(tr);
        });

        updateTotals();
    }

    // Capture selections before submitting
    document.getElementById('quotation-form').addEventListener('submit', function(e) {
        if (selectedProducts.length === 0) {
            e.preventDefault();
            alert('Please select or add at least one product before submitting.');
            return;
        }

        for (let p of selectedProducts) {
            if (p.custom_price < 0 || isNaN(p.custom_price)) {
                e.preventDefault();
                alert(`Please enter a valid price for: ${p.title}`);
                return;
            }
        }

        // Clear text metadata container
        hiddenTextContainer.innerHTML = '';

        selectedProducts.forEach((p, idx) => {
            hiddenTextContainer.innerHTML += `
                <input type="hidden" name="items[${idx}][product_id]" value="${p.id}">
                <input type="hidden" name="items[${idx}][product_title]" value="${p.title.replace(/"/g, '&quot;')}">
                <input type="hidden" name="items[${idx}][product_price]" value="${p.custom_price}">
                <input type="hidden" name="items[${idx}][quantity]" value="${p.quantity}">
                <input type="hidden" name="items[${idx}][description]" value="${(p.description || '').replace(/"/g, '&quot;')}">
            `;
            if (p.is_custom && p.temp_image_id) {
                hiddenTextContainer.innerHTML += `
                    <input type="hidden" name="items[${idx}][temp_image_id]" value="${p.temp_image_id}">
                `;
            }
        });

        // Set spinner/disable submit button
        const btn = document.getElementById('submit-btn');
        btn.innerHTML = '<svg class="w-4 h-4 animate-spin shrink-0" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg> Generating PDF...';
        btn.disabled = true;
    });
</script>

@endsection
