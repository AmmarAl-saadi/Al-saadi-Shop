<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Al-Saadi Shop Admin Portal</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; font-weight: 300; }
        .sidebar-link.active { background: #F8F3E2; color: #66001F; border-right: 4px solid #66001F; }
        .font-black, .font-bold, .font-semibold { font-weight: 500 !important; }
        h1, h2, h3, h4, h5, h6 { font-weight: 600 !important; }
        
        /* Toast Notification Styles */
        .toast-container { position: fixed; top: 20px; right: 20px; z-index: 1000; display: flex; flex-direction: column; gap: 10px; }
        .toast-alert { 
            background: white; border: 1px solid #E9E0CE; border-radius: 16px; padding: 16px; 
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            display: flex; align-items: flex-start; gap: 12px; min-width: 300px;
            transform: translateX(120%); transition: transform 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }
        .toast-alert.show { transform: translateX(0); }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/pusher-js@8.0.1/dist/web/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.15.3/dist/echo.iife.js"></script>
</head>
<body class="bg-[#FEFCEF] text-gray-900">

    <div class="flex min-h-screen">
        
        <!-- SIDEBAR BACKDROP (Mobile) -->
        <div id="sidebar-backdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-black/50 z-[60] hidden lg:hidden"></div>

        <!-- SIDEBAR -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 w-64 bg-white border-r border-gray-200 flex flex-col z-[70] transition-transform duration-300 -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen">
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/ammar-logo.png') }}" alt="Al-Saadi Shop" class="w-9 h-9 rounded-full object-cover border-2 border-[#66001F]">
                    <div>
                        <h1 class="text-sm font-bold tracking-tight leading-none text-[#66001F]">Admin portal</h1>
                        <p class="text-[10px] text-gray-400 font-medium mt-0.5">Al-Saadi Shop</p>
                    </div>
                </div>
                <button onclick="toggleSidebar()" class="lg:hidden text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                </button>
            </div>

            <nav class="flex-grow py-4 overflow-y-auto">
                @php
                    $user = auth('admin-session')->user();
                    $isSuperAdmin = $user && $user->hasRole('superadmin');
                @endphp

                <!-- CORE -->
                <div class="px-6 pb-2 text-[11px] font-bold text-gray-400 uppercase tracking-widest">Core</div>
                <ul class="space-y-0.5 mb-6">
                    @if($isSuperAdmin || $user->can('dashboard.view'))
                    <li>
                        <a href="{{ route('portal.dashboard') }}" class="sidebar-link flex items-center gap-3 px-6 py-2.5 text-sm font-semibold text-gray-500 hover:bg-gray-50 transition-colors {{ request()->routeIs('portal.dashboard') ? 'active' : '' }}">
                            Dashboard
                        </a>
                    </li>
                    @endif
                    @if($isSuperAdmin || $user->can('product.view'))
                    <li>
                        <a href="{{ route('portal.products') }}" class="sidebar-link flex items-center gap-3 px-6 py-2.5 text-sm font-semibold text-gray-500 hover:bg-gray-50 transition-colors {{ request()->routeIs('portal.products*') ? 'active' : '' }}">
                            Products
                        </a>
                    </li>
                    @endif
                    @if($isSuperAdmin || $user->can('category.view'))
                    <li>
                        <a href="{{ route('portal.categories') }}" class="sidebar-link flex items-center gap-3 px-6 py-2.5 text-sm font-semibold text-gray-500 hover:bg-gray-50 transition-colors {{ request()->routeIs('portal.categories*') ? 'active' : '' }}">
                            Categories
                        </a>
                    </li>
                    @endif
                    @if($isSuperAdmin || $user->can('brand.view'))
                    <li>
                        <a href="{{ route('portal.brands') }}" class="sidebar-link flex items-center gap-3 px-6 py-2.5 text-sm font-semibold text-gray-500 hover:bg-gray-50 transition-colors {{ request()->routeIs('portal.brands*') && !request()->routeIs('portal.instagram_post*') && !request()->routeIs('portal.datasheet*') ? 'active' : '' }}">
                            Brands
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('portal.instagram_post.create') }}" class="sidebar-link flex items-center gap-3 px-6 py-2.5 text-sm font-semibold text-gray-500 hover:bg-gray-50 transition-colors {{ request()->routeIs('portal.instagram_post*') ? 'active' : '' }}">
                            Create Instagram Post
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('portal.datasheet.create') }}" class="sidebar-link flex items-center gap-3 px-6 py-2.5 text-sm font-semibold text-gray-500 hover:bg-gray-50 transition-colors {{ request()->routeIs('portal.datasheet*') ? 'active' : '' }}">
                            Create Datasheet
                        </a>
                    </li>
                    @endif
                    @if($isSuperAdmin || $user->can('attribute.view'))
                    <li>
                        <a href="{{ route('portal.attributes') }}" class="sidebar-link flex items-center gap-3 px-6 py-2.5 text-sm font-semibold text-gray-500 hover:bg-gray-50 transition-colors {{ request()->routeIs('portal.attributes*') ? 'active' : '' }}">
                            Attributes
                        </a>
                    </li>
                    @endif
                </ul>

                <!-- RULES & MARKETING -->
                <div class="px-6 pb-2 text-[11px] font-bold text-gray-400 uppercase tracking-widest">Rules & marketing</div>
                <ul class="space-y-0.5 mb-6">
                    @if($isSuperAdmin || $user->can('tax_rule.view'))
                    <li>
                        <a href="{{ route('portal.tax_rules') }}" class="sidebar-link flex items-center gap-3 px-6 py-2 text-sm font-semibold text-gray-500 hover:bg-gray-50 {{ request()->routeIs('portal.tax_rules*') ? 'active' : '' }}">Tax Rules</a>
                    </li>
                    @endif
                    @if($isSuperAdmin || $user->can('shipping_rule.view'))
                    <li>
                        <a href="{{ route('portal.shipping_rules') }}" class="sidebar-link flex items-center gap-3 px-6 py-2 text-sm font-semibold text-gray-500 hover:bg-gray-50 {{ request()->routeIs('portal.shipping_rules*') ? 'active' : '' }}">Shipping Rules</a>
                    </li>
                    @endif
                    @if($isSuperAdmin || $user->can('product_collection.view'))
                    <li><a href="{{ route('portal.collections') }}" class="sidebar-link flex items-center gap-3 px-6 py-2 text-sm font-semibold text-gray-500 hover:bg-gray-50">Collections</a></li>
                    @endif
                    @if($isSuperAdmin || $user->can('bundle_deal.view'))
                    <li><a href="{{ route('portal.bundle_deals') }}" class="sidebar-link flex items-center gap-3 px-6 py-2 text-sm font-semibold text-gray-500 hover:bg-gray-50">Bundle Deals</a></li>
                    @endif
                    @if($isSuperAdmin || $user->can('voucher.view'))
                    <li><a href="{{ route('portal.vouchers') }}" class="sidebar-link flex items-center gap-3 px-6 py-2 text-sm font-semibold text-gray-500 hover:bg-gray-50">Vouchers</a></li>
                    @endif
                    @if($isSuperAdmin || $user->can('flash_sale.view'))
                    <li><a href="{{ route('portal.flash_sales') }}" class="sidebar-link flex items-center gap-3 px-6 py-2 text-sm font-semibold text-gray-500 hover:bg-gray-50">Flash Sales</a></li>
                    @endif
                </ul>

                <!-- SALES & USERS -->
                <div class="px-6 pb-2 text-[11px] font-bold text-gray-400 uppercase tracking-widest">Sales & users</div>
                <ul class="space-y-0.5 mb-6">
                    @if($isSuperAdmin || $user->can('order.view'))
                    <li>
                        <a href="{{ route('portal.orders') }}" class="sidebar-link flex items-center gap-3 px-6 py-2.5 text-sm font-semibold text-gray-500 hover:bg-gray-50 transition-colors {{ request()->routeIs('portal.orders*') ? 'active' : '' }}">
                            Orders
                        </a>
                    </li>
                    @endif
                    @if($isSuperAdmin || $user->can('rating_review.view'))
                    <li><a href="{{ route('portal.rating_reviews') }}" class="sidebar-link flex items-center gap-3 px-6 py-2.5 text-sm font-semibold text-gray-500 hover:bg-gray-50">Rating Reviews</a></li>
                    @endif
                    @if($isSuperAdmin || $user->can('user.view'))
                    <li><a href="{{ route('portal.users.registered') }}" class="sidebar-link flex items-center gap-3 px-6 py-2.5 text-sm font-semibold text-gray-500 hover:bg-gray-50">Registered Users</a></li>
                    <li><a href="{{ route('portal.users.guest') }}" class="sidebar-link flex items-center gap-3 px-6 py-2.5 text-sm font-semibold text-gray-500 hover:bg-gray-50">Guest Users</a></li>
                    @endif
                </ul>

                <!-- COMMUNICATION -->
                <div class="px-6 pb-2 text-[11px] font-bold text-gray-400 uppercase tracking-widest">Communication</div>
                <ul class="space-y-0.5 mb-6">
                    @php 
                        $newQuotations = \Illuminate\Support\Facades\Schema::hasTable('quotations') ? \App\Models\Quotation::where('viewed', 0)->count() : 0; 
                        $unreadChatCount = \Illuminate\Support\Facades\Schema::hasTable('messages') ? \App\Models\Message::where('sender_type', 'guest')->where('is_read', false)->count() : 0;
                    @endphp
                    @if($isSuperAdmin || $user->can('quotation.view'))
                    <li>
                        <a href="{{ route('portal.quotations') }}" class="sidebar-link flex items-center gap-3 px-6 py-2.5 text-sm font-semibold text-gray-500 hover:bg-gray-50 transition-colors {{ request()->routeIs('portal.quotations*') ? 'active' : '' }}">
                            <span class="flex-grow">Price Quotations</span>
                            @if($newQuotations > 0)
                                <span class="ml-auto bg-orange-500 text-white text-[10px] font-black px-2 py-0.5 rounded-full">{{ $newQuotations }}</span>
                            @endif
                        </a>
                    </li>
                    @endif
                    @if($isSuperAdmin || $user->can('chat.view'))
                    <li>
                        <a href="{{ route('portal.chat') }}" class="sidebar-link flex items-center gap-3 px-6 py-2.5 text-sm font-semibold text-gray-500 hover:bg-gray-50 transition-colors {{ request()->routeIs('portal.chat*') ? 'active' : '' }}">
                            <span class="flex-grow">Live Chat</span>
                            <span id="sidebar-chat-badge" class="{{ $unreadChatCount > 0 ? '' : 'hidden' }} ml-auto bg-[#66001F] text-white text-[10px] font-black px-2 py-0.5 rounded-full">
                                {{ $unreadChatCount }}
                            </span>
                        </a>
                    </li>
                    @endif
                    @if($isSuperAdmin || $user->can('subscriber.view'))
                    <li><a href="{{ route('portal.subscribers') }}" class="sidebar-link flex items-center gap-3 px-6 py-2 text-sm font-semibold text-gray-500 hover:bg-gray-50">Subscribers</a></li>
                    @endif
                    @if($isSuperAdmin || $user->can('subscription_email_format.view'))
                    <li><a href="{{ route('portal.email_formats') }}" class="sidebar-link flex items-center gap-3 px-6 py-2 text-sm font-semibold text-gray-500 hover:bg-gray-50">Email Formats</a></li>
                    @endif
                </ul>

                <!-- UI & CONTENT -->
                <div class="px-6 pb-2 text-[11px] font-bold text-gray-400 uppercase tracking-widest">UI & content</div>
                <ul class="space-y-0.5 mb-6">
                    @if($isSuperAdmin || $user->can('page.view'))
                    <li><a href="{{ route('portal.pages') }}" class="sidebar-link flex items-center gap-3 px-6 py-2 text-sm font-semibold text-gray-500 hover:bg-gray-50">Pages</a></li>
                    @endif
                    @if($isSuperAdmin || $user->can('home_slider.view'))
                    <li>
                        <a href="{{ route('portal.home_slider') }}" class="sidebar-link flex items-center gap-3 px-6 py-2.5 text-sm font-semibold text-gray-500 hover:bg-gray-50 transition-colors {{ request()->routeIs('portal.home_slider*') ? 'active' : '' }}">
                            Home Slider
                        </a>
                    </li>
                    @endif
                    @if($isSuperAdmin || $user->can('banner.view'))
                    <li>
                        <a href="{{ route('portal.banners') }}" class="sidebar-link flex items-center gap-3 px-6 py-2.5 text-sm font-semibold text-gray-500 hover:bg-gray-50 transition-colors {{ request()->routeIs('portal.banners*') ? 'active' : '' }}">
                            Banners
                        </a>
                    </li>
                    @endif
                    @if($isSuperAdmin || $user->can('footer_link.view'))
                    <li><a href="{{ route('portal.footer_links') }}" class="sidebar-link flex items-center gap-3 px-6 py-2 text-sm font-semibold text-gray-500 hover:bg-gray-50">Footer Links</a></li>
                    @endif
                    @if($isSuperAdmin || $user->can('header_link.view'))
                    <li><a href="{{ route('portal.header_links') }}" class="sidebar-link flex items-center gap-3 px-6 py-2 text-sm font-semibold text-gray-500 hover:bg-gray-50">Header Links</a></li>
                    @endif
                    @if($isSuperAdmin || $user->can('site_feature.view'))
                    <li><a href="{{ route('portal.site_features') }}" class="sidebar-link flex items-center gap-3 px-6 py-2 text-sm font-semibold text-gray-500 hover:bg-gray-50">Site Features</a></li>
                    @endif
                    @if($isSuperAdmin || $user->can('custom_script.view'))
                    <li><a href="{{ route('portal.custom_scripts') }}" class="sidebar-link flex items-center gap-3 px-6 py-2 text-sm font-semibold text-gray-500 hover:bg-gray-50">Custom Scripts</a></li>
                    @endif
                </ul>

                <!-- SETTINGS -->
                <div class="px-6 pb-2 text-[11px] font-bold text-gray-400 uppercase tracking-widest">Settings</div>
                <ul class="space-y-0.5 mb-6">
                    @if($isSuperAdmin || $user->can('site_setting.view'))
                    <li>
                        <a href="{{ route('portal.settings') }}" class="sidebar-link flex items-center gap-3 px-6 py-2.5 text-sm font-semibold text-gray-500 hover:bg-gray-50 transition-colors {{ request()->routeIs('portal.settings') ? 'active' : '' }}">
                            Site Setting
                        </a>
                    </li>
                    @endif
                    @if($isSuperAdmin || $user->can('bulk_upload.view'))
                    <li>
                        <a href="{{ route('portal.bulk_upload') }}" class="sidebar-link flex items-center gap-3 px-6 py-2.5 text-sm font-semibold text-gray-500 hover:bg-gray-50 transition-colors {{ request()->routeIs('portal.bulk_upload*') ? 'active' : '' }}">
                            Bulk Upload
                        </a>
                    </li>
                    @endif
                    @if($isSuperAdmin || $user->can('role.view'))
                    <li>
                        <a href="{{ route('portal.roles_permissions') }}" class="sidebar-link flex items-center gap-3 px-6 py-2.5 text-sm font-semibold text-gray-500 hover:bg-gray-50 transition-colors {{ request()->routeIs('portal.roles_permissions*') ? 'active' : '' }}">
                            Roles & Permissions
                        </a>
                    </li>
                    @endif
                    @if($isSuperAdmin || $user->can('admin.view'))
                    <li>
                        <a href="{{ route('portal.admins_vendors') }}" class="sidebar-link flex items-center gap-3 px-6 py-2.5 text-sm font-semibold text-gray-500 hover:bg-gray-50 transition-colors {{ request()->routeIs('portal.admins_vendors*') ? 'active' : '' }}">
                            Admins & Vendors
                        </a>
                    </li>
                    @endif
                    @if($isSuperAdmin || $user->can('withdrawal_request.view'))
                    <li><a href="{{ route('portal.withdrawals') }}" class="sidebar-link flex items-center gap-3 px-6 py-2 text-sm font-semibold text-gray-500 hover:bg-gray-50">Withdrawal</a></li>
                    @endif
                </ul>
            </nav>

            <div class="p-6 border-t border-gray-100 mt-auto">
                <a href="/" target="_blank" class="flex items-center justify-center gap-2 px-4 py-2 bg-gray-50 border border-gray-200 rounded text-xs font-bold text-gray-600 hover:bg-gray-100 transition-all">
                    <span>View storefront</span>
                </a>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-grow flex flex-col min-w-0 h-screen overflow-y-auto">
            
            <!-- TOP NAV -->
            <header class="h-16 bg-white border-b border-gray-200 px-4 lg:px-8 flex items-center justify-between sticky top-0 z-50">
                <div class="flex items-center gap-4">
                    <button onclick="toggleSidebar()" class="lg:hidden p-2 -ml-2 text-gray-400 hover:text-gray-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                    </button>
                    <div class="text-sm text-gray-400 font-semibold truncate max-w-[150px] sm:max-w-none">@yield('breadcrumb', 'Overview')</div>
                </div>
                <div class="flex items-center gap-4 lg:gap-6">
                    <button class="hidden sm:block text-gray-400 hover:text-gray-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                    </button>
                    <div class="flex items-center gap-3 pl-4 lg:pl-6 border-l border-gray-100">
                        <div class="text-right hidden sm:block">
                            <div class="text-xs font-bold text-gray-900">{{ $user->name }}</div>
                            <div class="text-[10px] text-[#66001F] font-bold leading-none mt-0.5 uppercase tracking-wider">
                                {{ $user->roles->first() ? $user->roles->first()->name : 'Staff' }}
                            </div>
                        </div>
                        <div class="relative group">
                            <button class="w-9 h-9 lg:w-10 lg:h-10 bg-blue-50 rounded-full border border-blue-100 flex items-center justify-center text-[#66001F] font-black text-sm hover:bg-blue-100 transition-all">
                                {{ substr($user->name, 0, 1) }}
                            </button>
                            
                            <!-- Dropdown Menu -->
                            <div class="absolute right-0 mt-2 w-48 bg-white border border-gray-100 rounded-xl shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                                <div class="p-2">
                                    <form action="{{ route('portal.logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 text-sm font-bold text-red-500 hover:bg-red-50 rounded-lg transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                            Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- PAGE CONTENT -->
            <div class="p-4 lg:p-8">
                @if(session('success'))
                    <div class="mb-8 p-4 bg-green-50 border border-green-100 rounded-xl text-green-600 text-sm font-semibold flex items-center gap-3">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"></path></svg>
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-8 p-4 bg-red-50 border border-red-100 rounded-xl text-red-600 text-sm font-semibold flex items-center gap-3">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-8 p-4 bg-red-50 border border-red-100 rounded-xl text-red-600 text-sm font-semibold">
                        <div class="flex items-center gap-3 mb-2">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                            <span>Please fix the following errors:</span>
                        </div>
                        <ul class="list-disc list-inside pl-8 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>

        </main>

    <div id="toast-container" class="toast-container"></div>
    <audio id="notification-sound" src="https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3" preload="auto"></audio>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }

        function showToast(title, message, type = 'order', link = '#') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = 'toast-alert';
            
            const icon = type === 'order' 
                ? '<div class="w-10 h-10 bg-green-50 rounded-full flex items-center justify-center text-green-600"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></div>'
                : '<div class="w-10 h-10 bg-blue-50 rounded-full flex items-center justify-center text-blue-600"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></div>';

            toast.innerHTML = `
                ${icon}
                <div class="flex-1">
                    <h4 class="text-xs font-black uppercase tracking-tight text-gray-900">${title}</h4>
                    <p class="text-[11px] text-gray-500 font-semibold mt-0.5">${message}</p>
                    <a href="${link}" class="inline-block mt-2 text-[10px] font-black text-blue-600 uppercase tracking-widest hover:underline">View Now</a>
                </div>
                <button onclick="this.parentElement.remove()" class="text-gray-300 hover:text-gray-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></button>
            `;
            
            container.appendChild(toast);
            setTimeout(() => toast.classList.add('show'), 10);
            
            document.getElementById('notification-sound').play().catch(e => console.log("Sound play failed", e));

            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 300);
            }, 8000);
        }

        document.addEventListener('DOMContentLoaded', () => {
            const EchoConstructor = typeof Echo !== 'undefined' ? Echo : null;
            if (EchoConstructor) {
                window.AdminEcho = new EchoConstructor({
                    broadcaster: 'pusher',
                    key: 'b7a7fd87e57d26312010',
                    cluster: 'ap2',
                    forceTLS: true,
                    namespace: 'App.Events'
                });

                // Chat Notifications
                window.AdminEcho.channel('admin-portal')
                    .listen('ChatMessageSent', (e) => {
                        if (e.message && e.message.sender_type === 'guest') {
                            const badge = document.getElementById('sidebar-chat-badge');
                            if (badge) {
                                let count = parseInt(badge.innerText) || 0;
                                badge.innerText = count + 1;
                                badge.classList.remove('hidden');
                            }
                            if (!window.location.href.includes('/portal/chat')) {
                                showToast('New Message', 'You have a new message from a guest.', 'chat', '{{ route("portal.chat") }}');
                            }
                        }
                    });

                // New Order Notifications
                window.AdminEcho.channel('admin-notifications')
                    .listen('.new-order', (e) => {
                        console.log('New Order Event:', e);
                        const order = e.order;
                        showToast('New Order Placed!', `Order #${order.order} received. Amount: ${order.total_amount} JOD`, 'order', '{{ url("/portal/orders") }}/' + order.id);
                        
                        // If on orders page, show refresh prompt
                        if (window.location.href.includes('/portal/orders') && !window.location.href.includes('/portal/orders/')) {
                            const refreshBar = document.getElementById('refresh-bar');
                            if (refreshBar) refreshBar.classList.remove('hidden');
                        }
                    })
                    .listen('.new-quotation', (e) => {
                        console.log('New Quotation Event:', e);
                        const q = e.quotation;
                        showToast('Price Quotation Requested!', `${q.name} requested a quote for ${q.product_title}`, 'chat', '{{ url("/portal/quotations") }}');
                    });
            }
        });
    </script>
</body>
</html>
