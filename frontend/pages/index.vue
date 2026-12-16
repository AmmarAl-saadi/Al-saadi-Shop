<template>
    <div style="background:#FFFFFF;min-height:100vh;padding-top:0;">
        <div class="max-w-[1800px] mx-auto px-0">


            <!-- Hero Slider -->
            <home-hero :slider="slider" />

            <!-- Trust Bar (Relocated) -->
            <static-section :site-features="siteFeatures" />

            <!-- Static Categories Icon Bar + Brands -->
            <StaticCategoriesBrands />

            <!-- Promotional Sections (Hardcoded for Live Server) -->
            <div class="mt-4 px-2 md:px-0">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                
                <!-- Computer Systems Section -->
                <div style="background:#FFFFFF;border:1px solid #DDDDDD;" class="p-4 md:p-8 flex flex-col sm:flex-row items-center justify-between group gap-6">
                  <div class="flex-1 text-center sm:text-left">
                    <h2 class="font-bold leading-tight mb-2 uppercase text-[22px] md:text-[28px]" style="color:#0A3D91;">Computer Systems</h2>
                    <p class="mb-4 pr-0 sm:pr-4" style="font-size:14px;color:#666666;">Workstations, desktops, and customized PCs.</p>
                    <nuxt-link to="/all/computer-systems" class="font-medium uppercase inline-block border-b-2 border-transparent hover:border-[#0A3D91] transition-all" style="font-size:13px;color:#0A3D91;">FIND OUT MORE →</nuxt-link>
                  </div>
                  <div class="w-[120px] h-[120px] md:w-[160px] md:h-[160px] flex-shrink-0">
                    <img src="/categories/cat_computer_systems.png" class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-500" alt="Computer Systems">
                  </div>
                </div>

                <!-- Gaming Section -->
                <div style="background:#FFFFFF;border:1px solid #DDDDDD;" class="p-4 md:p-8 flex flex-col sm:flex-row items-center justify-between group gap-6">
                  <div class="flex-1 text-center sm:text-left">
                    <h2 class="font-bold leading-tight mb-2 uppercase text-[22px] md:text-[28px]" style="color:#0A3D91;">Gaming Section</h2>
                    <p class="mb-4 pr-0 sm:pr-4" style="font-size:14px;color:#666666;">Gaming Accessories, RGB Builds and Gears.</p>
                    <nuxt-link to="/all/gaming" class="font-medium uppercase inline-block border-b-2 border-transparent hover:border-[#0A3D91] transition-all" style="font-size:13px;color:#0A3D91;">FIND OUT MORE →</nuxt-link>
                  </div>
                  <div class="w-[120px] h-[120px] md:w-[160px] md:h-[160px] flex-shrink-0">
                    <img src="/categories/cat_gaming.png" class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-500" alt="Gaming Section">
                  </div>
                </div>

                <!-- Security Solutions Section -->
                <div style="background:#FFFFFF;border:1px solid #DDDDDD;" class="p-4 md:p-8 flex flex-col sm:flex-row items-center justify-between group gap-6">
                  <div class="flex-1 text-center sm:text-left">
                    <h2 class="font-bold leading-tight mb-2 uppercase text-[22px] md:text-[28px]" style="color:#0A3D91;">Security Solutions</h2>
                    <p class="mb-4 pr-0 sm:pr-4" style="font-size:14px;color:#666666;">CCTV, Intercom, Access Control, and Fire Alarms</p>
                    <nuxt-link to="/all/security-solutions" class="font-medium uppercase inline-block border-b-2 border-transparent hover:border-[#0A3D91] transition-all" style="font-size:13px;color:#0A3D91;">EXPLORE COLLECTION →</nuxt-link>
                  </div>
                  <div class="w-[120px] h-[120px] md:w-[160px] md:h-[160px] flex-shrink-0">
                    <img src="/categories/cat_security.png" class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-500" alt="Security Solutions">
                  </div>
                </div>

                <!-- Network Solutions Section -->
                <div style="background:#FFFFFF;border:1px solid #DDDDDD;" class="p-4 md:p-8 flex flex-col sm:flex-row items-center justify-between group gap-6">
                  <div class="flex-1 text-center sm:text-left">
                    <h2 class="font-bold leading-tight mb-2 uppercase text-[22px] md:text-[28px]" style="color:#0A3D91;">Network Solutions</h2>
                    <p class="mb-4 pr-0 sm:pr-4" style="font-size:14px;color:#666666;">High-Speed Routers, Switches, and Infrastructure</p>
                    <nuxt-link to="/all/network" class="font-medium uppercase inline-block border-b-2 border-transparent hover:border-[#0A3D91] transition-all" style="font-size:13px;color:#0A3D91;">EXPLORE COLLECTION →</nuxt-link>
                  </div>
                  <div class="w-[120px] h-[120px] md:w-[160px] md:h-[160px] flex-shrink-0">
                    <img src="/categories/cat_network.png" class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-500" alt="Network Solutions">
                  </div>
                </div>

              </div>
            </div>

            <!-- Omada Network Banner -->
            <div class="mt-4 px-2 md:px-0">
              <nuxt-link to="/all/network" class="block relative group overflow-hidden rounded-2xl border border-[#DDDDDD] shadow-sm">
                <div class="h-[220px] sm:h-[280px] md:h-[350px] w-full overflow-hidden">
                  <img src="/images/omada_banner_clean.png" alt="Omada Network" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                </div>
                <!-- Premium Overlay -->
                <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/40 to-transparent flex flex-col justify-center px-6 md:px-12">
                  <div class="flex items-center gap-3 mb-2 md:mb-4">
                     <span class="w-6 md:w-8 h-[2px] bg-[#0A3D91]"></span>
                     <span class="text-white text-[10px] md:text-sm font-black uppercase tracking-widest">Enterprise Solutions</span>
                  </div>
                  <h2 class="text-white text-2xl sm:text-4xl md:text-6xl font-black leading-tight uppercase mb-2 md:mb-4">Network Solutions</h2>
                  <p class="text-white/90 text-xs md:text-lg max-w-[280px] md:max-w-none font-medium mb-4 md:mb-6 line-clamp-2 md:line-clamp-none">Advanced Intuitive UI and Enhanced Interaction for Smarter Networking.</p>
                  <div>
                    <span class="inline-block bg-[#0A3D91] text-white text-[10px] md:text-xs font-black uppercase tracking-widest px-4 md:px-8 py-2 md:py-3 rounded-lg hover:bg-blue-700 transition-all">Explore Collection →</span>
                  </div>
                </div>
              </nuxt-link>
            </div>

            <div v-if="flashSales && flashSales.length" class="mt-4 mb-4" style="background:#FFFFFF;border:1px solid #DDDDDD;">
              <flashSale :flash-sales="flashSales" />
            </div>

            <!-- Product Collections -->
            <div class="space-y-4 mt-4">
              <div v-for="(value, index) in productCollection" :key="index" style="background:#FFFFFF;border:1px solid #DDDDDD;">
                <products-slider :collection="value" />
              </div>
            </div>

            <!-- Product Grid -->
            <div v-if="productGrid" class="mt-4" style="background:#FFFFFF;border:1px solid #DDDDDD;">
              <div class="relative flex items-center justify-center px-4 py-2" style="border-bottom:2px solid #0A3D91;">
                <h2 class="font-bold uppercase" style="font-size:14px;color:#0A3D91;">{{ productGrid.title }}</h2>
                <nuxt-link class="absolute right-4 font-bold uppercase" style="font-size:12px;color:#000000;" :to="collectionLink(productGrid)"><span class="underline">View All</span></nuxt-link>
              </div>
              <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5" style="border-top:1px solid #DDDDDD;border-left:1px solid #DDDDDD;">
                <ProductTile
                  v-for="(value, index) in productGrid.products"
                  :key="`prod-${index}`"
                  :product="value"
                  style="border-right:1px solid #DDDDDD;border-bottom:1px solid #DDDDDD;"
                />
              </div>
            </div>






        </div>
    </div>
