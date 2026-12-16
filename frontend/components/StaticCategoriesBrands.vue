<template>
  <div>

    <!-- ══════════════════════════════════════════
         QUICK CATEGORY ICON BAR (CityCenter style)
    ══════════════════════════════════════════ -->
    <div style="background:#FFFFFF;border-top:1px solid #EEEEEE;border-bottom:1px solid #EEEEEE;">
      <div class="max-w-[1800px] mx-auto px-4 py-4">
        <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-6 gap-3">
          <nuxt-link
            v-for="cat in dynamicCategories"
            :key="cat.slug"
            :to="`/all/${cat.slug}`"
            style="display:flex;flex-direction:column;align-items:center;padding:8px 4px;text-decoration:none;border:1px solid #EEEEEE;background:#FFFFFF;transition:all 0.2s;"
            class="category-icon-item hover:shadow-md rounded-lg"
          >
            <div style="width:100%;max-width:150px;aspect-ratio:1/1;overflow:hidden;display:flex;align-items:center;justify-content:center;margin-bottom:8px;padding:4px;">
              <img :src="cat.image" alt="" width="150" height="150" style="max-width:100%;max-height:100%;object-fit:contain;">
            </div>
            <span style="font-size:12px;color:#333333;text-align:center;line-height:1.2;font-weight:700;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">{{ cat.name }}</span>
          </nuxt-link>
        </div>
      </div>
    </div>

    <!-- ══════════════════════════════════════════
         PROMOTIONAL SECURITY BANNER
    ══════════════════════════════════════════ -->
    <div class="max-w-[1800px] mx-auto px-4 mt-4">
      <nuxt-link to="/all/security-solutions" class="block relative group overflow-hidden rounded-2xl border border-[#EEEEEE] shadow-sm">
        <div class="h-[200px] sm:h-[240px] md:h-[300px] w-full overflow-hidden">
          <img src="/images/security_banner.png" alt="" width="1800" height="300" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
        </div>
        <!-- Premium Overlay -->
        <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/40 to-transparent flex flex-col justify-center px-4 sm:px-8 md:px-12">
          <div class="flex items-center gap-2 sm:gap-3 mb-1 sm:mb-3">
             <span class="w-6 sm:w-8 h-[2px] bg-[#0A3D91]"></span>
             <span class="text-white text-[10px] sm:text-sm font-black uppercase tracking-widest">Protection & Safety</span>
          </div>
          <h2 class="text-white text-xl sm:text-3xl md:text-5xl lg:text-6xl font-black leading-tight uppercase mb-1 sm:mb-3">Security Solutions</h2>
          <p class="text-white/80 text-[11px] sm:text-sm md:text-lg max-w-[85%] sm:max-w-xl font-medium mb-3 sm:mb-6">Advanced CCTV, Intercom, and Access Control systems for your home & business.</p>
          <div>
            <span class="inline-block bg-[#0A3D91] text-white text-[10px] sm:text-xs font-black uppercase tracking-widest px-4 py-2 sm:px-8 sm:py-3 rounded-lg hover:bg-blue-700 transition-all">Explore Collection →</span>
          </div>
        </div>
      </nuxt-link>
    </div>

    <!-- ══════════════════════════════════════════
         BRANDS BAR
    ══════════════════════════════════════════ -->
    <div style="background:#FFFFFF;border-bottom:1px solid #EEEEEE;margin-top:4px;" class="relative group/brands">
      <div class="max-w-[1800px] mx-auto px-4 py-4 relative">

        <!-- Brands Wrapper: 2-Row Horizontal Marquee (Row 1 Left, Row 2 Right) -->
        <div v-if="dynamicBrands.length > 0" class="select-none">
          <!-- Row 1: Scrolls to the Left -->
          <div class="marquee-container" style="margin-bottom:12px;">
            <!-- Track 1 -->
            <div 
              class="marquee-track-left" 
              :style="{ animationDuration: marqueeDurationRow1 }"
            >
              <nuxt-link
                v-for="(brand, idx) in firstRowBrandsRepeated"
                :key="brand.slug + '-r1-' + idx"
                :to="`/${brand.slug}/brand?brand=${brand.id}`"
                style="display:flex;align-items:center;justify-content:center;height:75px;width:170px;border:1px solid #EEEEEE;background:#FFFFFF;padding:10px;text-decoration:none;transition:all 0.2s;overflow:hidden;margin-right:12px !important;flex-shrink:0 !important;"
                class="brand-logo-item hover:shadow-sm rounded-lg"
              >
                <img :src="getImageURL(brand.image)" :alt="brand.title" width="170" height="75" style="max-width:100%;max-height:100%;object-fit:contain;">
              </nuxt-link>
            </div>
          </div>

          <!-- Row 2: Scrolls to the Right -->
          <div class="marquee-container">
            <!-- Track 1 -->
            <div 
              class="marquee-track-right" 
              :style="{ animationDuration: marqueeDurationRow2 }"
            >
              <nuxt-link
                v-for="(brand, idx) in secondRowBrandsRepeated"
                :key="brand.slug + '-r2-' + idx"
                :to="`/${brand.slug}/brand?brand=${brand.id}`"
                style="display:flex;align-items:center;justify-content:center;height:75px;width:170px;border:1px solid #EEEEEE;background:#FFFFFF;padding:10px;text-decoration:none;transition:all 0.2s;overflow:hidden;margin-right:12px !important;flex-shrink:0 !important;"
                class="brand-logo-item hover:shadow-sm rounded-lg"
              >
                <img :src="getImageURL(brand.image)" :alt="brand.title" width="170" height="75" style="max-width:100%;max-height:100%;object-fit:contain;">
              </nuxt-link>
            </div>
          </div>
        </div>

      </div>
    </div>

    <!-- ══════════════════════════════════════════
         GAMING / RTX BANNER
    ══════════════════════════════════════════ -->
    <div class="max-w-[1800px] mx-auto px-4 mt-4">
      <nuxt-link to="/all/gaming" class="block relative group overflow-hidden rounded-2xl border border-[#EEEEEE] shadow-sm">
        <div class="h-[200px] sm:h-[240px] md:h-[300px] w-full overflow-hidden">
          <img src="/images/gaming_banner_new.png" alt="" width="1800" height="300" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
        </div>
        <!-- Premium Overlay -->
        <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/40 to-transparent flex flex-col justify-center px-4 sm:px-8 md:px-12">
          <div class="flex items-center gap-2 sm:gap-3 mb-1 sm:mb-3">
             <span class="w-6 sm:w-8 h-[2px] bg-[#0A3D91]"></span>
             <span class="text-white text-[10px] sm:text-sm font-black uppercase tracking-widest">High Performance</span>
          </div>
          <h2 class="text-white text-xl sm:text-3xl md:text-5xl lg:text-6xl font-black leading-tight uppercase mb-1 sm:mb-3">Gaming Gear</h2>
          <p class="text-white/80 text-[11px] sm:text-sm md:text-lg max-w-[85%] sm:max-w-xl font-medium mb-3 sm:mb-6">Unlock your potential with premium hardware and accessories.</p>
          <div>
            <span class="inline-block bg-[#0A3D91] text-white text-[10px] sm:text-xs font-black uppercase tracking-widest px-4 py-2 sm:px-8 sm:py-3 rounded-lg hover:bg-blue-700 transition-all">Shop Now →</span>
          </div>
        </div>
      </nuxt-link>
    </div>

  </div>
