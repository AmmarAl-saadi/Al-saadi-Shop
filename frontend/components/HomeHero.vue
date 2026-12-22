<template>
  <div>
    <!-- HERO: Big slider left + Two side cards right -->
    <div class="flex flex-col lg:flex-row gap-1 bg-[#000000] overflow-hidden">

      <!-- ── LEFT: Main Slider ── -->
      <div class="w-full lg:flex-[2] relative overflow-hidden min-w-0 border-b lg:border-r border-[#333] h-[300px] sm:h-[400px] lg:h-[500px]">
        <ImageSlider
          v-if="activeSlides.length > 0"
          :key="activeSlides.map(s => s.title).join('-')"
          ref="homeHeroRef"
          class="h-full w-full"
          :image-count="activeSlides.length"
          :bullets="true"
          :autoplay="5000"
          :loop="true"
          :addInitEvt="true"
          :lazy="false"
          @on-change="onChange"
          @on-init="onFirstImageLoad()"
        >
          <!-- Custom Navigation Arrows -->
          <template v-slot:title>
             <div class="slider-nav-overlay"></div>
          </template>

          <!-- Dot indicators -->
          <template v-slot:bullet-area>
            <div class="absolute bottom-4 left-4 md:bottom-8 md:left-12 flex gap-2 z-30">
              <button
                v-for="(_, idx) in activeSlides"
                :key="idx"
                @click="selectSliderImage(idx)"
                :aria-label="'Go to slide ' + (idx + 1)"
                :class="idx === activeSlide ? 'w-6 md:w-10 bg-[#66001F]' : 'w-3 md:w-4 bg-white/30'"
                class="h-8 py-3.5 bg-clip-content border-none cursor-pointer transition-all duration-300"
              ></button>
            </div>
          </template>

          <!-- Slides -->
          <template v-slot:content>
            <li v-for="(value, idx) in activeSlides" :key="idx" class="hero-slide-item">
              <nuxt-link :to="value.url || '/categories'" class="block h-full w-full relative no-underline">
                <!-- Slide image -->
                <img
                  :src="value.image_url"
                  :alt="value.title"
                  width="1200"
                  height="500"
                  class="w-full h-full object-cover object-right md:object-center block"
                >
                <!-- Premium Overlay -->
                <div class="hero-text-overlay px-6 md:px-16">

                  <h2 class="text-white text-xl sm:text-2xl md:text-4xl lg:text-5xl font-black leading-tight mb-2 md:mb-5 uppercase">
                    {{ value.title }}
                  </h2>
                  <p v-if="value.subtitle" class="text-white/80 text-[10px] md:text-base max-w-[280px] md:max-w-[500px] leading-relaxed mb-4 md:mb-8 font-medium">
                    {{ value.subtitle }}
                  </p>
                  <div>
                    <span class="hero-cta-btn">Explore Now →</span>
                  </div>
                </div>
              </nuxt-link>
            </li>
          </template>
        </ImageSlider>
      </div>

      <!-- ── RIGHT: Two static cards (Visible on Tablet/Desktop, Stacked on Mobile) ── -->
      <div class="hidden sm:flex w-full lg:flex-1 flex-row lg:flex-col gap-1 min-w-0 h-[150px] lg:h-[500px]">
        <!-- Top Card -->
        <nuxt-link :to="rightTop?.url || '/categories'" class="side-promo-card flex-1">
          <img :src="rightTop?.image_url" width="600" height="250" class="w-full h-full object-cover opacity-60" alt="">
          <div class="side-card-content">
            <span class="text-red-500 text-[10px] font-black uppercase mb-1 block">Precision Gear</span>
            <h3 class="text-white text-sm md:text-xl font-black m-0">{{ rightTop?.title }}</h3>
          </div>
        </nuxt-link>
        <!-- Bottom Card -->
        <nuxt-link :to="rightBottom?.url || '/categories'" class="side-promo-card flex-1">
          <img :src="rightBottom?.image_url" width="600" height="250" class="w-full h-full object-cover opacity-60" alt="">
          <div class="side-card-content">
            <span class="text-blue-400 text-[10px] font-black uppercase mb-1 block">Custom Builds</span>
            <h3 class="text-white text-sm md:text-xl font-black m-0">{{ rightBottom?.title }}</h3>
          </div>
        </nuxt-link>
      </div>

    </div>
  </div>
