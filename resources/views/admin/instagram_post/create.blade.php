@extends('admin.layout')

@section('breadcrumb', 'Brands / Create Instagram Post')

@section('content')

<div class="mb-6">
    <a href="{{ route('portal.brands') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-gray-500 hover:text-[#154992] transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
        Back to Brands
    </a>
</div>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
    <div>
        <h2 class="text-3xl font-black text-gray-900 leading-none uppercase">Create Instagram Post</h2>
        <p class="text-gray-400 font-medium mt-2 text-sm">Search a product to load your website data into a styled Instagram graphic.</p>
    </div>
    <button type="button" id="save-post-btn" class="px-8 py-3.5 bg-[#154992] text-white text-xs font-black uppercase tracking-widest rounded-xl hover:bg-blue-700 transition-all shadow-lg shadow-blue-200 flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
        Save Post
    </button>
</div>

<div class="max-w-3xl mb-6">
    <label for="product-name-input" class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Product Name</label>
    <input type="text" id="product-name-input" placeholder="Enter product name manually or search below..."
           class="w-full px-4 py-4 bg-white border border-gray-100 rounded-2xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-[#154992] transition-all font-bold text-gray-900 shadow-sm">
</div>

<div class="max-w-3xl mb-8">
    <label for="product-search" class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Search Product (from website)</label>
    <div class="relative">
        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
        </div>
        <input type="text" id="product-search" placeholder="Type product name, slug, or tags..."
               class="w-full pl-12 pr-4 py-4 bg-white border border-gray-100 rounded-2xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-[#154992] transition-all font-semibold shadow-sm">
        <div id="search-results" class="hidden absolute left-0 right-0 mt-2 bg-white border border-gray-100 rounded-2xl shadow-xl z-50 max-h-64 overflow-y-auto divide-y divide-gray-50"></div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start w-full">
    <!-- Left Column: Canvas Preview -->
    <div class="w-full lg:col-span-7 xl:col-span-6 max-w-[650px]" id="post-canvas-shell">
        <div id="post-canvas-sizer">
        <div id="post-canvas" class="post-outer-frame">

        <div class="post-inner-card">
            <div id="post-bg-image-layer" class="post-bg-image-layer hidden"></div>
            <div class="post-halftone"></div>

            {{-- Header --}}
            <div class="post-header">
                <div class="post-header-logo relative cursor-pointer">
                    <input type="file" id="site-logo-input" accept="image/*" class="capture-chrome absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                    @if($siteLogoUrl)
                        <img id="site-logo-img" src="{{ $siteLogoUrl }}" alt="{{ $siteSetting->site_name ?? 'Ammar Al-Saadi' }}" class="post-site-logo">
                    @else
                        <div class="post-site-logo-fallback">{{ $siteSetting->site_name ?? 'Ammar Al-Saadi' }}</div>
                    @endif
                </div>
                <div class="post-header-center post-header-sticker relative cursor-pointer">
                    <input type="file" id="sticker-input" accept="image/*" class="capture-chrome absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                    <img id="sticker-img" src="" alt="" class="post-sticker-img hidden">
                    <div id="sticker-placeholder" class="post-sticker-fallback">STICKER</div>
                </div>
                <div class="post-header-brand relative cursor-pointer">
                    <input type="file" id="brand-header-input" accept="image/*" class="capture-chrome absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                    <img id="brand-header-logo" src="" alt="" class="post-brand-header-img hidden">
                    <div id="brand-header-placeholder" class="post-brand-header-fallback">BRAND</div>
                </div>
            </div>

            {{-- Product name --}}
            <div class="post-product-name-wrap">
                <div id="product-name-display"
                     class="post-product-name"
                     contenteditable="true"
                     data-placeholder="Product name"></div>
            </div>

            {{-- Product + Overview row --}}
            <div class="post-photos-row">
                <div class="post-photo-col post-photo-col--product">
                    <div id="product-photo-wrap" class="photo-frame post-photo-frame">
                        <input type="file" id="product-photo-input" accept="image/*" class="capture-chrome absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                        <img id="product-photo-preview" src="" alt="Product" class="hidden post-photo-img">
                        <div id="product-photo-placeholder" class="photo-placeholder post-photo-placeholder">
                            <span>Product</span>
                        </div>
                    </div>
                </div>
                <div class="post-photo-col post-photo-col--overview">
                    <div id="overview-content"
                         class="post-overview overview-html-wrap"
                         contenteditable="true"
                         data-placeholder="Product overview will appear here..."></div>
                </div>
            </div>

            <!-- Contour Border Line SVG -->
            <svg class="post-contour-border-svg" viewBox="0 0 1000 1000" preserveAspectRatio="none">
                <path class="contour-path" d="M 40,20 L 960,20 A 20,20 0 0,1 980,40 L 980,960 A 20,20 0 0,1 960,980 L 710,980 L 650,910 L 350,910 L 290,980 L 40,980 A 20,20 0 0,1 20,960 L 20,40 A 20,20 0 0,1 40,20 Z" stroke-linejoin="round" stroke-linecap="round" />
            </svg>

            {{-- Footer --}}
            <div class="post-footer">
                <div class="post-social post-hidden">
                    <div class="post-social-icon post-social-icon--instagram" title="Instagram">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </div>
                    <div class="post-social-icon post-social-icon--whatsapp" title="WhatsApp">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.513 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.6.95 3.447 1.451 5.346 1.452 5.482 0 9.944-4.461 9.948-9.945.002-2.656-1.03-5.153-2.906-7.03C17.158 1.753 14.668.72 12.008.72c-5.486 0-9.946 4.463-9.95 9.948-.002 1.996.522 3.948 1.52 5.679L2.598 21.14l4.049-1.986zm11.387-5.464c-.307-.154-1.817-.897-2.097-1-.28-.103-.483-.154-.686.154-.203.308-.787.994-.965 1.199-.177.205-.355.23-.662.077-.307-.155-1.299-.479-2.474-1.527-.915-.817-1.533-1.828-1.713-2.137-.18-.308-.02-.475.134-.629.138-.138.307-.359.462-.539.154-.18.205-.308.308-.514.102-.206.051-.385-.026-.539-.077-.154-.686-1.656-.939-2.272-.247-.594-.499-.513-.686-.523-.177-.01-.38-.01-.583-.01-.203 0-.533.076-.813.384-.28.308-1.068 1.043-1.068 2.545 0 1.502 1.09 2.953 1.242 3.158.152.205 2.146 3.277 5.197 4.594.725.313 1.291.5 1.735.641.727.23 1.39.199 1.912.122.583-.085 1.817-.743 2.072-1.46.254-.718.254-1.334.178-1.46-.077-.128-.28-.205-.588-.359z"/></svg>
                    </div>
                </div>
                <div class="post-bottom-tab">
                    <div class="post-website" contenteditable="true">WWW.AL-SAADI SHOPSHOP.COM</div>
                    <div class="post-call post-hidden" contenteditable="true">
                        CALL US: <span id="post-phone">+962 7 8268 3333</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

    <!-- Right Column: Control Sidebar -->
    <div class="w-full lg:col-span-5 xl:col-span-6 bg-white border border-gray-100 rounded-3xl p-6 shadow-sm flex flex-col gap-6">
        <div>
            <h3 class="text-lg font-black text-gray-900 uppercase tracking-wider">Customize Post</h3>
            <p class="text-xs text-gray-400 font-medium">Fine-tune text sizes, visibility, and colors.</p>
        </div>

        <div class="divide-y divide-gray-100">
            <!-- Visibility Section -->
            <div class="py-4 first:pt-0">
                <h4 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Visibility</h4>
                <div class="grid grid-cols-2 gap-3">
                    <label class="flex items-center gap-2 text-xs font-bold text-gray-600 cursor-pointer">
                        <input type="checkbox" id="toggle-logo-site" checked class="rounded text-[#154992] focus:ring-[#154992]"> Site Logo
                    </label>
                    <label class="flex items-center gap-2 text-xs font-bold text-gray-600 cursor-pointer">
                        <input type="checkbox" id="toggle-logo-brand" checked class="rounded text-[#154992] focus:ring-[#154992]"> Brand Logo
                    </label>
                    <label class="flex items-center gap-2 text-xs font-bold text-gray-600 cursor-pointer">
                        <input type="checkbox" id="toggle-sticker" class="rounded text-[#154992] focus:ring-[#154992]"> Sticker
                    </label>
                    <label class="flex items-center gap-2 text-xs font-bold text-gray-600 cursor-pointer">
                        <input type="checkbox" id="toggle-category" class="rounded text-[#154992] focus:ring-[#154992]"> Category
                    </label>
                    <label class="flex items-center gap-2 text-xs font-bold text-gray-600 cursor-pointer">
                        <input type="checkbox" id="toggle-title" checked class="rounded text-[#154992] focus:ring-[#154992]"> Product Title
                    </label>
                    <label class="flex items-center gap-2 text-xs font-bold text-gray-600 cursor-pointer">
                        <input type="checkbox" id="toggle-photo" checked class="rounded text-[#154992] focus:ring-[#154992]"> Product Photo
                    </label>
                    <label class="flex items-center gap-2 text-xs font-bold text-gray-600 cursor-pointer">
                        <input type="checkbox" id="toggle-overview" checked class="rounded text-[#154992] focus:ring-[#154992]"> Overview List
                    </label>
                    <label class="flex items-center gap-2 text-xs font-bold text-gray-600 cursor-pointer">
                        <input type="checkbox" id="toggle-website" checked class="rounded text-[#154992] focus:ring-[#154992]"> Website URL
                    </label>
                    <label class="flex items-center gap-2 text-xs font-bold text-gray-600 cursor-pointer">
                        <input type="checkbox" id="toggle-call" class="rounded text-[#154992] focus:ring-[#154992]"> Call Us text
                    </label>
                    <label class="flex items-center gap-2 text-xs font-bold text-gray-600 cursor-pointer">
                        <input type="checkbox" id="toggle-socials" class="rounded text-[#154992] focus:ring-[#154992]"> Socials
                    </label>
                    <label class="flex items-center gap-2 text-xs font-bold text-gray-600 cursor-pointer">
                        <input type="checkbox" id="toggle-border" checked class="rounded text-[#154992] focus:ring-[#154992]"> Border Line
                    </label>
                </div>
            </div>

            <!-- Typography & Sizes -->
            <div class="py-4">
                <h4 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Sizing</h4>
                
                <div class="flex flex-col gap-4">
                    <!-- Title Font Size -->
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <span class="text-xs font-bold text-gray-700">Product Title Size</span>
                            <span id="val-size-title" class="text-xs font-black text-[#154992]">34px</span>
                        </div>
                        <input type="range" id="size-title" min="18" max="50" value="34" class="w-full h-1 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-[#154992]">
                    </div>

                    <!-- Category Font Size -->
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <span class="text-xs font-bold text-gray-700">Category Size</span>
                            <span id="val-size-category" class="text-xs font-black text-[#154992]">25px</span>
                        </div>
                        <input type="range" id="size-category" min="12" max="40" value="25" class="w-full h-1 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-[#154992]">
                    </div>

                    <!-- Overview Font Size -->
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <span class="text-xs font-bold text-gray-700">Overview Size</span>
                            <span id="val-size-overview" class="text-xs font-black text-[#154992]">22px</span>
                        </div>
                        <input type="range" id="size-overview" min="12" max="32" value="22" class="w-full h-1 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-[#154992]">
                    </div>

                    <!-- Footer Text Size -->
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <span class="text-xs font-bold text-gray-700">Footer Text Size</span>
                            <span id="val-size-footer" class="text-xs font-black text-[#154992]">20px</span>
                        </div>
                        <input type="range" id="size-footer" min="12" max="32" value="20" class="w-full h-1 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-[#154992]">
                    </div>

                    <!-- Logos size -->
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <span class="text-xs font-bold text-gray-700">Logos Max Height</span>
                            <span id="val-size-logos" class="text-xs font-black text-[#154992]">68px</span>
                        </div>
                        <input type="range" id="size-logos" min="30" max="100" value="68" class="w-full h-1 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-[#154992]">
                    </div>

                    <!-- Sticker size -->
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <span class="text-xs font-bold text-gray-700">Sticker Size</span>
                            <span id="val-size-sticker" class="text-xs font-black text-[#154992]">120px</span>
                        </div>
                        <input type="range" id="size-sticker" min="40" max="260" value="120" class="w-full h-1 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-[#154992]">
                    </div>
                </div>
            </div>

            <!-- Design Colors -->
            <div class="py-4 last:pb-0">
                <h4 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Colors & Glows</h4>
                <div class="flex flex-col gap-4">
                    <!-- Text Colors -->
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-bold text-gray-700">Text & Title Color</span>
                        <input type="color" id="color-text" value="#ffffff" class="w-8 h-8 rounded-lg cursor-pointer border border-gray-200 bg-transparent">
                    </div>

                    <!-- Category Color -->
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-bold text-gray-700">Category Color</span>
                        <input type="color" id="color-category" value="#ffffff" class="w-8 h-8 rounded-lg cursor-pointer border border-gray-200 bg-transparent">
                    </div>

                    <!-- Border Line Color -->
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-bold text-gray-700">Border Line Color</span>
                        <input type="color" id="color-border" value="#1d5fb8" class="w-8 h-8 rounded-lg cursor-pointer border border-gray-200 bg-transparent">
                    </div>

                    <!-- Glow 1 (Top Right) -->
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-bold text-gray-700">Glow Color 1 (Top-Right)</span>
                        <input type="color" id="color-glow-1" value="#1a5ab9" class="w-8 h-8 rounded-lg cursor-pointer border border-gray-200 bg-transparent">
                    </div>

                    <!-- Glow 2 (Bottom Left) -->
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-bold text-gray-700">Glow Color 2 (Bottom-Left)</span>
                        <input type="color" id="color-glow-2" value="#174fa7" class="w-8 h-8 rounded-lg cursor-pointer border border-gray-200 bg-transparent">
                    </div>

                    <!-- Main Background -->
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-bold text-gray-700">Base Card Color</span>
                        <input type="color" id="color-bg" value="#0c2b5e" class="w-8 h-8 rounded-lg cursor-pointer border border-gray-200 bg-transparent">
                    </div>

                    <!-- Custom Background Image -->
                    <div class="pt-2 border-t border-gray-50 flex flex-col gap-2">
                        <span class="text-xs font-bold text-gray-700 block">Custom Background Image</span>
                        <input type="file" id="bg-image-input" accept="image/*" class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-[#154992] hover:file:bg-blue-100 cursor-pointer">
                        <button type="button" id="remove-bg-image" class="text-[10px] font-black text-red-500 hover:text-red-700 uppercase tracking-widest hidden text-left">Remove Background Image</button>
                    </div>

                    <!-- Background Presets -->
                    <div class="pt-2 border-t border-gray-50">
                        <span class="text-xs font-bold text-gray-700 block mb-2">Background Presets</span>
                        <div class="grid grid-cols-2 gap-2">
                            <button type="button" class="preset-btn px-2 py-1.5 text-[9px] font-black uppercase rounded-lg border border-gray-200 hover:bg-gray-50 active:bg-gray-100 transition-colors text-center" data-bg="#0c2b5e" data-glow1="#1a5ab9" data-glow2="#174fa7" data-border="#1d5fb8">Studio Blue</button>
                            <button type="button" class="preset-btn px-2 py-1.5 text-[9px] font-black uppercase rounded-lg border border-gray-200 hover:bg-gray-50 active:bg-gray-100 transition-colors text-center" data-bg="#0b1329" data-glow1="#004cff" data-glow2="#152e92" data-border="#00c3ff">Tech Navy</button>
                            <button type="button" class="preset-btn px-2 py-1.5 text-[9px] font-black uppercase rounded-lg border border-gray-200 hover:bg-gray-50 active:bg-gray-100 transition-colors text-center" data-bg="#18181b" data-glow1="#3f3f46" data-glow2="#18181b" data-border="#555555">Charcoal</button>
                            <button type="button" class="preset-btn px-2 py-1.5 text-[9px] font-black uppercase rounded-lg border border-gray-200 hover:bg-gray-50 active:bg-gray-100 transition-colors text-center" data-bg="#12072b" data-glow1="#8b5cf6" data-glow2="#ec4899" data-border="#8b5cf6">Cyber Purple</button>
                            <button type="button" class="preset-btn px-2 py-1.5 text-[9px] font-black uppercase rounded-lg border border-gray-200 hover:bg-gray-50 active:bg-gray-100 transition-colors text-center" data-bg="#022c22" data-glow1="#10b981" data-glow2="#065f46" data-border="#10b981">Dark Emerald</button>
                            <button type="button" class="preset-btn px-2 py-1.5 text-[9px] font-black uppercase rounded-lg border border-gray-200 hover:bg-gray-50 active:bg-gray-100 transition-colors text-center" data-bg="#2b0f1a" data-glow1="#ff5e62" data-glow2="#ff9966" data-border="#ff5e62">Sunset Glow</button>
                            <button type="button" class="preset-btn px-2 py-1.5 text-[9px] font-black uppercase rounded-lg border border-gray-200 hover:bg-gray-50 active:bg-gray-100 transition-colors text-center" data-bg="#190e38" data-glow1="#7952b3" data-glow2="#3d1e6d" data-border="#7952b3">Royal Purple</button>
                            <button type="button" class="preset-btn px-2 py-1.5 text-[9px] font-black uppercase rounded-lg border border-gray-200 hover:bg-gray-50 active:bg-gray-100 transition-colors text-center" data-bg="#2a080c" data-glow1="#d90429" data-glow2="#ef233c" data-border="#d90429">Premium Red</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    #post-canvas-shell {
        width: 100%;
    }

    /* Fixed 1080x1080 design surface, visually scaled down so the
       preview always shows the exact full-ratio output (never cropped). */
    #post-canvas-sizer {
        position: relative;
        width: 100%;
        height: calc(1080px * var(--preview-scale, 0.5));
        overflow: hidden;
        border-radius: 22px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.15);
    }
    #post-canvas {
        width: 1080px !important;
        height: 1080px !important;
        transform: scale(var(--preview-scale, 0.5));
        transform-origin: top left;
    }

    .post-outer-frame {
        background-color: transparent;
        padding: 0;
        border-radius: 22px;
        box-shadow: none;
    }

    .post-inner-card {
        position: relative;
        width: 100%;
        height: 100%;
        border-radius: 22px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        background-color: var(--bg-color, #0c2b5e);
        background-image: 
            radial-gradient(circle at 50% 50%, var(--glow-color-1, #1a5ab9) 0%, transparent 60%),
            radial-gradient(ellipse at 50% 85%, var(--glow-color-2, #174fa7) 0%, transparent 50%),
            linear-gradient(135deg, var(--bg-color, #0c2b5e) 0%, #061836 100%);
        color: #ffffff;
        font-family: 'Inter', sans-serif;
        padding-bottom: 110px;
    }
    .post-contour-border-svg {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 4;
    }
    .contour-path {
        stroke: var(--border-color, #1d5fb8);
        stroke-width: 2.5px;
        fill: none;
        transition: stroke 0.3s;
    }
    .post-bg-image-layer {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        z-index: 0;
    }

    .post-halftone {
        position: absolute;
        inset: 0;
        pointer-events: none;
        z-index: 0;
        opacity: 0.18;
        background-image: radial-gradient(circle, rgba(0,0,0,0.55) 1px, transparent 1px);
        background-size: 8px 8px;
        mask-image: linear-gradient(135deg, transparent 40%, black 85%);
        -webkit-mask-image: linear-gradient(135deg, transparent 40%, black 85%);
    }

    .post-header,
    .post-product-name-wrap,
    .post-overview-wrap,
    .post-photos-row,
    .post-footer {
        position: relative;
        z-index: 1;
    }

    .post-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        padding: 22px 24px 10px;
        gap: 10px;
    }

    .post-header-logo {
        flex: 1;
        display: flex;
        justify-content: flex-start;
        align-items: center;
        min-width: 0;
    }
    .post-site-logo {
        max-height: var(--logos-size, 68px);
        max-width: 100%;
        width: auto;
        object-fit: contain;
        border-radius: 10px;
        padding: 4px 8px;
        mix-blend-mode: multiply;
    }
    .post-site-logo-fallback {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        line-height: 1.2;
    }

    .post-header-center {
        flex: 0 0 auto;
        text-align: center;
        max-width: none;
        margin: 0 auto;
    }
    .post-sticker-img {
        height: var(--sticker-size, 120px);
        width: auto;
        max-width: none;
        object-fit: contain;
        border-radius: 10px;
        mix-blend-mode: multiply;
    }
    .post-sticker-fallback {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.08em;
        opacity: 0.5;
    }
    .post-header-sticker:hover .post-sticker-fallback {
        opacity: 0.85;
    }
    .post-category {
        font-size: var(--category-size, 25px);
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        line-height: 1.1;
        text-shadow: 0 2px 8px rgba(0,0,0,0.15);
        color: var(--category-color, #ffffff);
        outline: none;
        display: inline-block;
        min-width: 20px;
    }
    .post-category:empty:before {
        content: attr(data-placeholder);
        opacity: 0.4;
    }

    .post-header-brand {
        flex: 1;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        min-width: 0;
    }
    .post-brand-header-img {
        max-height: var(--logos-size, 68px);
        max-width: 100%;
        object-fit: contain;
        border-radius: 10px;
        padding: 4px 8px;
        mix-blend-mode: multiply;
    }
    .post-brand-header-fallback {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.08em;
        opacity: 0.5;
    }

    .post-product-name-wrap { padding: 24px 28px 16px; }
    .post-product-name {
        font-size: var(--title-size, 34px);
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: 0.02em;
        line-height: 1.15;
        text-align: center;
        text-shadow: 0 2px 10px rgba(0,0,0,0.18);
        color: var(--text-color, #ffffff);
        outline: none;
        min-height: 1.2em;
    }
    .post-product-name:empty:before {
        content: attr(data-placeholder);
        opacity: 0.4;
    }

    .post-overview {
        font-size: var(--overview-size, 22px);
        line-height: 1.7;
        color: var(--text-color, #ffffff);
        outline: none;
        max-height: 100%;
        text-align: left;
    }
    .post-overview:empty:before {
        content: attr(data-placeholder);
        opacity: 0.35;
    }

    .overview-html-wrap ul { list-style: none; margin: 0; padding: 0; }
    .overview-html-wrap li {
        font-size: var(--overview-size, 22px);
        margin-bottom: 8px;
        line-height: 1.6;
        padding-left: 12px;
        text-indent: -12px;
        color: var(--text-color, #ffffff);
        text-align: left;
    }
    .overview-html-wrap li::before {
        content: "•";
        color: #fde68a;
        font-weight: bold;
        margin-right: 8px;
    }
    .overview-html-wrap p {
        font-size: var(--overview-size, 22px);
        margin: 0 0 8px 0;
        color: var(--text-color, #ffffff);
        text-align: left;
    }

    .post-photos-row {
        display: flex;
        align-items: stretch;
        gap: 24px;
        padding: 12px 28px 20px;
        min-height: 0;
        flex: 1;
    }
    .post-photo-col--product {
        flex: 1.4;
        min-width: 0;
    }
    .post-photo-col--overview {
        flex: 1;
        min-width: 0;
        padding: 16px 16px 16px 8px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-height: 150px;
    }

    .post-photo-frame {
        position: relative;
        width: 100%;
        height: 100%;
        aspect-ratio: 1 / 1;
        min-height: 150px;
        background: rgba(255,255,255,0.12);
        border: 2px dashed rgba(255,255,255,0.35);
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    .post-photo-frame:has(img:not(.hidden)) {
        background: transparent !important;
        border: none !important;
    }
    .post-photo-frame:hover {
        border-color: rgba(255,255,255,0.65);
        background: rgba(255,255,255,0.18);
    }
    .post-photo-img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        padding: 0px;
        mix-blend-mode: multiply;
    }
    .post-photo-img--brand {
        padding: 10px;
        background: rgba(255,255,255,0.92);
        border-radius: 12px;
        max-height: calc(100% - 16px);
    }
    .post-photo-placeholder {
        color: rgba(255,255,255,0.45);
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        pointer-events: none;
    }

    .post-footer {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 120px;
        display: flex;
        align-items: center;
        padding: 0 40px 24px;
        z-index: 10;
        pointer-events: none;
    }
    .post-social {
        display: flex;
        align-items: center;
        gap: 8px;
        pointer-events: auto;
    }
    .post-social-icon {
        width: 54px;
        height: 54px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    .post-social-icon--instagram {
        background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
    }
    .post-social-icon--whatsapp {
        background: #25d366;
    }
    .post-social-icon--call {
        background: #10b981;
    }
    .post-social-icon svg {
        width: 26px;
        height: 26px;
        color: white;
    }
    .post-bottom-tab {
        position: absolute;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        background-color: transparent;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        width: 300px;
        height: 60px;
        z-index: 11;
        pointer-events: auto;
        text-align: center;
    }
    .post-website {
        font-size: var(--footer-size, 20px);
        font-weight: 900;
        letter-spacing: 0.04em;
        text-shadow: 0 2px 6px rgba(0,0,0,0.15);
        color: var(--text-color, #ffffff);
        outline: none;
        white-space: nowrap;
        line-height: 1.2;
    }
    .post-call {
        font-size: calc(var(--footer-size, 20px) * 0.8);
        font-weight: 900;
        letter-spacing: 0.04em;
        text-shadow: 0 2px 6px rgba(0,0,0,0.15);
        color: var(--text-color, #ffffff);
        outline: none;
        white-space: nowrap;
        line-height: 1.2;
        margin-top: 2px;
    }

    .exporting .post-outer-frame,
    .exporting {
        border-radius: 0;
        box-shadow: none;
        padding: 0;
    }
    .exporting .post-inner-card {
        border-radius: 0;
    }
    .exporting .capture-chrome { display: none !important; }
    .exporting .photo-frame {
        border: none !important;
        background: transparent !important;
    }
    #post-canvas.exporting .photo-placeholder { display: none !important; }
    .post-hidden { display: none !important; }
</style>

<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('product-search');
    const searchResults = document.getElementById('search-results');
    const productNameInput = document.getElementById('product-name-input');
    const productNameDisplay = document.getElementById('product-name-display');
    const overviewContent = document.getElementById('overview-content');
    const categoryDisplay = null; // replaced by sticker upload slot
    const brandBadge = document.getElementById('brand-badge');
    const brandHeaderLogo = document.getElementById('brand-header-logo');
    const brandHeaderPlaceholder = document.getElementById('brand-header-placeholder');
    const productPreview = document.getElementById('product-photo-preview');
    const productPlaceholder = document.getElementById('product-photo-placeholder');
    const brandPreview = document.getElementById('brand-photo-preview');
    const brandPlaceholder = document.getElementById('brand-photo-placeholder');
    const productPhotoInput = document.getElementById('product-photo-input');
    const brandPhotoInput = document.getElementById('brand-photo-input');
    const savePostBtn = document.getElementById('save-post-btn');
    const postCanvas = document.getElementById('post-canvas');
    const siteLogoImg = document.getElementById('site-logo-img');
    const siteLogoInput = document.getElementById('site-logo-input');
    const brandHeaderInput = document.getElementById('brand-header-input');
    const stickerInput = document.getElementById('sticker-input');
    const stickerImg = document.getElementById('sticker-img');
    const stickerPlaceholder = document.getElementById('sticker-placeholder');

    function setSticker(url) {
        if (url) {
            stickerImg.src = url;
            stickerImg.classList.remove('hidden');
            stickerPlaceholder.classList.add('hidden');
        } else {
            stickerImg.src = '';
            stickerImg.classList.add('hidden');
            stickerPlaceholder.classList.remove('hidden');
        }
    }

    if (stickerInput) {
        stickerInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (ev) => setSticker(ev.target.result);
            reader.readAsDataURL(file);
        });
    }

    let searchTimeout = null;
    let currentProductTitle = 'instagram-post';

    // ------------------------------------------------------------
    // Preview scaling: the canvas is always a true 1080x1080 surface,
    // scaled down to fit its column so the preview matches the saved
    // output exactly (full ratio, never cropped).
    // ------------------------------------------------------------
    const canvasSizer = document.getElementById('post-canvas-sizer');

    function updatePreviewScale() {
        if (!canvasSizer) return;
        const scale = canvasSizer.clientWidth / 1080;
        canvasSizer.style.setProperty('--preview-scale', scale);
        postCanvas.style.setProperty('--preview-scale', scale);
    }
    updatePreviewScale();
    window.addEventListener('resize', updatePreviewScale);

    function setProductName(name) {
        const value = (name || '').trim();
        productNameInput.value = value;
        productNameDisplay.textContent = value;
        currentProductTitle = value || 'instagram-post';
    }

    function setBrandHeader(url) {
        if (url) {
            brandHeaderLogo.src = url;
            brandHeaderLogo.classList.remove('hidden');
            brandHeaderPlaceholder.classList.add('hidden');
        } else {
            brandHeaderLogo.src = '';
            brandHeaderLogo.classList.add('hidden');
            brandHeaderPlaceholder.classList.remove('hidden');
        }
    }

    productNameInput.addEventListener('input', () => setProductName(productNameInput.value));
    productNameDisplay.addEventListener('input', () => {
        const value = productNameDisplay.textContent.trim();
        productNameInput.value = value;
        currentProductTitle = value || 'instagram-post';
    });

    async function imageToDataUrl(url) {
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

    async function setImagePreview(imgEl, placeholderEl, url, invertBrand = false) {
        if (url) {
            imgEl.src = url.startsWith('data:') ? url : await imageToDataUrl(url);
            imgEl.classList.remove('hidden');
            placeholderEl.classList.add('hidden');
        } else {
            imgEl.src = '';
            imgEl.classList.add('hidden');
            placeholderEl.classList.remove('hidden');
        }
    }

    if (siteLogoImg && siteLogoImg.src) {
        imageToDataUrl(siteLogoImg.src).then(dataUrl => { siteLogoImg.src = dataUrl; });
    }

    function handleFilePreview(input, imgEl, placeholderEl) {
        input.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (ev) => {
                setImagePreview(imgEl, placeholderEl, ev.target.result);
                if (imgEl === brandPreview) {
                    setBrandHeader(ev.target.result);
                }
            };
            reader.readAsDataURL(file);
        });
    }

    handleFilePreview(productPhotoInput, productPreview, productPlaceholder);
    if (brandPhotoInput && brandPreview && brandPlaceholder) {
        handleFilePreview(brandPhotoInput, brandPreview, brandPlaceholder);
    }

    if (siteLogoInput && siteLogoImg) {
        siteLogoInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (ev) => {
                siteLogoImg.src = ev.target.result;
            };
            reader.readAsDataURL(file);
        });
    }

    if (brandHeaderInput) {
        brandHeaderInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (ev) => {
                setBrandHeader(ev.target.result);
            };
            reader.readAsDataURL(file);
        });
    }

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

        setProductName(data.title || title);
        if (brandBadge) brandBadge.textContent = data.brand_name || '';
        overviewContent.innerHTML = data.overview || '';

        await setImagePreview(productPreview, productPlaceholder, data.product_image_url);
        if (brandPreview && brandPlaceholder) {
            await setImagePreview(brandPreview, brandPlaceholder, data.brand_image_url);
            if (data.brand_image_url) {
                const brandDataUrl = brandPreview.src;
                setBrandHeader(brandDataUrl);
            } else {
                setBrandHeader(null);
            }
        } else {
            setBrandHeader(data.brand_image_url);
        }
    }

    async function waitForImages() {
        const images = postCanvas.querySelectorAll('img:not(.hidden)');
        await Promise.all([...images].map(img => {
            if (img.complete) return Promise.resolve();
            return new Promise(resolve => {
                img.onload = resolve;
                img.onerror = resolve;
            });
        }));
    }

    function slugify(text) {
        return (text || 'instagram-post')
            .toLowerCase()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '') || 'instagram-post';
    }

    savePostBtn.addEventListener('click', async () => {
        const hasContent = productNameDisplay.textContent.trim().length > 0
            || overviewContent.textContent.trim().length > 0
            || !productPreview.classList.contains('hidden')
            || (brandPreview && !brandPreview.classList.contains('hidden'));

        if (!hasContent) {
            alert('Please add a product name, search for a product, or add content before saving.');
            return;
        }

        savePostBtn.disabled = true;
        savePostBtn.textContent = 'Generating...';

        try {
            await waitForImages();

            // Capture an off-screen full-size clone so the visible page
            // never changes size or layout while generating.
            const clone = postCanvas.cloneNode(true);
            clone.classList.add('exporting');
            clone.style.transform = 'none';
            clone.style.position = 'fixed';
            clone.style.left = '-20000px';
            clone.style.top = '0';
            clone.style.margin = '0';
            clone.style.zIndex = '-1';
            document.body.appendChild(clone);

            const snapshot = await html2canvas(clone, {
                backgroundColor: null,
                scale: 1,
                width: 1080,
                height: 1080,
                logging: false,
            });

            clone.remove();

            const link = document.createElement('a');
            link.download = slugify(currentProductTitle) + '.png';
            link.href = snapshot.toDataURL('image/png');
            link.click();
        } catch (err) {
            console.error(err);
            alert('Failed to generate PNG. Please try again.');
        } finally {
            savePostBtn.disabled = false;
            savePostBtn.innerHTML = `
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                Save Post
            `;
        }
    });

    // ----------------------------------------------------
    // EDITOR CONTROLS BINDINGS
    // ----------------------------------------------------
    const innerCard = document.querySelector('.post-inner-card');

    // Helper to bind range slider with its value display label and CSS custom property
    function bindRange(sliderId, labelId, cssVarName, unit = 'px') {
        const slider = document.getElementById(sliderId);
        const label = document.getElementById(labelId);
        if (slider) {
            slider.addEventListener('input', (e) => {
                const val = e.target.value;
                innerCard.style.setProperty(cssVarName, val + unit);
                if (label) label.textContent = val + unit;
            });
        }
    }

    // Helper to bind color pickers to CSS custom property
    function bindColor(pickerId, cssVarName) {
        const picker = document.getElementById(pickerId);
        if (picker) {
            picker.addEventListener('input', (e) => {
                innerCard.style.setProperty(cssVarName, e.target.value);
            });
        }
    }

    // Helper to toggle visibility of elements on checking/unchecking checkboxes
    function bindToggle(checkboxId, targetSelector) {
        const checkbox = document.getElementById(checkboxId);
        if (checkbox) {
            checkbox.addEventListener('change', (e) => {
                const targets = postCanvas.querySelectorAll(targetSelector);
                targets.forEach(t => {
                    if (e.target.checked) {
                        t.classList.remove('post-hidden');
                    } else {
                        t.classList.add('post-hidden');
                    }
                });
            });
        }
    }

    // Bind Range sliders
    bindRange('size-title', 'val-size-title', '--title-size');
    bindRange('size-category', 'val-size-category', '--category-size');
    bindRange('size-overview', 'val-size-overview', '--overview-size');
    bindRange('size-footer', 'val-size-footer', '--footer-size');
    bindRange('size-logos', 'val-size-logos', '--logos-size');
    bindRange('size-sticker', 'val-size-sticker', '--sticker-size');

    // Bind Color pickers
    bindColor('color-text', '--text-color');
    bindColor('color-category', '--category-color');
    bindColor('color-border', '--border-color');
    bindColor('color-glow-1', '--glow-color-1');
    bindColor('color-glow-2', '--glow-color-2');
    bindColor('color-bg', '--bg-color');

    // Initialize CSS properties from picker values on load
    if (innerCard) {
        innerCard.style.setProperty('--bg-color', document.getElementById('color-bg').value);
        innerCard.style.setProperty('--glow-color-1', document.getElementById('color-glow-1').value);
        innerCard.style.setProperty('--glow-color-2', document.getElementById('color-glow-2').value);
        innerCard.style.setProperty('--text-color', document.getElementById('color-text').value);
        innerCard.style.setProperty('--category-color', document.getElementById('color-category').value);
        innerCard.style.setProperty('--border-color', document.getElementById('color-border').value);
    }

    // Bind Visibility checkboxes
    bindToggle('toggle-logo-site', '.post-header-logo');
    bindToggle('toggle-logo-brand', '.post-header-brand');
    bindToggle('toggle-sticker', '.post-header-sticker');
    bindToggle('toggle-category', '.post-category');
    bindToggle('toggle-title', '.post-product-name-wrap');
    bindToggle('toggle-photo', '.post-photo-col--product');
    bindToggle('toggle-overview', '.post-photo-col--overview');
    bindToggle('toggle-website', '.post-website');
    bindToggle('toggle-call', '.post-call');
    bindToggle('toggle-socials', '.post-social');
    bindToggle('toggle-border', '.post-contour-border-svg');

    // Bind Custom Background Image
    const bgImageInput = document.getElementById('bg-image-input');
    const removeBgImageBtn = document.getElementById('remove-bg-image');
    const bgImageLayer = document.getElementById('post-bg-image-layer');

    if (bgImageInput && bgImageLayer) {
        bgImageInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (ev) => {
                bgImageLayer.style.backgroundImage = `url(${ev.target.result})`;
                bgImageLayer.classList.remove('hidden');
                if (removeBgImageBtn) removeBgImageBtn.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        });
    }

    if (removeBgImageBtn && bgImageLayer) {
        removeBgImageBtn.addEventListener('click', () => {
            bgImageLayer.style.backgroundImage = '';
            bgImageLayer.classList.add('hidden');
            bgImageInput.value = '';
            removeBgImageBtn.classList.add('hidden');
        });
    }

    // Bind Background Presets
    document.querySelectorAll('.preset-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const bg = btn.dataset.bg;
            const glow1 = btn.dataset.glow1;
            const glow2 = btn.dataset.glow2;
            const border = btn.dataset.border;

            innerCard.style.setProperty('--bg-color', bg);
            innerCard.style.setProperty('--glow-color-1', glow1);
            innerCard.style.setProperty('--glow-color-2', glow2);

            // Sync pickers
            document.getElementById('color-bg').value = bg;
            document.getElementById('color-glow-1').value = glow1;
            document.getElementById('color-glow-2').value = glow2;

            if (border) {
                innerCard.style.setProperty('--border-color', border);
                document.getElementById('color-border').value = border;
            }
        });
    });

    document.addEventListener('click', (e) => {
        if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
            searchResults.classList.add('hidden');
        }
    });
});
</script>

@endsection