</template>

<script setup>
import { computed } from 'vue';
import { storeToRefs } from 'pinia';
import { useHomeStore } from '~/store/home';
import { useUtils } from '~/composables/useUtils';

const homeStore = useHomeStore();
const { featuredCategories, featuredBrands } = storeToRefs(homeStore);
const { getImageURL } = useUtils();

// Local category photo map (same slugs as CommonHeader)
const categoryPhotoMap = {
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

const getCatPhoto = (cat) => {
  // 1. Use database image if available
  if (cat.image) return getImageURL(cat.image);

  const slug = (cat.slug || '').toLowerCase();
  const title = (cat.title || '').toLowerCase();

  // 2. Exact slug map match
  if (categoryPhotoMap[slug]) return categoryPhotoMap[slug];

  // 3. Keyword fallback matching
  if (slug.includes('cable') || slug.includes('wire') || title.includes('cable')) return '/categories/cat_cables.png';
  if (slug.includes('router') || slug.includes('switch') || slug.includes('network') || title.includes('network')) return '/categories/cat_network.png';
  if (slug.includes('gaming') || slug.includes('game') || title.includes('gaming')) return '/categories/cat_gaming.png';
  if (slug.includes('camera') || slug.includes('security') || slug.includes('cctv') || title.includes('camera') || title.includes('security')) return '/categories/cat_security.png';
  if (slug.includes('printer') || slug.includes('scanner') || title.includes('printer')) return '/categories/cat_printers_supplies.png';
  if (slug.includes('audio') || slug.includes('speaker') || slug.includes('headphone') || title.includes('audio') || title.includes('sound')) return '/categories/cat_audio.png';
  if (slug.includes('pos') || slug.includes('sale') || title.includes('pos') || title.includes('point of sale')) return '/categories/cat_pos.png';
  if (slug.includes('connector') || slug.includes('converter') || slug.includes('adapter') || title.includes('connector')) return '/categories/cat_connectors.png';
  if (slug.includes('component') || slug.includes('ram') || slug.includes('ssd') || slug.includes('cpu') || title.includes('component')) return '/categories/cat_components.png';
  if (slug.includes('computer') || slug.includes('system') || slug.includes('pc') || slug.includes('laptop') || title.includes('computer') || title.includes('laptop')) return '/categories/cat_computer_systems.png';
  if (slug.includes('tv') || slug.includes('box') || title.includes('tv') || title.includes('android box')) return '/categories/cat_accessories.png';

  // 4. Generic fallback
  return '/categories/cat_accessories.png';
};

// Dynamic categories from store
const dynamicCategories = computed(() => {
  if (!featuredCategories.value) return [];
  return featuredCategories.value.map(cat => ({
    name: cat.title,
    slug: cat.slug,
    image: getCatPhoto(cat)
  }));
});

// Dynamic brands from store
const dynamicBrands = computed(() => {
  return featuredBrands.value || [];
});

// Split brands into two rows for opposite scroll directions
const firstRowBrands = computed(() => {
  return (dynamicBrands.value || []).filter((_, idx) => idx % 2 === 0);
});

const secondRowBrands = computed(() => {
  return (dynamicBrands.value || []).filter((_, idx) => idx % 2 !== 0);
});

// Repeat brand lists to ensure wide tracks to fit large screens without gaps
const firstRowBrandsRepeated = computed(() => {
  const brands = firstRowBrands.value;
  if (!brands.length) return [];
  let result = [...brands];
  while (result.length < 30) {
    result = [...result, ...brands];
  }
  // Double the result so we can do a single-track marquee scroll from 0 to -50%
  return [...result, ...result];
});

const secondRowBrandsRepeated = computed(() => {
  const brands = secondRowBrands.value;
  if (!brands.length) return [];
  let result = [...brands];
  while (result.length < 30) {
    result = [...result, ...brands];
  }
  // Double the result so we can do a single-track marquee scroll from 0 to -50%
  return [...result, ...result];
});

// Dynamic marquee durations based on original count to keep speed linear (3.5s per item)
const marqueeDurationRow1 = computed(() => {
  const count = firstRowBrandsRepeated.value.length / 2;
  return `${count * 3.5}s`;
});

const marqueeDurationRow2 = computed(() => {
  const count = secondRowBrandsRepeated.value.length / 2;
  return `${count * 3.5}s`;
});
</script>

<style scoped>
.category-icon-item:hover span {
  color: #0A3D91;
}
.category-icon-item:hover div {
  border-color: #0A3D91;
}
.brand-logo-item:hover {
  border-color: #0A3D91!important;
}

/* Infinite Marquee animations and rules */
.marquee-container {
  display: flex !important;
  flex-direction: row !important;
  flex-wrap: nowrap !important;
  overflow: hidden !important;
  width: 100% !important;
  direction: ltr !important;
  gap: 0 !important;
}
.marquee-track-left {
  display: flex !important;
  flex-direction: row !important;
  flex-wrap: nowrap !important;
  flex-shrink: 0 !important;
  width: max-content !important;
  animation: marquee-left linear infinite;
}
.marquee-track-right {
  display: flex !important;
  flex-direction: row !important;
  flex-wrap: nowrap !important;
  flex-shrink: 0 !important;
  width: max-content !important;
  animation: marquee-right linear infinite;
}
.marquee-container:hover .marquee-track-left,
.marquee-container:hover .marquee-track-right {
  animation-play-state: paused;
}
@keyframes marquee-left {
  0% {
    transform: translateX(0);
  }
  100% {
    transform: translateX(-50%);
  }
}
@keyframes marquee-right {
  0% {
    transform: translateX(-50%);
  }
  100% {
    transform: translateX(0);
  }
}

/* Hide scrollbar for Chrome, Safari and Opera */
.no-scrollbar::-webkit-scrollbar {
  display: none;
}
/* Hide scrollbar for IE, Edge and Firefox */
.no-scrollbar {
  -ms-overflow-style: none;  /* IE and Edge */
  scrollbar-width: none;  /* Firefox */
}
</style>