</template>



<script setup>

    import {useHomeStore} from "~/store/home";
    import {useCommonStore} from "~/store/common";
    import {storeToRefs} from "pinia";
    import {useLanguageStore} from "~/store/language";
    import {useAsyncData} from "nuxt/app";
    import {useUtils} from "~/composables/useUtils";
    import {useMetaData} from "~/composables/useMetaData";
    import {useConstants} from "~/composables/useConstants";

    definePageMeta({
        middleware: ['common-middleware'],
        layout: 'default',
    });

    const languageStore = useLanguageStore();
    const {langCode} = storeToRefs(languageStore);


    const commonStore = useCommonStore();
    const {unAuthGet} = commonStore;
    const {topBanner} = storeToRefs(commonStore);

    const homeStore = useHomeStore();
    const {hasHomeData} = storeToRefs(homeStore);
    const {setHomeData} = homeStore;


    const {data, pending, error} = await useAsyncData('home', async () => {
        const response = await unAuthGet({api: 'home', params: '', lang: langCode.value});
        if (response && response.data) {
            setHomeData(response);
            return response.data;
        }
        return {};
    }, { server: false });

    const {customScripts, site_setting} = storeToRefs(commonStore);
    const {pageMeta, preloadScript} = useMetaData();
    const {getImageURL, collectionLink} = useUtils();

    const {
        featuredCategories, flashSales, collections,
        featuredBrands, slider, banners, siteFeatures
    } = storeToRefs(homeStore);

    const heroMain = computed(() => {
        return slider.value?.main ? slider.value.main[0] : null;
    });

    const heroRightTop = computed(() => {
        return slider.value?.right_top || null;
    });

    const heroRightBottom = computed(() => {
        return slider.value?.right_bottom || null;
    });

    const getPreloadImages = computed(() => {
        return {
            link: [
                preloadScript(getImageURL(heroMain.value?.image), 'image'),
                preloadScript(getImageURL(heroRightTop.value?.image), 'image'),
                preloadScript(getImageURL(heroRightBottom.value?.image), 'image'),
                preloadScript(getImageURL(topBanner.value?.image), 'image'),
            ]
        }
    });

    useHead({
        ...pageMeta({
            ...site_setting.value,
            ...{image_url: getImageURL(site_setting.value.header_logo)}
        }),
        ...getPreloadImages.value
    });

    const hasSiteFeatures = computed(() => {
        return siteFeatures.value?.length
    });

    const banner5 = computed(() => {
        return bannerData.value?.banner5;
    });

    const banner6 = computed(() => {
        return bannerData.value?.banner6;
    });

    const featuredBanner = computed(() => {
        return bannerData.value?.banner1;
    });

    const productCollection = computed(() => {
        if (collections.value && collections.value.length > 0) {
            // Filter out 'Exclusive' collection from sliders
            let col = JSON.parse(JSON.stringify(collections.value.filter(c => c.slug !== 'exclusive')));

            // All products from all collections for 'Recommended' mix
            const allProducts = col.flatMap(c => c.products || []);

            // Check if 'RECOMMENDED FOR YOU' or 'Gaming Chair' exists
            let recommendedExists = false;
            col = col.map(c => {
              if (c.title && (c.title.toUpperCase() === 'GAMING CHAIR' || c.title.toUpperCase() === 'RECOMMENDED FOR YOU')) {
                recommendedExists = true;
                return { 
                    ...c, 
                    title: 'RECOMMENDED FOR YOU',
                    // Mix in some random products from all categories
                    products: allProducts.length > 0 ? allProducts.sort(() => 0.5 - Math.random()).slice(0, 10) : c.products
                };
              }
              return c;
            });

            // If it doesn't exist, and we have products, let's inject it at the top
            if (!recommendedExists && allProducts.length > 0) {
                col.unshift({
                    id: 'static-recommended',
                    title: 'RECOMMENDED FOR YOU',
                    slug: 'recommended',
                    products: allProducts.sort(() => 0.5 - Math.random()).slice(0, 10)
                });
            }

            // Limit sections for cleaner UI and exclude the last one which is shown in the grid below
            const result = col.length > 1 ? col.slice(0, -1).slice(0, 6) : [];
            
            // Randomize the recommended section specifically on every access
            return result.map(c => {
                if (c.title === 'RECOMMENDED FOR YOU') {
                    return { ...c, products: [...allProducts].sort(() => 0.5 - Math.random()).slice(0, 10) };
                }
                return c;
            });
        }
        return [];
    });

    const productGrid = computed(() => {
        const filtered = collections.value?.filter(c => c.slug !== 'exclusive') || [];
        if (filtered.length === 0) return null;
        
        const col = JSON.parse(JSON.stringify(filtered.slice(-1)?.pop()));
        
        // Always randomize the grid if it's the Recommended section
        if (col && col.title && (col.title.toUpperCase() === 'GAMING CHAIR' || col.title.toUpperCase() === 'RECOMMENDED FOR YOU')) {
          col.title = 'RECOMMENDED FOR YOU';
          const allProducts = collections.value.flatMap(c => c.products || []);
          col.products = [...allProducts].sort(() => 0.5 - Math.random()).slice(0, 15);
        }
        return col;
    });

    const {bannerType} = useConstants();

    const exclusiveBanners = computed(() => {
        return banners.value?.filter(i => i.type === 10) || [];
    });

    const bannerData = computed(() => {
        let banner = {
            banner1: null,
            banner2: null,
            banner3: null,
            banner4: null,
            banner5: null,
            banner6: null
        };

        banners.value?.forEach(i => {
            banner['banner' + bannerType['BANNER_' + i.type]] = i;
        });
        return banner;
    });

</script>

