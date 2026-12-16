@extends('admin.layout')

@section('breadcrumb', 'Edit Product')

@section('content')
<style>
    .ck-editor__editable {
        min-height: 200px;
    }
</style>
<form action="{{ route('portal.products.update', array_merge(['id' => $product->id], request()->query())) }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="flex items-center justify-between mb-10">
        <div>
            <h2 class="text-3xl font-black text-gray-900 leading-none uppercase">Edit Product</h2>
            <p class="text-gray-400 font-medium mt-2 text-sm">Update the details of your existing product.</p>
        </div>
        <div class="flex gap-4">
            <a href="{{ route('portal.products', request()->query()) }}" class="px-6 py-3 bg-white border border-gray-200 text-gray-600 text-xs font-black uppercase tracking-widest rounded-xl hover:bg-gray-50 transition-all">Cancel</a>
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
                        <input type="text" name="title" value="{{ old('title', $product->title) }}" required class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Slug (Optional)</label>
                        <input type="text" name="slug" value="{{ old('slug', $product->slug) }}" placeholder="auto-generated" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Unit</label>
                        <input type="text" name="unit" value="{{ old('unit', $product->unit) }}" placeholder="e.g. pc, kg, box" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Purchased Price (د.أ.)</label>
                        <input type="number" step="0.01" name="purchased" value="{{ old('purchased', $product->purchased) }}" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Selling Price (د.أ.) <span class="text-gray-400 font-normal lowercase">(optional if custom price text set)</span></label>
                        <input type="number" step="0.01" name="selling" id="selling_price_input" value="{{ old('selling', $product->selling) }}" placeholder="0.00" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest">Custom Price Display / WhatsApp Inquiry</label>
                            <button type="button" onclick="document.getElementById('price_text_input').value='Ask for price'; document.getElementById('selling_price_input').value='';" class="text-[9px] font-bold text-blue-600 hover:text-blue-800 uppercase tracking-wider bg-blue-50 px-2 py-0.5 rounded cursor-pointer transition-all">Set "Ask for price"</button>
                        </div>
                        <input type="text" name="price_text" id="price_text_input" value="{{ old('price_text', $product->price_text) }}" placeholder="e.g. Ask for price, Call for price, Free Quote" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                        <p class="text-[10px] text-gray-400 mt-1">If filled, this text displays instead of a number and customers can click it to inquiry on WhatsApp directly.</p>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Offered Price (د.أ.)</label>
                        <input type="number" step="0.01" name="offered" value="{{ old('offered', $product->offered) }}" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Badge</label>
                        <input type="text" name="badge" value="{{ old('badge', $product->badge) }}" placeholder="e.g. New, Hot" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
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
                        <textarea name="overview" id="overview" class="tinymce-editor">{{ old('overview', $product->overview) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Full Description</label>
                        <textarea name="description" id="description" class="tinymce-editor">{{ old('description', $product->description) }}</textarea>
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
                        <input type="number" name="warranty" value="{{ old('warranty', $product->warranty) }}" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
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
                        <input type="text" name="meta_title" value="{{ old('meta_title', $product->meta_title) }}" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Meta Keywords</label>
                        <input type="text" name="meta_keywords" value="{{ old('meta_keywords', $product->meta_keywords) }}" placeholder="keyword1, keyword2" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Meta Description</label>
                        <textarea name="meta_description" rows="3" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">{{ old('meta_description', $product->meta_description) }}</textarea>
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
                            @foreach($product->variants as $index => $variant)
                                <tr class="hover:bg-gray-50/50 transition-colors" data-variant-id="{{ $variant->id }}">
                                    <td class="py-4 pr-4">
                                        <div class="flex flex-wrap gap-2">
                                            @foreach($attributes as $attr)
                                                <div class="flex flex-col gap-1 min-w-[120px]">
                                                    <span class="text-[9px] font-bold text-gray-400 uppercase tracking-tighter">{{ $attr->title }}</span>
                                                    <select name="existing_variants[{{ $variant->id }}][attributes][]" class="w-full px-2 py-1.5 bg-gray-50 border border-gray-100 rounded text-[11px] font-bold outline-none focus:border-blue-500">
                                                        <option value="">None</option>
                                                        @foreach($attr->values as $v)
                                                            <option value="{{ $v->id }}" {{ in_array($v->id, $variant->inventory_attributes->pluck('attribute_value_id')->toArray()) ? 'selected' : '' }}>{{ $v->title }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="py-4 pr-4">
                                        <input type="number" step="0.01" name="existing_variants[{{ $variant->id }}][price]" value="{{ $variant->price }}" class="w-full px-3 py-2 bg-gray-50 border border-gray-100 rounded-lg text-xs font-bold focus:border-blue-500 outline-none">
                                    </td>
                                    <td class="py-4 pr-4">
                                        <input type="text" name="existing_variants[{{ $variant->id }}][sku]" value="{{ $variant->sku }}" class="w-full px-3 py-2 bg-gray-50 border border-gray-100 rounded-lg text-xs font-bold focus:border-blue-500 outline-none">
                                    </td>
                                    <td class="py-4 pr-4">
                                        <input type="number" name="existing_variants[{{ $variant->id }}][quantity]" value="{{ $variant->stock }}" class="w-full px-3 py-2 bg-gray-50 border border-gray-100 rounded-lg text-xs font-bold focus:border-blue-500 outline-none">
                                    </td>
                                    <td class="py-4 text-right">
                                        <button type="button" onclick="this.closest('tr').remove(); checkEmpty();" class="text-red-300 hover:text-red-500 transition-colors">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"></path></svg>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($product->variants->count() == 0)
                <div id="no_variants_msg" class="py-10 text-center border-2 border-dashed border-gray-100 rounded-2xl mt-4">
                    <p class="text-[10px] font-black text-gray-300 uppercase tracking-widest">No variants defined. Click "Add Variant" to start.</p>
                </div>
                @endif

                <div class="pt-8 mt-8 border-t border-gray-50 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Base SKU (for main product)</label>
                        <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Base Quantity</label>
                        <input type="number" name="quantity" value="{{ old('quantity', $product->quantity) }}" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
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
                    @if($product->image)
                        <img id="preview" src="/uploads/{{ $product->image }}" class="absolute inset-0 w-full h-full object-contain">
                        <div id="upload_ui" class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all">
                            <div class="text-[10px] font-black text-white uppercase tracking-widest">Change Image</div>
                        </div>
                    @else
                        <img id="preview" class="absolute inset-0 w-full h-full object-contain hidden">
                        <div id="upload_ui">
                            <svg class="w-10 h-10 text-gray-300 mb-4 group-hover:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h14a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                            <div class="text-xs font-bold text-gray-400 uppercase">Click to upload</div>
                        </div>
                    @endif
                    <input type="file" id="product_image" name="image" class="hidden" onchange="previewImage(this)">
                </div>
            </div>

            <!-- GALLERY SECTION -->
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <h3 class="text-xs font-black text-gray-900 mb-6 uppercase tracking-widest">Gallery Preview Images</h3>
                
                @if($product->product_images && $product->product_images->count() > 0)
                <div class="grid grid-cols-4 gap-4 mb-6">
                    @foreach($product->product_images as $img)
                        <div class="relative group aspect-square rounded-xl overflow-hidden border border-gray-100">
                            <img src="/uploads/{{ $img->image }}" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-all flex items-center justify-center">
                                <button type="button" onclick="deleteGalleryImage({{ $img->id }})" class="p-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-all" title="Delete image">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
                @endif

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
                            <option value="1" {{ $product->status == 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ $product->status == 0 ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Category</label>
                        <select name="category_id" required class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                            <option value="">Select Category</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Brand</label>
                        <select name="brand_id" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                            <option value="">Select Brand</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" {{ $product->brand_id == $brand->id ? 'selected' : '' }}>{{ $brand->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Tax Rule</label>
                        <select name="tax_rule_id" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                            <option value="">None</option>
                            @foreach($tax_rules as $rule)
                                <option value="{{ $rule->id }}" {{ $product->tax_rule_id == $rule->id ? 'selected' : '' }}>{{ $rule->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Shipping Rule</label>
                        <select name="shipping_rule_id" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                            <option value="">None</option>
                            @foreach($shipping_rules as $rule)
                                <option value="{{ $rule->id }}" {{ $product->shipping_rule_id == $rule->id ? 'selected' : '' }}>{{ $rule->title }}</option>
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
                                <option value="{{ $deal->id }}" {{ $product->bundle_deal_id == $deal->id ? 'selected' : '' }}>{{ $deal->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Tags</label>
                        <input type="text" name="tags" value="{{ old('tags', $product->tags) }}" placeholder="comma separated" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
                    </div>
                </div>
            </div>

        </div>

    </div>
</form>

<!-- HIDDEN DELETE FORM -->
<form id="delete-image-form" method="POST" class="hidden">
    @csrf
    @method('DELETE')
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
                console.log('Upload Response:', response);
                if (!response || response.error) {
                    const errorMsg = response && response.error ? (typeof response.error === 'string' ? response.error : response.error.message) : genericErrorText;
                    console.error('Upload Error:', errorMsg);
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
        const noMsg = document.getElementById('no_variants_msg');
        if (noMsg) noMsg.classList.add('hidden');
        
        let attrSelects = '';
        attributes.forEach(attr => {
            attrSelects += `
                <div class="flex flex-col gap-1 min-w-[120px]">
                    <span class="text-[9px] font-bold text-gray-400 uppercase tracking-tighter">${attr.title}</span>
                    <select name="new_variants[${variantCount}][attributes][]" class="w-full px-2 py-1.5 bg-gray-50 border border-gray-100 rounded text-[11px] font-bold outline-none focus:border-blue-500">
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
                <input type="number" step="0.01" name="new_variants[${variantCount}][price]" placeholder="Price" class="w-full px-3 py-2 bg-gray-50 border border-gray-100 rounded-lg text-xs font-bold focus:border-blue-500 outline-none">
            </td>
            <td class="py-4 pr-4">
                <input type="text" name="new_variants[${variantCount}][sku]" placeholder="SKU" class="w-full px-3 py-2 bg-gray-50 border border-gray-100 rounded-lg text-xs font-bold focus:border-blue-500 outline-none">
            </td>
            <td class="py-4 pr-4">
                <input type="number" name="new_variants[${variantCount}][quantity]" value="0" class="w-full px-3 py-2 bg-gray-50 border border-gray-100 rounded-lg text-xs font-bold focus:border-blue-500 outline-none">
            </td>
            <td class="py-4 text-right">
                <button type="button" onclick="this.closest('tr').remove(); checkEmpty();" class="text-red-300 hover:text-red-500 transition-colors">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"></path></svg>
                </button>
            </td>
        `;
        tbody.appendChild(row);
    }

    function checkEmpty() {
        const tbody = document.querySelector('#variants_table tbody');
        const noMsg = document.getElementById('no_variants_msg');
        if (tbody.children.length === 0 && noMsg) {
            noMsg.classList.remove('hidden');
        }
    }

    function deleteGalleryImage(id) {
        if (confirm('Are you sure you want to delete this image?')) {
            const form = document.getElementById('delete-image-form');
            form.action = "{{ url('portal/products/image-delete') }}/" + id;
            form.submit();
        }
    }
</script>
@endsection