</template>

<style scoped>
/* ── Force Embla to fill the wrapper div 100% ── */
:deep(.embla),
:deep(.slider-wrapper),
:deep(.embla__viewport),
:deep(.embla__container) {
  height: 100% !important;
  width: 100%;
}

.hero-slide-item {
  flex: 0 0 100%;
  min-width: 0;
  height: 100%;
  position: relative;
}

.hero-text-overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(to right, rgba(0,0,0,0.6) 0%, rgba(0,0,0,0.2) 60%, transparent 100%);
  display: flex;
  flex-direction: column;
  justify-content: flex-end;
  padding: 0 60px 120px 60px;
}

@media (max-width: 768px) {
  .hero-text-overlay {
    padding: 0 20px 40px 20px;
  }
}

.hero-cta-btn {
  display: inline-block;
  background: #66001F;
  color: #FFFFFF;
  font-size: 13px;
  font-weight: 900;
  text-transform: uppercase;
  padding: 12px 30px;
  border-radius: 2px;
  transition: all 0.3s;
}

.hero-cta-btn:hover {
  background: #66001F;
  transform: translateY(-2px);
}

.side-promo-card {
  flex: 1;
  position: relative;
  overflow: hidden;
  background: #111;
  border: 1px solid #333;
  display: block;
}

.side-promo-card img {
  transition: transform 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
}

.side-promo-card:hover img {
  transform: scale(1.1);
  opacity: 0.8;
}

.side-card-content {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  padding: 20px;
  background: linear-gradient(transparent, rgba(0,0,0,0.9));
}

:deep(.prev-btn), :deep(.next-btn) {
  display: none !important;
}
</style>

<script setup>
  import {useSliderHelper} from "~/composables/useSliderHelper";
  import {useUtils} from "~/composables/useUtils";

  const props = defineProps({
    slider: { type: Object, default: null }
  });

  const {slider} = toRefs(props);
  const activeSlide = ref(0);
  const sliderLoaded = ref(false);
  const homeHeroRef = ref(null);

  const {onChange, onFirstImageLoad} = useSliderHelper(activeSlide, sliderLoaded);

  function selectSliderImage(index) {
    if (homeHeroRef.value) {
      homeHeroRef.value.onThumbClick(index);
    }
  }

  const {getImageURL} = useUtils();

  const activeSlides = computed(() => {
    if (slider.value?.main && slider.value.main.length > 0) {
      return slider.value.main.map(s => ({
        ...s,
        image_url: getImageURL(s.image)
      }));
    }
    return staticSlides.map(s => ({ ...s, image_url: s.image }));
  });

  const rightTop = computed(() => {
    if (slider.value?.right_top) {
      return {
        ...slider.value.right_top,
        image_url: getImageURL(slider.value.right_top.image)
      };
    }
    return { ...staticSlides[1], image_url: staticSlides[1].image };
  });

  const rightBottom = computed(() => {
    if (slider.value?.right_bottom) {
      return {
        ...slider.value.right_bottom,
        image_url: getImageURL(slider.value.right_bottom.image)
      };
    }
    return { ...staticSlides[2], image_url: staticSlides[2].image };
  });

  const staticSlides = [
    { image: '/images/hero1.png', title: 'N80 Gaming Case', subtitle: 'Gesplittetes Moduldesign & Panorama View' },
    { image: '/images/hero2.png', title: 'Gaming Gear', subtitle: 'Wireless High Precision RGB Lighting' },
    { image: '/images/hero3.png', title: 'Computer Systems', subtitle: 'Premium 60% RGB Mechanical Switches' }
  ];
</script>
