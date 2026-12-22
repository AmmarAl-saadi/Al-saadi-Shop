@extends('admin.layout')

@section('breadcrumb', 'Brands / Create Datasheet')

@section('content')

<div class="mb-6">
    <a href="{{ route('portal.brands') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-gray-500 hover:text-[#66001F] transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
        Back to Brands
    </a>
</div>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
    <div>
        <h2 class="text-3xl font-black text-gray-900 leading-none uppercase">Create Datasheet</h2>
        <p class="text-gray-400 font-medium mt-2 text-sm">Create a custom product datasheet PDF manually or by loading existing website data.</p>
    </div>
</div>

<div class="max-w-4xl mb-8">
    <label for="product-search" class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Search Product (to load website data)</label>
    <div class="relative">
        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
        </div>
        <input type="text" id="product-search" placeholder="Type product name, slug, or tags to load details..."
               class="w-full pl-12 pr-4 py-4 bg-white border border-gray-100 rounded-2xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-[#66001F] transition-all font-semibold shadow-sm">
        <div id="search-results" class="hidden absolute left-0 right-0 mt-2 bg-white border border-gray-100 rounded-2xl shadow-xl z-50 max-h-64 overflow-y-auto divide-y divide-gray-50"></div>
    </div>
</div>

<div class="flex flex-col lg:flex-row gap-8 items-start max-w-7xl">
    <!-- Left Column: Datasheet Edit Form -->
    <div class="w-full lg:flex-1 bg-white border border-gray-100 rounded-3xl p-6 shadow-sm flex flex-col gap-6">
        <div>
            <h3 class="text-lg font-black text-gray-900 uppercase tracking-wider">Product Information</h3>
            <p class="text-xs text-gray-400 font-medium">Customize the data that will be rendered in the PDF.</p>
        </div>

        <div class="flex flex-col gap-5">
            <!-- Title -->
            <div>
                <label for="ds-title" class="block text-xs font-bold text-gray-700 mb-2">Product Title</label>
                <input type="text" id="ds-title" placeholder="e.g. Asus ROG Zephyrus G14"
                       class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-[#66001F] transition-all font-semibold">
            </div>

            <!-- Prices -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="ds-price" class="block text-xs font-bold text-gray-700 mb-2">Price (JOD)</label>
                    <input type="number" id="ds-price" placeholder="e.g. 1250.00" step="0.01"
                           class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-[#66001F] transition-all font-semibold">
                </div>
                <div>
                    <label for="ds-original-price" class="block text-xs font-bold text-gray-700 mb-2">Original Price (JOD) - Optional</label>
                    <input type="number" id="ds-original-price" placeholder="e.g. 1400.00" step="0.01"
                           class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-[#66001F] transition-all font-semibold">
                </div>
            </div>

            <!-- Product URL -->
            <div>
                <label for="ds-url" class="block text-xs font-bold text-gray-700 mb-2">Product / Store Page URL (for QR code & footer link)</label>
                <input type="text" id="ds-url" placeholder="e.g. https://al-saadi-shop.example.com/laptops/product/12"
                       class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-[#66001F] transition-all font-semibold">
            </div>

            <!-- Main Photo -->
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-2">Main Product Photo</label>
                <div class="flex items-center gap-4">
                    <div id="main-image-preview-wrap" class="w-24 h-24 bg-gray-50 border border-dashed border-gray-200 rounded-xl flex items-center justify-center overflow-hidden flex-shrink-0 relative">
                        <img id="main-image-preview" src="" alt="" class="hidden w-full h-full object-contain">
                        <span id="main-image-placeholder" class="text-xs text-gray-300">No Image</span>
                    </div>
                    <div class="flex flex-col gap-2">
                        <input type="file" id="main-image-input" accept="image/*" class="text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-[#66001F] hover:file:bg-blue-100 cursor-pointer">
                        <button type="button" id="clear-main-image" class="text-left text-[10px] font-black text-red-500 hover:text-red-700 uppercase tracking-widest hidden">Clear Image</button>
                    </div>
                </div>
            </div>

            <!-- Overview -->
            <div>
                <label for="ds-overview" class="block text-xs font-bold text-gray-700 mb-2">Overview Bullet Points (one per line)</label>
                <textarea id="ds-overview" rows="4" placeholder="Intel Core i9-13900H&#10;NVIDIA RTX 4070 8GB&#10;32GB DDR5 RAM&#10;1TB NVMe Gen4 SSD"
                          class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-[#66001F] transition-all font-semibold"></textarea>
            </div>

            <!-- Description / Specifications -->
            <div>
                <label for="ds-description" class="block text-xs font-bold text-gray-700 mb-2">Detailed Specifications / HTML Description</label>
                <textarea id="ds-description" rows="8" placeholder="&lt;h3&gt;Processor&lt;/h3&gt;&#10;&lt;table&gt;&#10;  &lt;tr&gt;&#10;    &lt;td&gt;CPU Model&lt;/td&gt;&#10;    &lt;td&gt;Intel Core i9-13900H&lt;/td&gt;&#10;  &lt;/tr&gt;&#10;&lt;/table&gt;"
                          class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-[#66001F] transition-all font-semibold font-mono"></textarea>
                <p class="text-[10px] text-gray-400 mt-1">Note: DomPDF automatically extracts specs using headers (h1-h6/strong) and tables (tr/td) or bullet items (li).</p>
            </div>

            <!-- Gallery Images -->
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-2">Additional Gallery Images (Max 5)</label>
                <input type="file" id="gallery-images-input" accept="image/*" multiple class="text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-[#66001F] hover:file:bg-blue-100 cursor-pointer mb-3">
                
                <div id="gallery-previews" class="flex flex-wrap gap-3">
                    <!-- Dynamic thumbs go here -->
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Control Panel & Options -->
    <div class="w-full lg:w-96 flex flex-col gap-6">
        <div class="bg-white border border-gray-100 rounded-3xl p-6 shadow-sm flex flex-col gap-6">
            <div>
                <h3 class="text-lg font-black text-gray-900 uppercase tracking-wider">Datasheet Options</h3>
                <p class="text-xs text-gray-400 font-medium">Control elements to display on the PDF.</p>
            </div>

            <div class="divide-y divide-gray-100">
                <!-- Visibilities -->
                <div class="pb-4">
                    <h4 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Include Components</h4>
                    <div class="flex flex-col gap-3">
                        <label class="flex items-center gap-2 text-xs font-bold text-gray-650 cursor-pointer">
                            <input type="checkbox" id="toggle-price" checked class="rounded text-[#66001F] focus:ring-[#66001F]"> Include Price
                        </label>
                        <label class="flex items-center gap-2 text-xs font-bold text-gray-650 cursor-pointer">
                            <input type="checkbox" id="toggle-qr" checked class="rounded text-[#66001F] focus:ring-[#66001F]"> Include QR Code
                        </label>
                        <label class="flex items-center gap-2 text-xs font-bold text-gray-650 cursor-pointer">
                            <input type="checkbox" id="toggle-link" checked class="rounded text-[#66001F] focus:ring-[#66001F]"> Include Product Link
                        </label>
                    </div>
                </div>

                <!-- Custom Brand Logo (Optional override) -->
                <div class="py-4">
                    <label class="block text-xs font-bold text-gray-700 mb-2">Custom Brand Logo (Optional)</label>
                    <div class="flex items-center gap-3">
                        <div id="brand-image-preview-wrap" class="w-16 h-16 bg-gray-50 border border-dashed border-gray-200 rounded-xl flex items-center justify-center overflow-hidden flex-shrink-0 relative">
                            <img id="brand-image-preview" src="" alt="" class="hidden w-full h-full object-contain">
                            <span id="brand-image-placeholder" class="text-[10px] text-gray-300">Default</span>
                        </div>
                        <div class="flex flex-col gap-1">
                            <input type="file" id="brand-image-input" accept="image/*" class="text-xs text-gray-500 file:mr-2 file:py-1 file:px-3 file:rounded-xl file:border-0 file:text-[10px] file:font-semibold file:bg-blue-50 file:text-[#66001F] hover:file:bg-blue-100 cursor-pointer">
                            <button type="button" id="clear-brand-image" class="text-left text-[9px] font-black text-red-500 hover:text-red-700 uppercase tracking-widest hidden">Reset</button>
                        </div>
                    </div>
                </div>

                <!-- Action Button -->
                <div class="pt-6">
                    <button type="button" id="download-pdf-btn"
                            class="w-full px-6 py-4 bg-[#66001F] text-white text-xs font-black uppercase tracking-widest rounded-xl hover:bg-blue-700 transition-all shadow-lg shadow-blue-200 flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                        <span>Download Datasheet PDF</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('product-search');
    const searchResults = document.getElementById('search-results');
    
    // Form Inputs
    const dsTitle = document.getElementById('ds-title');
    const dsPrice = document.getElementById('ds-price');
    const dsOriginalPrice = document.getElementById('ds-original-price');
    const dsUrl = document.getElementById('ds-url');
    const dsOverview = document.getElementById('ds-overview');
    const dsDescription = document.getElementById('ds-description');
    
    // Main image elements
    const mainImageInput = document.getElementById('main-image-input');
    const mainImagePreview = document.getElementById('main-image-preview');
    const mainImagePlaceholder = document.getElementById('main-image-placeholder');
    const clearMainImage = document.getElementById('clear-main-image');
    let mainImageBase64 = null;

    // Brand logo elements
    const brandImageInput = document.getElementById('brand-image-input');
    const brandImagePreview = document.getElementById('brand-image-preview');
    const brandImagePlaceholder = document.getElementById('brand-image-placeholder');
    const clearBrandImage = document.getElementById('clear-brand-image');
    let brandLogoBase64 = null;

    // Gallery elements
    const galleryImagesInput = document.getElementById('gallery-images-input');
    const galleryPreviews = document.getElementById('gallery-previews');
    let galleryImages = []; // Array of Base64 strings

    // Checkboxes & buttons
    const togglePrice = document.getElementById('toggle-price');
    const toggleQr = document.getElementById('toggle-qr');
    const toggleLink = document.getElementById('toggle-link');
    const downloadPdfBtn = document.getElementById('download-pdf-btn');

    let searchTimeout = null;

    // Search Autocomplete
    searchInput.addEventListener('input', () => {
        clearTimeout(searchTimeout);
        const query = searchInput.value.trim();
        if (query.length < 2) {
            searchResults.classList.add('hidden');
            return;
        }
        searchTimeout = setTimeout(async () => {
            const res = await fetch(`{{ route('portal.instagram_post.search_products') }}?search=${encodeURIComponent(query)}`);
            const products = await res.json();
            if (!products.length) {
                searchResults.innerHTML = '<div class="px-4 py-3 text-sm text-gray-400">No products found</div>';
            } else {
                searchResults.innerHTML = products.map(p => `
                    <button type="button" class="w-full flex items-center gap-3 px-4 py-3 hover:bg-gray-50 text-left transition-colors product-result" data-id="${p.id}">
                        ${p.image_url ? `<img src="${p.image_url}" class="w-10 h-10 rounded-lg object-cover border border-gray-100" alt="">` : '<div class="w-10 h-10 rounded-lg bg-gray-100"></div>'}
                        <div class="min-w-0">
                            <div class="text-sm font-semibold text-gray-900 truncate">${p.title}</div>
                        </div>
                    </button>
                `).join('');
                searchResults.querySelectorAll('.product-result').forEach(btn => {
                    btn.addEventListener('click', () => loadProduct(btn.dataset.id, btn.querySelector('.text-sm').textContent));
                });
            }
            searchResults.classList.remove('hidden');
        }, 300);
    });

    async function loadProduct(id, title) {
        searchResults.classList.add('hidden');
        searchInput.value = title;

        const res = await fetch(`{{ url('/portal/instagram-post/product') }}/${id}`);
        if (!res.ok) return;
        const data = await res.json();

        // Populate form
        dsTitle.value = data.title || '';
        dsPrice.value = data.price || '';
        dsOriginalPrice.value = '';
        dsUrl.value = data.product_url || '';
        
        // Clean overview HTML to plain lines
        if (data.overview) {
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = data.overview;
            const lis = tempDiv.querySelectorAll('li');
            if (lis.length > 0) {
                dsOverview.value = [...lis].map(li => li.textContent.replace(/^•\s*/, '').trim()).join('\n');
            } else {
                dsOverview.value = tempDiv.textContent.trim();
            }
        } else {
            dsOverview.value = '';
        }

        dsDescription.value = data.description || '';

        // Load main image
        if (data.product_image_url) {
            mainImagePreview.src = data.product_image_url;
            mainImagePreview.classList.remove('hidden');
            mainImagePlaceholder.classList.add('hidden');
            clearMainImage.classList.remove('hidden');
            // Fetch as Base64
            mainImageBase64 = await toBase64(data.product_image_url);
        } else {
            resetMainImage();
        }

        // Load brand logo
        if (data.brand_image_url) {
            brandImagePreview.src = data.brand_image_url;
            brandImagePreview.classList.remove('hidden');
            brandImagePlaceholder.classList.add('hidden');
            clearBrandImage.classList.remove('hidden');
            brandLogoBase64 = await toBase64(data.brand_image_url);
        } else {
            resetBrandImage();
        }

        // Load gallery images
        galleryImages = [];
        galleryPreviews.innerHTML = '';
        if (data.gallery_images && data.gallery_images.length > 0) {
            for (let url of data.gallery_images) {
                const b64 = await toBase64(url);
                galleryImages.push(b64);
                addGalleryPreview(b64);
            }
        }
    }

    async function toBase64(url) {
        try {
            const res = await fetch(url);
            const blob = await res.blob();
            return await new Promise((resolve, reject) => {
                const reader = new FileReader();
                reader.onload = () => resolve(reader.result);
                reader.onerror = reject;
                reader.readAsDataURL(blob);
            });
        } catch {
            return url;
        }
    }

    // Main Image Upload Handler
    mainImageInput.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (ev) => {
            mainImagePreview.src = ev.target.result;
            mainImagePreview.classList.remove('hidden');
            mainImagePlaceholder.classList.add('hidden');
            clearMainImage.classList.remove('hidden');
            mainImageBase64 = ev.target.result;
        };
        reader.readAsDataURL(file);
    });

    clearMainImage.addEventListener('click', () => {
        resetMainImage();
    });

    function resetMainImage() {
        mainImagePreview.src = '';
        mainImagePreview.classList.add('hidden');
        mainImagePlaceholder.classList.remove('hidden');
        clearMainImage.classList.add('hidden');
        mainImageInput.value = '';
        mainImageBase64 = null;
    }

    // Brand Image Upload Handler
    brandImageInput.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (ev) => {
            brandImagePreview.src = ev.target.result;
            brandImagePreview.classList.remove('hidden');
            brandImagePlaceholder.classList.add('hidden');
            clearBrandImage.classList.remove('hidden');
            brandLogoBase64 = ev.target.result;
        };
        reader.readAsDataURL(file);
    });

    clearBrandImage.addEventListener('click', () => {
        resetBrandImage();
    });

    function resetBrandImage() {
        brandImagePreview.src = '';
        brandImagePreview.classList.add('hidden');
        brandImagePlaceholder.classList.remove('hidden');
        clearBrandImage.classList.add('hidden');
        brandImageInput.value = '';
        brandLogoBase64 = null;
    }

    // Gallery Images Upload
    galleryImagesInput.addEventListener('change', (e) => {
        const files = Array.from(e.target.files);
        if (galleryImages.length + files.length > 5) {
            alert('You can upload a maximum of 5 gallery images.');
            galleryImagesInput.value = '';
            return;
        }

        files.forEach(file => {
            const reader = new FileReader();
            reader.onload = (ev) => {
                const b64 = ev.target.result;
                galleryImages.push(b64);
                addGalleryPreview(b64);
            };
            reader.readAsDataURL(file);
        });
        galleryImagesInput.value = '';
    });

    function addGalleryPreview(base64Data) {
        const index = galleryImages.length - 1;
        const wrap = document.createElement('div');
        wrap.className = 'w-16 h-16 bg-gray-50 border border-gray-150 rounded-xl relative group flex items-center justify-center overflow-hidden';
        wrap.innerHTML = `
            <img src="${base64Data}" class="w-full h-full object-contain">
            <button type="button" class="absolute inset-0 bg-red-500/80 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity text-[10px] font-black uppercase tracking-widest delete-gallery-img">
                Remove
            </button>
        `;
        wrap.querySelector('.delete-gallery-img').addEventListener('click', () => {
            galleryImages.splice(index, 1);
            wrap.remove();
            // Re-render previews to keep correct indexing
            rebuildGalleryPreviews();
        });
        galleryPreviews.appendChild(wrap);
    }

    function rebuildGalleryPreviews() {
        galleryPreviews.innerHTML = '';
        galleryImages.forEach(b64 => {
            addGalleryPreview(b64);
        });
    }

    // PDF Download Form Submission
    downloadPdfBtn.addEventListener('click', async () => {
        const titleVal = dsTitle.value.trim();
        if (!titleVal) {
            alert('Please enter a product title.');
            return;
        }

        downloadPdfBtn.disabled = true;
        const origText = downloadPdfBtn.querySelector('span').textContent;
        downloadPdfBtn.querySelector('span').textContent = 'Generating...';

        try {
            const payload = {
                title: titleVal,
                price: dsPrice.value,
                original_price: dsOriginalPrice.value,
                product_url: dsUrl.value,
                overview: dsOverview.value,
                description: dsDescription.value,
                main_image: mainImageBase64,
                brand_logo: brandLogoBase64,
                gallery_images: galleryImages,
                hide_qr: !toggleQr.checked,
                hide_link: !toggleLink.checked,
                hide_price: !togglePrice.checked
            };

            const response = await fetch('{{ route("portal.datasheet.generate") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(payload)
            });

            if (!response.ok) {
                throw new Error('PDF Generation failed');
            }

            const blob = await response.blob();
            const link = document.createElement('a');
            link.href = window.URL.createObjectURL(blob);
            link.download = `datasheet-${titleVal.toLowerCase().replace(/[^a-z0-9]+/g, '-')}.pdf`;
            link.click();

        } catch (err) {
            console.error(err);
            alert('Failed to generate PDF. Please check server log.');
        } finally {
            downloadPdfBtn.disabled = false;
            downloadPdfBtn.querySelector('span').textContent = origText;
        }
    });

    // Close autocomplete on click outside
    document.addEventListener('click', (e) => {
        if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
            searchResults.classList.add('hidden');
        }
    });
});
</script>

@endsection
