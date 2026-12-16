@extends('admin.layout')

@section('breadcrumb', 'Add New Product')

@section('content')
<style>
    .ck-editor__editable {
        min-height: 200px;
    }
</style>
<form action="{{ route('portal.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="flex items-center justify-between mb-10">
        <div>
            <h2 class="text-3xl font-black text-gray-900 leading-none uppercase">Create Product</h2>
            <p class="text-gray-400 font-medium mt-2 text-sm">Fill in the details to add a new product to your inventory.</p>
        </div>
        <div class="flex gap-4">
            <a href="{{ route('portal.products') }}" class="px-6 py-3 bg-white border border-gray-200 text-gray-600 text-xs font-black uppercase tracking-widest rounded-xl hover:bg-gray-50 transition-all">Cancel</a>
            <button type="submit" class="px-6 py-3 bg-[#154992] text-white text-xs font-black uppercase tracking-widest rounded-xl hover:bg-blue-700 transition-all shadow-lg shadow-blue-200">Save Product</button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- LEFT COLUMN: BASIC INFO -->
        <div class="lg:col-span-2 space-y-8">
            
            <!-- BASIC INFO SECTION -->
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <h3 class="text-lg font-black text-gray-900 mb-6 uppercase tracking-tight flex items-center gap-2">
                    <span class="w-2 h-6 bg-blue-600 rounded-full"></span>
                    Basic Info
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Title</label>
                        <input type="text" name="title" id="product_title" required class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Slug (Optional)</label>
                        <input type="text" name="slug" id="product_slug" placeholder="auto-generated" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Unit</label>
                        <input type="text" name="unit" placeholder="e.g. pc, kg, box" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Purchased Price (د.أ.)</label>
                        <input type="number" step="0.01" name="purchased" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Selling Price (د.أ.) <span class="text-gray-400 font-normal lowercase">(optional if custom price text set)</span></label>
                        <input type="number" step="0.01" name="selling" id="selling_price_input" value="{{ old('selling') }}" placeholder="0.00" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest">Custom Price Display / WhatsApp Inquiry</label>
                            <button type="button" onclick="document.getElementById('price_text_input').value='Ask for price'; document.getElementById('selling_price_input').value='';" class="text-[9px] font-bold text-blue-600 hover:text-blue-800 uppercase tracking-wider bg-blue-50 px-2 py-0.5 rounded cursor-pointer transition-all">Set "Ask for price"</button>
                        </div>
                        <input type="text" name="price_text" id="price_text_input" value="{{ old('price_text') }}" placeholder="e.g. Ask for price, Call for price, Free Quote" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                        <p class="text-[10px] text-gray-400 mt-1">If filled, this text displays instead of a number and customers can click it to inquiry on WhatsApp directly.</p>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Offered Price (د.أ.)</label>
                        <input type="number" step="0.01" name="offered" value="{{ old('offered') }}" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest">Badge</label>
                            <div id="badge_preview" class="text-white text-[9px] font-black px-3 py-1 rounded-full bg-[#FF6600] hidden uppercase tracking-widest shadow-lg shadow-orange-200"></div>
                        </div>
                        <input type="text" name="badge" id="product_badge" placeholder="e.g. New, Hot" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                    </div>
                </div>
            </div>

            <!-- DESCRIPTION SECTION -->
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <h3 class="text-lg font-black text-gray-900 mb-6 uppercase tracking-tight flex items-center gap-2">
                    <span class="w-2 h-6 bg-purple-600 rounded-full"></span>
                    Description & Overview
                </h3>
                <div class="space-y-6">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Overview (Short Summary)</label>
                        <textarea name="overview" id="overview" class="tinymce-editor"></textarea>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Full Description</label>
                        <textarea name="description" id="description" class="tinymce-editor"></textarea>
                    </div>
                </div>
            </div>

            <!-- PRODUCT INFO & FEATURES -->
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <h3 class="text-lg font-black text-gray-900 mb-6 uppercase tracking-tight flex items-center gap-2">
                    <span class="w-2 h-6 bg-orange-600 rounded-full"></span>
                    Features & Specs
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Refundable</label>
                        <select name="refundable" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Warranty (Months)</label>
                        <input type="number" name="warranty" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                    </div>
                </div>
            </div>

            <!-- SEO SECTION -->
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <h3 class="text-lg font-black text-gray-900 mb-6 uppercase tracking-tight flex items-center gap-2">
                    <span class="w-2 h-6 bg-green-600 rounded-full"></span>
                    SEO Optimization
                </h3>
                <div class="space-y-6">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Meta Title</label>
                        <input type="text" name="meta_title" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Meta Keywords</label>
                        <input type="text" name="meta_keywords" placeholder="keyword1, keyword2" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Meta Description</label>
                        <textarea name="meta_description" rows="3" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold"></textarea>
                    </div>
                </div>
            </div>

            <!-- INVENTORY & VARIANTS -->
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-black text-gray-900 uppercase tracking-tight flex items-center gap-2">
                        <span class="w-2 h-6 bg-red-600 rounded-full"></span>
                        Product Variants & Pricing
                    </h3>
                    <button type="button" onclick="addVariantRow()" class="px-4 py-2 bg-gray-900 text-white text-[10px] font-black uppercase tracking-widest rounded-lg hover:bg-black transition-all flex items-center gap-2">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                        Add Variant
                    </button>
                </div>
                
                <p class="text-xs text-gray-400 mb-6 font-medium leading-relaxed">
                    Define different versions of your product (e.g. 8GB RAM vs 16GB RAM) with unique prices. 
                    The price will automatically update on the frontend when the user selects a variant.
                </p>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse" id="variants_table">
                        <thead>
                            <tr class="text-[10px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-50">
                                <th class="pb-4 pr-4">Attribute Values (e.g. 8GB, Blue)</th>
                                <th class="pb-4 pr-4 w-32">Price (د.أ.)</th>
                                <th class="pb-4 pr-4 w-32">SKU</th>
                                <th class="pb-4 pr-4 w-24">Stock</th>
                                <th class="pb-4 w-10"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            <!-- Variant rows will be added here -->
                        </tbody>
                    </table>
                </div>

                <div id="no_variants_msg" class="py-10 text-center border-2 border-dashed border-gray-100 rounded-2xl mt-4">
                    <p class="text-[10px] font-black text-gray-300 uppercase tracking-widest">No variants defined. Click "Add Variant" to start.</p>
                </div>

                <div class="pt-8 mt-8 border-t border-gray-50 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Base SKU (for main product)</label>
                        <input type="text" name="sku" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Base Quantity</label>
                        <input type="number" name="quantity" value="0" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                    </div>
                </div>
            </div>

        </div>

        <!-- RIGHT COLUMN: STATUS & SETTINGS -->
        <div class="space-y-8">
            
            <!-- IMAGE SECTION -->
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <h3 class="text-xs font-black text-gray-900 mb-6 uppercase tracking-widest">Main Product Image</h3>
                <div class="aspect-square bg-gray-50 border-2 border-dashed border-gray-200 rounded-2xl flex flex-col items-center justify-center p-6 text-center group hover:border-blue-400 transition-all cursor-pointer relative overflow-hidden" onclick="document.getElementById('product_image').click()">
                    <img id="preview" class="absolute inset-0 w-full h-full object-contain hidden">
                    <div id="upload_ui">
                        <svg class="w-10 h-10 text-gray-300 mb-4 group-hover:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h14a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                        <div class="text-xs font-bold text-gray-400 uppercase">Click to upload</div>
                    </div>
                    <input type="file" id="product_image" name="image" class="hidden" onchange="previewImage(this)">
                </div>
            </div>

            <!-- GALLERY SECTION -->
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <h3 class="text-xs font-black text-gray-900 mb-6 uppercase tracking-widest">Gallery Preview Images</h3>
                <div class="space-y-4">
                    <div class="p-4 bg-gray-50 border border-gray-100 rounded-xl">
                        <input type="file" name="images[]" multiple class="text-xs font-semibold text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-[10px] file:font-black file:uppercase file:bg-blue-50 file:text-blue-600 hover:file:bg-blue-100 transition-all">
                    </div>
                    <p class="text-[10px] text-gray-400 font-medium italic">You can select multiple files at once.</p>
                </div>
            </div>

            <!-- TAX & SHIPPING -->
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <h3 class="text-xs font-black text-gray-900 mb-6 uppercase tracking-widest">Rules & Status</h3>
                <div class="space-y-6">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Status</label>
                        <select name="status" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Category</label>
                        <select name="category_id" required class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                            <option value="">Select Category</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Brand</label>
                        <select name="brand_id" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                            <option value="">Select Brand</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}">{{ $brand->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Tax Rule</label>
                        <select name="tax_rule_id" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                            <option value="">None</option>
                            @foreach($tax_rules as $rule)
                                <option value="{{ $rule->id }}">{{ $rule->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Shipping Rule</label>
                        <select name="shipping_rule_id" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                            <option value="">None</option>
                            @foreach($shipping_rules as $rule)
                                <option value="{{ $rule->id }}">{{ $rule->title }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- TAGS & COLLECTIONS -->
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <h3 class="text-xs font-black text-gray-900 mb-6 uppercase tracking-widest">Marketing</h3>
                <div class="space-y-6">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Bundle Deal</label>
                        <select name="bundle_deal_id" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                            <option value="">None</option>
                            @foreach($bundle_deals as $deal)
                                <option value="{{ $deal->id }}">{{ $deal->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Tags</label>
                        <input type="text" name="tags" placeholder="comma separated" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                    </div>
                </div>
            </div>

        </div>

    </div>
</form>

<script src="https://cdn.ckeditor.com/ckeditor5/36.0.1/classic/ckeditor.js"></script>
<script>
    class MyUploadAdapter {
        constructor(loader) {
            this.loader = loader;
        }
        upload() {
            return this.loader.file
                .then(file => new Promise((resolve, reject) => {
                    this._initRequest();
                    this._initListeners(resolve, reject, file);
                    this._sendRequest(file);
                }));
        }
        abort() {
            if (this.xhr) {
                this.xhr.abort();
            }
        }
        _initRequest() {
            const xhr = this.xhr = new XMLHttpRequest();
            xhr.open('POST', '{{ route("portal.editor.upload") }}', true);
            xhr.withCredentials = true;
            xhr.setRequestHeader('X-CSRF-TOKEN', '{{ csrf_token() }}');
            xhr.responseType = 'json';
        }
        _initListeners(resolve, reject, file) {
            const xhr = this.xhr;
            const loader = this.loader;
            const genericErrorText = `Couldn't upload file: ${ file.name }.`;

            xhr.addEventListener('error', () => reject(genericErrorText));
            xhr.addEventListener('abort', () => reject());
            xhr.addEventListener('load', () => {
                const response = xhr.response;
                if (!response || response.error) {
                    const errorMsg = response && response.error ? (typeof response.error === 'string' ? response.error : response.error.message) : genericErrorText;
                    alert('Upload failed: ' + errorMsg);
                    return reject(errorMsg);
                }
                resolve({
                    default: response.url || response.location
                });
            });

            if (xhr.upload) {
                xhr.upload.addEventListener('progress', evt => {
                    if (evt.lengthComputable) {
                        loader.uploadTotal = evt.total;
                        loader.uploaded = evt.loaded;
                    }
                });
            }
        }
        _sendRequest(file) {
            const data = new FormData();
            data.append('file', file);
            this.xhr.send(data);
        }
    }

    function MyCustomUploadAdapterPlugin(editor) {
        editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
            return new MyUploadAdapter(loader);
        };
    }

    const editors = {};
    document.querySelectorAll('.tinymce-editor').forEach(el => {
        ClassicEditor
            .create(el, {
                extraPlugins: [MyCustomUploadAdapterPlugin],
                toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', '|', 'imageUpload', 'insertTable', 'undo', 'redo']
            })
            .then(editor => {
                editors[el.id] = editor;
            })
            .catch(error => {
                console.error(error);
            });
    });

    const attributes = @json($attributes);
    let variantCount = 0;

    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview').src = e.target.result;
                document.getElementById('preview').classList.remove('hidden');
                document.getElementById('upload_ui').classList.add('hidden');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function addVariantRow() {
        variantCount++;
        const tbody = document.querySelector('#variants_table tbody');
        document.getElementById('no_variants_msg').classList.add('hidden');
        
        let attrSelects = '';
        attributes.forEach(attr => {
            attrSelects += `
                <div class="flex flex-col gap-1 min-w-[120px]">
                    <span class="text-[9px] font-bold text-gray-400 uppercase tracking-tighter">${attr.title}</span>
                    <select name="variants[${variantCount}][attributes][]" class="w-full px-2 py-1.5 bg-gray-50 border border-gray-100 rounded text-[11px] font-bold outline-none focus:border-blue-500">
                        <option value="">None</option>
                        ${attr.values.map(v => `<option value="${v.id}">${v.title}</option>`).join('')}
                    </select>
                </div>
            `;
        });

        const row = document.createElement('tr');
        row.className = 'hover:bg-gray-50/50 transition-colors';
        row.innerHTML = `
            <td class="py-4 pr-4">
                <div class="flex flex-wrap gap-2">
                    ${attrSelects}
                </div>
            </td>
            <td class="py-4 pr-4">
                <input type="number" step="0.01" name="variants[${variantCount}][price]" placeholder="Price" class="w-full px-3 py-2 bg-gray-50 border border-gray-100 rounded-lg text-xs font-bold focus:border-blue-500 outline-none">
            </td>
            <td class="py-4 pr-4">
                <input type="text" name="variants[${variantCount}][sku]" placeholder="SKU" class="w-full px-3 py-2 bg-gray-50 border border-gray-100 rounded-lg text-xs font-bold focus:border-blue-500 outline-none">
            </td>
            <td class="py-4 pr-4">
                <input type="number" name="variants[${variantCount}][quantity]" value="0" class="w-full px-3 py-2 bg-gray-50 border border-gray-100 rounded-lg text-xs font-bold focus:border-blue-500 outline-none">
            </td>
            <td class="py-4 text-right">
                <button type="button" onclick="this.closest('tr').remove(); checkEmpty();" class="text-red-300 hover:text-red-500 transition-colors">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"></path></svg>
                </button>
            </td>
        `;
        tbody.appendChild(row);
    }

    // Auto-slug generation
    document.querySelector('input[name="title"]').addEventListener('input', function() {
        let slug = this.value.toLowerCase()
            .replace(/[^\w\s-]/g, '')
            .replace(/[\s_-]+/g, '-')
            .replace(/^-+|-+$/g, '');
        document.querySelector('input[name="slug"]').value = slug;
    });

    // Badge preview
    document.querySelector('input[name="badge"]').addEventListener('input', function() {
        const preview = document.getElementById('badge_preview');
        if (this.value) {
            preview.innerText = this.value;
            preview.classList.remove('hidden');
        } else {
            preview.classList.add('hidden');
        }
    });

    function checkEmpty() {
        const tbody = document.querySelector('#variants_table tbody');
        if (tbody.children.length === 0) {
            document.getElementById('no_variants_msg').classList.remove('hidden');
        }
    }
</script>
@endsection
