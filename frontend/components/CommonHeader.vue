<template>
  <header ref="headerWrapperRef" class="w-full sticky top-0 z-[100] shadow-sm bg-white" style="background-color: #FFFFFF !important;">

    <!-- ════════════════════════════════════════════
         TOP BAR (White Background)
     ════════════════════════════════════════════ -->
    <div class="hidden lg:flex bg-white border-b border-gray-200 py-2 px-4 lg:px-10 w-full z-50 text-gray-600 text-[11px] sm:text-[13px] font-normal justify-center items-center">
      <div class="w-full max-w-[1800px] mx-auto top-bar-grid">
        <!-- Tagline (Absolute Left) -->
      <div class="hidden lg:block text-[11px] font-bold text-black tracking-wider uppercase flex-shrink-0">
        JORDAN’S #1 TECH & SECURITY SOLUTIONS STORE
      </div>

      <!-- Center Contact Info (Desktop Only) -->
      <div class="hidden lg:flex items-center justify-center gap-3 text-[13px] font-normal text-black">
        <a href="tel:+962782683333" class="hover:text-[#0d4d92] transition-colors hover:underline">+962 7 8268 3333</a>
        <span class="text-gray-300">|</span>
        <a href="mailto:ammar.bzns@outlook.com" class="hover:text-[#0d4d92] transition-colors hover:underline">ammar.bzns@outlook.com</a>
      </div>

      <!-- Right Side Links (Wishlist, Compare, Cart, Track Order, Quotation - Desktop) -->
      <div class="hidden lg:flex items-center gap-7 flex-shrink-0" style="margin-left: auto !important;">
        <!-- Wishlist -->
        <nuxt-link to="/profile/wishlists" class="flex items-center gap-1.5 hover:text-[#0d4d92] text-black transition-colors">
          <svg class="w-[16px] h-[16px] text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
          </svg>
          <span class="text-[13px] font-normal">Wishlist</span>
        </nuxt-link>

        <!-- Compare -->
        <nuxt-link to="/profile/compared" class="flex items-center gap-1.5 hover:text-[#0d4d92] text-black transition-colors">
          <svg class="w-[16px] h-[16px] text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
          </svg>
          <span class="text-[13px] font-normal">Compare</span>
        </nuxt-link>

        <!-- Cart -->
        <nuxt-link to="/cart" class="flex items-center gap-1.5 hover:text-[#0d4d92] text-black transition-colors relative">
          <div class="relative">
            <svg class="w-[17px] h-[17px] text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            <span v-if="cartCount > 0" class="absolute -top-1.5 -right-1.5 bg-red-500 text-white text-[9px] w-3.5 h-3.5 rounded-full flex items-center justify-center font-bold">{{ cartCount }}</span>
          </div>
          <span class="text-[13px] font-normal">Cart</span>
        </nuxt-link>

        <!-- Track Order -->
        <nuxt-link to="/track-order" class="flex items-center gap-1.5 hover:text-[#0d4d92] text-black transition-colors">
          <svg class="w-[17px] h-[17px] text-black" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <rect x="1" y="3" width="15" height="13" />
            <polygon points="16 8 20 8 23 11 23 16 16 16 16 8" />
            <circle cx="5.5" cy="18.5" r="2.5" />
            <circle cx="18.5" cy="18.5" r="2.5" />
          </svg>
          <span class="text-[13px] font-normal">Track Order</span>
        </nuxt-link>

        <!-- Quotation -->
        <button @click.prevent="openQuotationWizard" class="flex items-center gap-1.5 hover:text-[#0d4d92] text-black transition-colors border-0 bg-transparent outline-none">
          <svg class="w-[17px] h-[17px] text-black" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
          </svg>
          <span class="text-[13px] font-normal">Quotation</span>
        </button>
      </div>
      </div>
    </div>
    <!-- ════════════════════════════════════════════
         MAIN HEADER (White Background)
     ════════════════════════════════════════════ -->
    <div class="bg-white border-b border-gray-200 py-3 w-full z-40">
      <div style="max-width:1800px !important; width:100% !important; margin-left:auto !important; margin-right:auto !important; display:flex !important; flex-direction:row !important; align-items:center !important; padding-left:0 !important; padding-right:0 !important;">
      
        <!-- Main Column (100% of total width) containing Logo, Categories, Products, and Search Bar -->
        <div class="w-full flex items-center justify-start gap-4 px-4 lg:px-10 flex-shrink-0 relative">
          <!-- Logo & Desktop Navigation Links -->
          <div class="w-full lg:w-auto flex items-center justify-between lg:justify-start lg:gap-4 flex-shrink-0 !static">
            <!-- Logo -->
            <div style="flex-shrink: 0 !important;">
              <nuxt-link to="/" style="display: flex !important; align-items: center !important;">
                <img v-if="!showTextLogo" src="/images/logo.png" style="height: 38px !important; width: auto !important;" alt="Ammar Al-Saadi Logo" @error="handleLogoError">
                <div v-else style="display: flex !important; flex-direction: column !important;">
                  <span style="color: #0f172a !important; font-weight: 900 !important; font-size: 16px !important; letter-spacing: -0.05em !important; line-height: 1 !important; font-style: italic !important;">DIGITAL CREATIVITY</span>
                  <span style="color: #0d4d92 !important; font-weight: 700 !important; font-size: 10px !important; letter-spacing: 0.2em !important; text-transform: uppercase !important; margin-left: 2px !important;">TECH SHOP</span>
                </div>
              </nuxt-link>
            </div>

            <!-- Categories & Brands Navigation (Desktop) -->
            <div class="hidden lg:flex items-center gap-4 ml-2 !static">
              <!-- Categories Dropdown Trigger & Mega Menu -->
              <div v-outside-click="closeCategoriesMegaMenu" class="!static">
                <button @click.prevent="toggleCategoriesMegaMenu" class="flex items-center gap-2 text-gray-800 hover:text-[#0d4d92] transition-colors text-[14px] font-bold uppercase tracking-wide outline-none">
                  <svg class="w-[18px] h-[18px] text-black" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <rect x="4" y="4" width="6" height="6" rx="1" />
                    <rect x="14" y="4" width="6" height="6" rx="1" />
                    <rect x="4" y="14" width="6" height="6" rx="1" />
                    <rect x="14" y="14" width="6" height="6" rx="1" />
                  </svg>
                  <span>CATEGORIES</span>
                </button>

                <!-- MEGA MENU DROPDOWN -->
                <transition name="fade">
                  <div v-if="showMegaMenu" class="absolute left-4 right-4 lg:left-10 lg:right-10 top-full mt-3 bg-white rounded-xl shadow-2xl border border-gray-100 flex overflow-hidden z-[500] h-[580px] pl-2">
                    <!-- Left Sidebar: Parent Categories -->
                    <div class="w-[340px] h-full border-r border-gray-100 flex-shrink-0 py-4 px-3 overflow-y-scroll bg-white custom-scrollbar" style="direction: rtl;">
                      <div class="space-y-1" style="direction: ltr;">
                        <div
                          v-for="(category, i) in sortedCategories"
                          :key="`parent-cat-${i}`"
                          @mouseenter="selectParentCat(category.id)"
                          @click="selectParentCat(category.id)"
                          class="group px-4 py-3 rounded-xl text-[14.5px] font-bold transition-all duration-150 cursor-pointer"
                          :class="selectedParentCatId === category.id ? 'bg-[#f0f5fa] text-[#0d4d92] shadow-sm' : 'text-gray-700 hover:bg-gray-50 hover:text-[#0d4d92]'"
                          style="display: flex; align-items: center; justify-content: space-between; text-align: left; width: 100%;"
                        >
                          <div class="flex items-center gap-3 truncate">
                            <img
                              :src="getCategoryPhoto(category)"
                              class="w-9 h-9 rounded-lg object-contain bg-gray-50 p-1 border border-gray-100 transition-transform group-hover:scale-110 flex-shrink-0"
                              alt=""
                            />
                            <span class="truncate">{{ category.title }}</span>
                          </div>
                          <svg class="w-4 h-4 text-gray-400 group-hover:text-[#0d4d92] group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                          </svg>
                        </div>
                      </div>
                    </div>

                    <!-- Right Panel: Sub-Categories Grid -->
                    <div class="flex-grow h-full bg-gray-50/30 overflow-hidden flex flex-col" style="justify-content: flex-start !important; align-self: stretch !important; align-items: stretch !important;">
                      <!-- Header of Selected Parent Category -->
                      <div v-if="selectedParentCat" class="px-6 py-4 bg-white border-b border-gray-100/60 flex-shrink-0" style="display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; width: 100%;">
                        <div></div>
                        <h3 class="text-[15px] font-bold text-gray-900 tracking-wide uppercase text-center" style="margin: 0 !important; text-align: center !important;">
                          {{ selectedParentCat.title }}
                        </h3>
                        <div style="display: flex; justify-content: flex-end;">
                          <nuxt-link :to="categoryLink(selectedParentCat)" @click="closeCategoriesMegaMenu" class="text-[12.5px] font-bold text-[#0d4d92] hover:underline flex items-center gap-1">
                            <span>View All Products</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                          </nuxt-link>
                        </div>
                      </div>

                      <!-- Subcategories List Grid -->
                      <div v-if="selectedParentCat" class="flex-grow p-6 overflow-y-scroll custom-scrollbar" style="display: block !important; width: 100% !important;">
                        <div v-if="subcategories.length" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-4 gap-5" style="margin: 0 !important; padding: 0 !important; align-content: start !important; justify-content: start !important;">
                          <nuxt-link
                            v-for="(subCat, j) in subcategories"
                            :key="`sub-cat-${j}`"
                            :to="subCategoryLink(subCat, selectedParentCat)"
                            @click="closeCategoriesMegaMenu"
                            class="group bg-white p-4 rounded-2xl border border-gray-100/90 hover:shadow-lg hover:border-[#0d4d92]/30 hover:bg-[#f0f5fa]/20 transition-all duration-300 flex items-center gap-4"
                            style="display: flex !important; justify-content: flex-start !important; text-align: left !important; width: 100% !important;"
                          >
                            <img
                              :src="getSubCategoryPhoto(subCat, selectedParentCat)"
                              class="w-14 h-14 rounded-xl object-contain bg-gray-50 p-1.5 border border-gray-100 transition-transform duration-300 group-hover:scale-110 flex-shrink-0"
                              alt=""
                            />
                            <span class="text-[13.5px] font-bold text-gray-700 group-hover:text-[#0d4d92] transition-colors tracking-wide uppercase whitespace-normal break-words leading-tight">
                              {{ subCat.title }}
                            </span>
                          </nuxt-link>
                        </div>

                        <!-- Fallback empty state -->
                        <div v-else class="flex flex-col items-center justify-center py-16 text-gray-400">
                          <svg class="w-12 h-12 mb-3 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0l-3-3m3 3l3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                          </svg>
                          <span class="text-[13px] font-medium">No subcategories found</span>
                        </div>
                      </div>
                    </div>
                  </div>
                </transition>
              </div>

              <!-- Products Link -->
              <nuxt-link to="/search" class="flex items-center gap-2 text-gray-800 hover:text-[#0d4d92] transition-colors text-[14px] font-bold uppercase tracking-wide">
                <svg class="w-[18px] h-[18px] text-black" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                <span>Products</span>
              </nuxt-link>

              <!-- Other dynamic links from admin (if any) -->
              <nuxt-link v-for="(item, i) in headerLeft" :key="`l-${i}`" :to="getUrl(item)" class="flex items-center gap-2 text-gray-800 hover:text-[#0d4d92] transition-colors text-[14px] font-bold uppercase tracking-wide">
                <span>{{ getTitle(item) }}</span>
              </nuxt-link>
            </div>

            <!-- Mobile Right Side Icons (Only shown on mobile) -->
            <div class="hidden items-center gap-2 sm:gap-3">
              <!-- Quotation -->
              <button @click.prevent="openQuotationWizard" class="text-black hover:text-[#0d4d92] p-1 transition-colors border-0 bg-transparent outline-none">
                <svg class="w-[20px] h-[20px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
              </button>

              <!-- Wishlist -->
              <nuxt-link to="/profile/wishlists" class="text-black hover:text-[#0d4d92] p-1 transition-colors">
                <svg class="w-[20px] h-[20px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
              </nuxt-link>

              <!-- Compare -->
              <nuxt-link to="/profile/compared" class="text-black hover:text-[#0d4d92] p-1 transition-colors">
                <svg class="w-[20px] h-[20px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                </svg>
              </nuxt-link>

              <!-- Track Order -->
              <nuxt-link to="/track-order" class="text-black hover:text-[#0d4d92] p-1 transition-colors">
                <svg class="w-[20px] h-[20px]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                  <rect x="1" y="3" width="15" height="13" />
                  <polygon points="16 8 20 8 23 11 23 16 16 16 16 8" />
                  <circle cx="5.5" cy="18.5" r="2.5" />
                  <circle cx="18.5" cy="18.5" r="2.5" />
                </svg>
              </nuxt-link>

              <!-- Cart -->
              <nuxt-link to="/cart" class="text-black hover:text-[#0d4d92] p-1 relative transition-colors">
                <svg class="w-[20px] h-[20px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                <span v-if="cartCount > 0" class="absolute -top-1 -right-1.5 bg-[#0d4d92] text-white text-[8px] w-3.5 h-3.5 rounded-full flex items-center justify-center font-bold">{{ cartCount }}</span>
              </nuxt-link>
            </div>
          </div>

          <!-- Stretched Search Bar (Fills remaining 2/3 space perfectly) -->
          <div class="hidden lg:block flex-grow relative z-[120]" v-outside-click="blurSearchInput">
            <form @submit.prevent="search" class="flex items-center w-full bg-white rounded-lg overflow-hidden border border-gray-300 focus-within:border-[#0d4d92] focus-within:ring-1 focus-within:ring-[#0d4d92] transition-all">
              <input
                @focus="openSearchPopup"
                v-model="searchedText"
                type="text"
                placeholder="Search products..."
                class="w-full h-10 px-4 text-[14px] text-gray-800 bg-transparent border-0 outline-none"
                style="border: none !important; outline: none !important; box-shadow: none !important; border-radius: 0 !important; background: transparent !important;"
              >
              <button type="submit" class="bg-[#0d4d92] hover:bg-[#0c437f] text-white px-5 h-10 flex items-center justify-center transition-all flex-shrink-0" style="border: none !important; outline: none !important; margin: 0 !important; border-radius: 0 !important; box-shadow: none !important;">
                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
              </button>
            </form>
            <transition name="fade">
              <SearchPopup v-if="searchPopup" :searched-text="searchedText" @close="blurSearchInput" class="!absolute !top-full !left-0 !mt-2 rounded-2xl shadow-2xl border border-gray-100" style="width: 100%; min-width: 300px; lg:min-width: 450px; z-index: 99999 !important; overflow: visible !important;"/>
            </transition>
          </div>
        </div>


      </div>

      <!-- Mobile Only Search Bar (Full Width) -->
      <div class="block lg:hidden w-full px-4 pb-3 pt-1 relative" v-outside-click="blurSearchInput">
        <form @submit.prevent="search" class="flex items-center w-full bg-white rounded-lg overflow-hidden border border-gray-300 focus-within:border-[#0d4d92] focus-within:ring-1 focus-within:ring-[#0d4d92] transition-all">
          <input
            @focus="openSearchPopup"
            v-model="searchedText"
            type="text"
            placeholder="Search products..."
            class="w-full h-10 px-4 text-[14px] text-gray-800 bg-transparent border-0 outline-none"
            style="border: none !important; outline: none !important; box-shadow: none !important; border-radius: 0 !important; background: transparent !important;"
          >
          <button type="submit" class="bg-[#0d4d92] hover:bg-[#0c437f] text-white px-5 h-10 flex items-center justify-center transition-all flex-shrink-0" style="border: none !important; outline: none !important; margin: 0 !important; border-radius: 0 !important; box-shadow: none !important;">
            <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
          </button>
        </form>
        <transition name="fade">
          <SearchPopup v-if="searchPopup" :searched-text="searchedText" @close="blurSearchInput" class="!absolute !top-full !left-4 !right-4 !mt-2 rounded-2xl shadow-2xl border border-gray-100" style="z-index: 99999 !important; overflow: visible !important;"/>
        </transition>
      </div>

      <!-- Mobile Only Navigation Row -->
      <div class="flex lg:hidden items-center justify-between border-t border-gray-200 bg-white px-4 py-2.5 text-[13px] font-bold uppercase tracking-wide">
        <!-- Categories Trigger -->
        <button @click.prevent="toggleMobileMegaMenu" class="flex-1 flex items-center justify-center gap-2 py-2 text-gray-800 hover:text-[#0d4d92] border-r border-gray-100 transition-colors outline-none">
          <svg class="w-4 h-4 text-black" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <rect x="4" y="4" width="6" height="6" rx="1" />
            <rect x="14" y="4" width="6" height="6" rx="1" />
            <rect x="4" y="14" width="6" height="6" rx="1" />
            <rect x="14" y="14" width="6" height="6" rx="1" />
          </svg>
          <span>CATEGORIES</span>
        </button>

        <!-- Products Link -->
        <nuxt-link to="/search" class="flex-1 flex items-center justify-center gap-2 py-2 text-gray-800 hover:text-[#0d4d92] transition-colors">
          <svg class="w-4 h-4 text-black" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
          </svg>
          <span>Products</span>
        </nuxt-link>
      </div>

      <!-- Mobile Accordion Menu Container -->
      <transition name="fade">
        <div v-if="showMobileMegaMenu" class="block lg:hidden bg-white border-t border-gray-100 max-h-[70vh] overflow-y-auto">
          <div class="px-4 py-2 divide-y divide-gray-100">
            <div v-for="(category, i) in sortedCategories" :key="`mob-cat-${i}`" class="py-2.5">
              <!-- Parent Category Header -->
              <button @click.prevent="toggleMobileParent(category.id)" class="w-full px-1 text-[13.5px] font-semibold text-gray-800 hover:text-[#0d4d92] outline-none" style="display: flex; align-items: center; justify-content: space-between; text-align: left; width: 100%; border: none; background: transparent; padding-top: 4px; padding-bottom: 4px;">
                <span class="text-gray-800 hover:text-[#0d4d92]">{{ category.title }}</span>
                <svg class="w-4 h-4 text-gray-400 transition-transform duration-200" :class="{'rotate-180': mobileExpandedParentId === category.id}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                </svg>
              </button>

              <!-- Nested Subcategories Accordion -->
              <div v-if="mobileExpandedParentId === category.id" class="pl-7 mt-2 pb-2 space-y-2.5 border-l border-gray-100 ml-2.5">
                <nuxt-link
                  v-for="(subCat, j) in (category.in_footer_child || category.public_sub_categories || [])"
                  :key="`mob-sub-${j}`"
                  :to="subCategoryLink(subCat, category)"
                  @click="closeMobileMegaMenu"
                  class="block py-0.5 text-[12.5px] font-semibold text-gray-700 hover:text-[#0d4d92] transition-colors"
                >
                  {{ subCat.title }}
                </nuxt-link>
                <!-- View All Link for Parent Category -->
                <nuxt-link :to="categoryLink(category)" @click="closeMobileMegaMenu" class="block text-[12.5px] font-bold text-[#0d4d92] pt-1.5 hover:underline">
                  View All {{ category.title }} →
                </nuxt-link>
              </div>
            </div>
          </div>
        </div>
      </transition>
    </div>

    <!-- Quotation Wizard Modal -->
    <QuotationWizardModal v-if="showQuotationWizard" @close="showQuotationWizard = false" />

    <!-- Mobile Bottom Navigation Bar -->
    <div class="lg:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 shadow-[0_-4px_10px_rgba(0,0,0,0.05)] z-[150] flex justify-around items-center py-2 px-2 safe-area-bottom text-black">
      <!-- Quotation -->
      <button @click.prevent="openQuotationWizard" class="flex flex-col items-center justify-center flex-1 text-black hover:text-[#0d4d92] transition-colors border-0 bg-transparent outline-none">
        <svg class="w-[20px] h-[20px] text-black" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
        <span class="text-[10px] font-normal mt-1 tracking-tight text-black">Quotation</span>
      </button>

      <!-- Wishlist -->
      <nuxt-link to="/profile/wishlists" class="flex flex-col items-center justify-center flex-1 transition-colors hover:text-[#0d4d92]" :class="route.path === '/profile/wishlists' ? 'text-[#0d4d92]' : 'text-black'">
        <svg class="w-[20px] h-[20px]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
        </svg>
        <span class="text-[10px] font-normal mt-1 tracking-tight">Wishlist</span>
      </nuxt-link>

      <!-- Compare -->
      <nuxt-link to="/profile/compared" class="flex flex-col items-center justify-center flex-1 transition-colors hover:text-[#0d4d92]" :class="route.path === '/profile/compared' ? 'text-[#0d4d92]' : 'text-black'">
        <svg class="w-[20px] h-[20px]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
        </svg>
        <span class="text-[10px] font-normal mt-1 tracking-tight">Compare</span>
      </nuxt-link>

      <!-- Track Order -->
      <nuxt-link to="/track-order" class="flex flex-col items-center justify-center flex-1 transition-colors hover:text-[#0d4d92]" :class="route.path === '/track-order' ? 'text-[#0d4d92]' : 'text-black'">
        <svg class="w-[20px] h-[20px]" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
          <rect x="1" y="3" width="15" height="13" />
          <polygon points="16 8 20 8 23 11 23 16 16 16 16 8" />
          <circle cx="5.5" cy="18.5" r="2.5" />
          <circle cx="18.5" cy="18.5" r="2.5" />
        </svg>
        <span class="text-[10px] font-normal mt-1 tracking-tight">Track Order</span>
      </nuxt-link>

      <!-- Cart -->
      <nuxt-link to="/cart" class="flex flex-col items-center justify-center flex-1 relative transition-colors hover:text-[#0d4d92]" :class="route.path === '/cart' ? 'text-[#0d4d92]' : 'text-black'">
        <div class="relative">
          <svg class="w-[20px] h-[20px]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
          </svg>
          <span v-if="cartCount > 0" class="absolute -top-1.5 -right-2 bg-[#0d4d92] text-white text-[8px] w-3.5 h-3.5 rounded-full flex items-center justify-center font-bold">{{ cartCount }}</span>
        </div>
        <span class="text-[10px] font-normal mt-1 tracking-tight">Cart</span>
      </nuxt-link>
    </div>

  </header>
</template>

<script setup>
  import {storeToRefs} from "pinia";
  import {computed, onUnmounted} from "vue";
  import {navigateTo} from "nuxt/app";
  import {useConstants} from "~/composables/useConstants";
  import {onMounted} from "vue";
  import {useLanguageStore} from "~/store/language";
  import {useCartStore} from "~/store/cart";
  import {useUserStore} from "~/store/user";
  import {useCommonStore} from "~/store/common";
  import {useListingStore} from "~/store/listing";
  import {useAuthStore} from "~/store/auth";
  import {useUtils} from "~/composables/useUtils";

  const languageStore = useLanguageStore();
  const {setDefaultLanguage, getLangData} = languageStore;
  const {currentLanguage, languages, langCode} = storeToRefs(languageStore);
  const cartStore = useCartStore();
  const {emptyCartProduct, setCartCount} = cartStore;
  const {cartCount} = storeToRefs(cartStore);
  const userStore = useUserStore();
  const {profile} = storeToRefs(userStore);
  const {setProfile, getUserToken} = userStore;
  const commonStore = useCommonStore();
  const {site_setting, setting, topBanner, headerLinks, categories} = storeToRefs(commonStore);
  const {bgGetRequest} = commonStore;
  const listingStore = useListingStore();
  const {searched} = storeToRefs(listingStore);
  const {updateSearch, setSearchedSuggestion} = listingStore;
  const authStore = useAuthStore();
  const {authenticated} = storeToRefs(authStore);
  const {logUserOut} = authStore;
  const isLoggedIn = computed(() => authenticated.value || false);
  const route = useRoute();
  const showTextLogo = ref(false);
  const { showQuotationWizard } = useQuotationState();
  const openQuotationWizard = () => {
    showQuotationWizard.value = true;
  };
  const handleLogoError = () => { showTextLogo.value = true; };
  const showDropdown = ref(false);
  const closeDropdown = () => { showDropdown.value = false; };
  const toggleDropdown = () => { showDropdown.value = !showDropdown.value; };
  const userLogOut = async () => {
    closeDropdown();
    await bgGetRequest({ params: '', lang: langCode.value, api: 'logout' });
    logUserOut(); emptyCartProduct();
    const r = useRoute();
    const isAuthPage = r.meta.middleware.findIndex(i => i === 'auth');
    if (isAuthPage > -1) return navigateTo('/');
    else window.location.reload();
  };
  const {setLocale} = useI18n();
  const selectedLanguage = (data) => {
    setLocale(data.key);
    document.cookie = 'currentLanguage=' + data.key + '; path=/; max-age=' + 365 * 60 * 60 * 24;
    location.reload();
  };
  const searchPopup = ref(false);
  const searchFocused = ref(false);
  const searchedText = ref('');
  const headerSticky = ref(false);
  const {getImageURL, getThumbImageURL, getUrl, getTitle, categoryLink, productLink} = useUtils();

  // Categories Mega Menu State and Helpers
  const showMegaMenu = ref(false);
  const showMobileMegaMenu = ref(false);
  const selectedParentCatId = ref(null);
  const mobileExpandedParentId = ref(null);

  const toggleMobileMegaMenu = () => {
    showMobileMegaMenu.value = !showMobileMegaMenu.value;
  };

  const closeMobileMegaMenu = () => {
    showMobileMegaMenu.value = false;
  };

  const sortedCategories = computed(() => {
    if (!categories.value || !Array.isArray(categories.value)) return [];
    const cats = [...categories.value];
    const compIdx = cats.findIndex(c => c.slug === 'computer-systems');
    if (compIdx > -1) {
      const [comp] = cats.splice(compIdx, 1);
      cats.unshift(comp);
    }
    return cats;
  });

  const selectedParentCat = computed(() => {
    const cats = sortedCategories.value;
    if (!cats || cats.length === 0) return null;
    if (!selectedParentCatId.value) {
      selectedParentCatId.value = cats[0].id;
    }
    return cats.find(c => c.id === selectedParentCatId.value) || cats[0];
  });

  const subcategories = computed(() => {
    if (!selectedParentCat.value) return [];
    return selectedParentCat.value.in_footer_child || selectedParentCat.value.public_sub_categories || [];
  });

  const selectParentCat = (catId) => {
    selectedParentCatId.value = catId;
  };

  const toggleCategoriesMegaMenu = () => {
    showMegaMenu.value = !showMegaMenu.value;
  };

  const closeCategoriesMegaMenu = () => {
    showMegaMenu.value = false;
  };

  const toggleMobileParent = (catId) => {
    if (mobileExpandedParentId.value === catId) {
      mobileExpandedParentId.value = null;
    } else {
      mobileExpandedParentId.value = catId;
    }
  };

  const subCategoryLink = (subCat, parentCat) => {
    if (subCat) {
      return `/all/${subCat.slug}`;
    }
    return '/';
  };

  const getSubCategoryPhoto = (subCat, parentCat) => {
    const premiumImages = {
      'computer-systems': '/categories/cat_computer_systems.png',
      'components': '/categories/cat_components.png',
      'security-solutions': '/categories/cat_security.png',
      'point-of-sale': '/categories/cat_pos.png',
      'gaming': '/categories/cat_gaming.png',
      'connectors-and-convertors': '/categories/cat_connectors.png',
      'camera-and-recorder': '/categories/cat_camera.png',
      'network': '/categories/cat_network.png',
      'audio': '/categories/cat_audio.png',
      'accessories': '/categories/cat_accessories.png',
      'printers--supplies': '/categories/cat_printers_supplies.png',
      'cables': '/categories/cat_cables.png',
      
      // Rescued Sub-categories
      'network-cables': '/images/network-cables.png',
      'fiber-optic-cable': '/images/fiber-optic-cable.png',
      'usb-extension-cables': '/images/usb-extension-cables.png',
      'usb-cables': '/images/usb-cables.png',
      'audio-cables': '/images/audio-cables.png',
      'hdmi-cables': '/images/hdmi-cables.png',
      'vga-cables': '/images/vga-cables.png',
      'display-cables': '/images/display-cables.png',
      'data-cable': '/images/data-cable.png',
      'printer-cables': '/images/printer-cables.png',
      'power-cables': '/images/power-cables.png',
      'digital-optical-audio-cables': '/images/digital-optical-audio-cables.png',
      'aux--rca-cables': '/images/aux--rca-cables.png',
      'coaxial-cables': '/images/coaxial-cables.png',
      'sata-cable': '/images/sata-cable.png',
      'printers': '/images/printers.png',
      'scanners': '/images/scanners.png',
      'printer-supplies': '/images/printer-supplies.png'
    };

    if (subCat && premiumImages[subCat.slug]) {
      return premiumImages[subCat.slug];
    }

    if (subCat?.image) {
      return getImageURL(subCat.image);
    }

    // Keyword matching fallback
    const title = (subCat?.title || '').toLowerCase();
    const slug = (subCat?.slug || '').toLowerCase();

    if (slug.includes('cable') || slug.includes('wire') || title.includes('cable') || title.includes('wire')) {
      return '/categories/cat_cables.png';
    }
    if (slug.includes('router') || slug.includes('switch') || slug.includes('network') || slug.includes('vpn') || slug.includes('ap') || title.includes('router') || title.includes('switch') || title.includes('network')) {
      return '/categories/cat_network.png';
    }
    if (slug.includes('gaming') || slug.includes('controller') || slug.includes('game') || title.includes('gaming') || title.includes('game')) {
      return '/categories/cat_gaming.png';
    }
    if (slug.includes('camera') || slug.includes('security') || slug.includes('cctv') || slug.includes('dvr') || title.includes('camera') || title.includes('security')) {
      return '/categories/cat_camera.png';
    }
    if (slug.includes('printer') || slug.includes('scanner') || slug.includes('ink') || title.includes('printer') || title.includes('scanner')) {
      return '/categories/cat_printers_supplies.png';
    }
    if (slug.includes('audio') || slug.includes('speaker') || slug.includes('headphone') || title.includes('audio') || title.includes('speaker') || title.includes('sound')) {
      return '/categories/cat_audio.png';
    }
    if (slug.includes('pos') || slug.includes('sale') || title.includes('pos') || title.includes('point of sale')) {
      return '/categories/cat_pos.png';
    }
    if (slug.includes('connector') || slug.includes('converter') || slug.includes('adapter') || slug.includes('splitter') || title.includes('connector') || title.includes('converter')) {
      return '/categories/cat_connectors.png';
    }
    if (slug.includes('component') || slug.includes('ram') || slug.includes('ssd') || slug.includes('cpu') || title.includes('component')) {
      return '/categories/cat_components.png';
    }
    if (slug.includes('computer') || slug.includes('system') || slug.includes('pc') || slug.includes('laptop') || title.includes('computer') || title.includes('laptop')) {
      return '/categories/cat_computer_systems.png';
    }

    // Default to parent category's photo for visual consistency
    if (parentCat) {
      return getCategoryPhoto(parentCat);
    }

    return '/categories/cat_accessories.png';
  };

  const getCategoryPhoto = (category) => {
    if (category?.image) {
      return getImageURL(category.image);
    }
    const slug = (category?.slug || '').toLowerCase();
    const title = (category?.title || '').toLowerCase();
    const map = {
      'computer-systems': '/categories/cat_computer_systems.png',
      'components': '/categories/cat_components.png',
      'security-solutions': '/categories/cat_security.png',
      'point-of-sale': '/categories/cat_pos.png',
      'gaming': '/categories/cat_gaming.png',
      'connectors-and-convertors': '/categories/cat_connectors.png',
      'connectors-converters': '/categories/cat_connectors.png',
      'camera-and-recorder': '/categories/cat_camera.png',
      'camera-recorder': '/categories/cat_camera.png',
      'network': '/categories/cat_network.png',
      'audio': '/categories/cat_audio.png',
      'accessories': '/categories/cat_accessories.png',
      'printers--supplies': '/categories/cat_printers_supplies.png',
      'printers-supplies': '/categories/cat_printers_supplies.png',
      'cables': '/categories/cat_cables.png',
    };
    if (map[slug]) return map[slug];

    // Keyword-based fallback using slug and title
    if (slug.includes('cable') || slug.includes('wire') || title.includes('cable')) return '/categories/cat_cables.png';
    if (slug.includes('network') || slug.includes('router') || slug.includes('switch') || title.includes('network')) return '/categories/cat_network.png';
    if (slug.includes('gaming') || slug.includes('game') || title.includes('gaming') || title.includes('game')) return '/categories/cat_gaming.png';
    if (slug.includes('camera') || slug.includes('cctv') || slug.includes('security') || title.includes('camera') || title.includes('security')) return '/categories/cat_security.png';
    if (slug.includes('printer') || slug.includes('scanner') || title.includes('printer') || title.includes('scanner')) return '/categories/cat_printers_supplies.png';
    if (slug.includes('audio') || slug.includes('speaker') || slug.includes('headphone') || title.includes('audio') || title.includes('sound') || title.includes('speaker')) return '/categories/cat_audio.png';
    if (slug.includes('pos') || slug.includes('sale') || title.includes('pos') || title.includes('point of sale')) return '/categories/cat_pos.png';
    if (slug.includes('connector') || slug.includes('converter') || slug.includes('adapter') || title.includes('connector') || title.includes('converter')) return '/categories/cat_connectors.png';
    if (slug.includes('component') || slug.includes('ram') || slug.includes('ssd') || slug.includes('cpu') || title.includes('component') || title.includes('memory')) return '/categories/cat_components.png';
    if (slug.includes('computer') || slug.includes('system') || slug.includes('laptop') || slug.includes('monitor') || title.includes('computer') || title.includes('laptop') || title.includes('monitor')) return '/categories/cat_computer_systems.png';

    return '/categories/cat_accessories.png';
  };

  const getCategoryIcon = (slug) => {
    const icons = {
      'computer-systems': `
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <rect x="2" y="3" width="20" height="14" rx="2" ry="2"/>
          <line x1="8" y1="21" x2="16" y2="21"/>
          <line x1="12" y1="17" x2="12" y2="21"/>
        </svg>
      `,
      'components': `
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <rect x="2" y="4" width="20" height="16" rx="2"/>
          <path d="M6 8h4v4H6zM14 8h4v4h-4zM6 14h12v2H6z"/>
        </svg>
      `,
      'security-solutions': `
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
        </svg>
      `,
      'point-of-sale': `
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <rect x="2" y="4" width="20" height="12" rx="2"/>
          <line x1="2" y1="12" x2="22" y2="12"/>
          <path d="M6 20h12"/>
        </svg>
      `,
      'gaming': `
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M6 12h4m-2-2v4M15 11h.01M18 13h.01"/>
          <rect x="2" y="6" width="20" height="12" rx="3"/>
        </svg>
      `,
      'network': `
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <rect x="16" y="16" width="6" height="6" rx="1"/>
          <rect x="2" y="16" width="6" height="6" rx="1"/>
          <rect x="9" y="2" width="6" height="6" rx="1"/>
          <path d="M12 8v8M5 16v-4h14v4"/>
        </svg>
      `,
      'audio': `
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M9 18V5l12-2v13"/>
          <circle cx="6" cy="18" r="3"/>
          <circle cx="18" cy="16" r="3"/>
        </svg>
      `,
      'accessories': `
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <rect x="6" y="2" width="12" height="20" rx="2" ry="2"/>
          <circle cx="12" cy="18" r="1"/>
        </svg>
      `,
      'printers--supplies': `
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2"/>
          <rect x="6" y="14" width="12" height="8"/>
        </svg>
      `,
      'cables': `
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M12 2v20M17 5H7M17 19H7"/>
        </svg>
      `
    };
    return icons[slug] || `
      <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path d="M4 6h16M4 12h16M4 18h16"/>
      </svg>
    `;
  };

  watch(() => route.path, () => {
    closeCategoriesMegaMenu();
    closeMobileMegaMenu();
  });
  const boldNavItems = ['home', 'products', 'categories', 'brands'];
  const navLinkClass = (title) => [
    'block px-3 lg:px-5 py-3 text-white text-[13px] lg:text-[15px] whitespace-nowrap hover:bg-[#0d3a7a] transition-all duration-300',
    'font-medium capitalize-first'
  ];
  const filterLinks = (links) => {
    const toRemove = ['track', 'faq', 'help', 'contact', 'home', 'brands', 'categories', 'discover products', 'offers', 'hot deals'];
    return links.filter(link => {
      const title = getTitle(link).toLowerCase();
      const url = getUrl(link).toLowerCase();
      return !toRemove.some(term => title.includes(term) || url.includes(term)) && url !== '/';
    });
  };

  const headerLeft = computed(() => filterLinks(headerLinks.value?.left || []));
  const headerRight = computed(() => filterLinks(headerLinks.value?.right || []));
  const cartCountCom = computed(() => profile.value?.cart_count);
  const username = computed(() => profile.value?.name?.split(' ')[0]);
  const email = computed(() => setting.value?.email);
  const phone = computed(() => setting.value?.phone);
  watch(searchedText, (newVal) => {
    if (newVal && newVal.length > 0) {
      searchPopup.value = true;
    } else {
      try {
        let history = JSON.parse(localStorage.getItem('recent_searches') || '[]');
        if (history.length > 0) {
          searchPopup.value = true;
        } else {
          searchPopup.value = false;
        }
      } catch(e) {
        searchPopup.value = false;
      }
    }
    searchFocused.value = true;
  });

  const openSearchPopup = () => { 
    searchFocused.value = true; 
    if (searchedText.value && searchedText.value.length > 0) {
      searchPopup.value = true; 
    } else {
      try {
        let history = JSON.parse(localStorage.getItem('recent_searches') || '[]');
        if (history.length > 0) {
          searchPopup.value = true;
        }
      } catch(e) {}
    }
  };
  const blurSearchInput = () => { 
    searchFocused.value = false; 
    setTimeout(() => { 
      if (!searchFocused.value) searchPopup.value = false; 
    }, 300); 
  };
  const setQFromRoute = () => { searchedText.value = route?.query?.q || ''; };
  const search = () => {
    if (searchedText.value) {
      try {
        let history = JSON.parse(localStorage.getItem('recent_searches') || '[]');
        history = history.filter(h => h.toLowerCase() !== searchedText.value.toLowerCase());
        history.unshift(searchedText.value);
        if (history.length > 5) history.pop();
        localStorage.setItem('recent_searches', JSON.stringify(history));
      } catch(e) {}

      if (searchedText.value !== searched.value) {
        navigateTo(`/search?q=${searchedText.value}`);
        updateSearch(searchedText.value);
      }
      blurSearchInput();
    }
  };
  const headerWrapperRef = ref(null);
  let observer = null;
  const handleIntersection = (entries) => { entries.forEach((e) => { headerSticky.value = !e.isIntersecting; }); };
  onMounted(async () => {
    setQFromRoute(); updateSearch(searchedText.value);
    if (cartCountCom.value) setCartCount(cartCountCom.value);
    await nextTick();
    observer = new IntersectionObserver(handleIntersection, { root: null, rootMargin: '0px', threshold: 0 });
    if (headerWrapperRef.value) observer.observe(headerWrapperRef.value);
  });
  onUnmounted(() => { if (observer) observer.disconnect(); });
</script>

<style>
.custom-scrollbar {
  scrollbar-width: auto;
  scrollbar-color: #0d4d92 #f1f5f9;
}
.custom-scrollbar::-webkit-scrollbar {
  width: 8px;
}
.custom-scrollbar::-webkit-scrollbar-track {
  background: #f1f5f9;
  border-radius: 4px;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
  background-color: #0d4d92;
  border-radius: 4px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
  background-color: #083b72;
}
</style>

<style scoped>
.mobile-scroll {
  overflow-x: auto;
  -ms-overflow-style: none;  /* IE and Edge */
  scrollbar-width: none;  /* Firefox */
}
.mobile-scroll::-webkit-scrollbar {
  display: none;
}

/* Force hide mobile icons on desktop */
@media (min-width: 1025px) {
  .lg\:hidden {
    display: none !important;
  }
}

@media (min-width: 1024px) {
  .top-bar-grid {
    display: grid !important;
    grid-template-columns: 1fr auto 1fr !important;
    align-items: center !important;
  }
}
</style>
