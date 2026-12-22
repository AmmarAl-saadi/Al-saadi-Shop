<template>
  <!-- CityCenter.jo Exact Spec Product Card -->
  <div class="group relative bg-white flex flex-col h-full border border-gray-200">

    <!-- Sale Badge -->
    <div v-if="badge || reducedPercent" class="absolute top-3 left-3 z-10">
      <span v-if="badge" class="text-white text-[10px] font-black px-3 py-1.5 inline-block rounded-full shadow-lg shadow-orange-900/20 uppercase tracking-widest leading-none" style="background:#FF6600; border: 1.5px solid rgba(255,255,255,0.2);">{{ badge }}</span>
      <span v-else-if="reducedPercent" class="text-white text-[10px] font-black px-3 py-1.5 inline-block rounded-full shadow-lg shadow-blue-900/20 uppercase tracking-widest leading-none" style="background:#66001F; border: 1.5px solid rgba(255,255,255,0.2);">-{{ reducedPercent }}%</span>
    </div>

    <!-- Floating Actions -->
    <div class="absolute top-2 right-2 z-20 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col gap-1">
      <slot name="floating-btn">
        <button
          aria-label="Wishlist"
          class="w-8 h-8 bg-white border shadow-sm hover:bg-gray-50 transition-all flex items-center justify-center rounded-sm"
          style="border-color:#DDDDDD;"
          @click.prevent="wishListAction"
        >
          <svg class="w-4 h-4" :class="wishListed ? 'text-red-500 fill-current' : 'text-gray-400'" viewBox="0 0 24 24" stroke="currentColor" fill="none">
             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
          </svg>
        </button>
        <button
          aria-label="Compare"
          class="w-8 h-8 bg-white border shadow-sm hover:bg-gray-50 transition-all flex items-center justify-center rounded-sm text-gray-500"
          style="border-color:#DDDDDD;"
          @click.prevent="() => {addToCompare(true)}"
        >
          ⇄
        </button>
      </slot>
    </div>

    <nuxt-link :to="productLink(product)" class="flex flex-col h-full" draggable="false" @click="goToProduct">
      <!-- Image -->
      <div class="flex items-center justify-center overflow-hidden" style="height:180px;background:#FFFFFF;padding:12px;">
        <div class="w-full h-full flex items-center justify-center transform group-hover:scale-105 transition-transform duration-300">
          <ImageLazy v-if="isLazyImage" :lazy-src="getThumbImageURL(product.image)" :title="product.title" :alt="product.title" width="180" height="180" class="max-h-full max-w-full object-contain"/>
          <img v-else :src="getThumbImageURL(product.image)" :title="product.title" :alt="product.title" width="180" height="180" class="max-h-full max-w-full object-contain">
        </div>
      </div>

      <!-- Info -->
      <div class="flex flex-col flex-grow p-3" style="border-top:1px solid #EEEEEE;">
        <h5 class="leading-snug mb-2 transition-colors min-h-[2.5rem]" style="font-size:13px;color:#333333;font-weight:400;">
          {{ product.title }}
        </h5>

        <div class="mt-auto pt-2" style="border-top:1px solid #EEEEEE;">
          <div class="flex flex-col mb-2">
            <template v-if="product && product.price_text">
              <a 
                :href="whatsappUrl" 
                target="_blank" 
                rel="noopener noreferrer"
                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[13px] font-bold text-white bg-[#25D366] hover:bg-[#20ba5a] transition-all shadow-sm w-fit"
                @click.stop
              >
                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 448 512"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L3 480l112.5-29.5c32.9 17.5 69.6 26.8 108.4 26.8 122.4 0 222-99.6 222-222 0-59.3-25.2-115-67.1-157.1zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-66.8 17.5 17.8-65.1-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/></svg>
                <span>{{ product.price_text }}</span>
              </a>
            </template>
            <template v-else>
              <span v-if="prevPrice" class="strike-through" style="font-size:11.5px;color:#999999;text-decoration:line-through !important; line-height: 1.1;">
                <price-format :price="prevPrice" />
              </span>
              <span class="font-bold tracking-tight whitespace-nowrap" style="font-size:18.5px; line-height: 1.2; color: #66001F;">
                <price-format :price="currentPricing" />
              </span>
            </template>
          </div>
        </div>
      </div>
    </nuxt-link>
  </div>
</template>

<script setup>
  import {useCompareHelper} from "~/composables/useCompareHelper";
  import {useCartHelper} from "~/composables/useCartHelper";
  import {toRefs} from "vue";
  import {usePriceHelper} from "~/composables/usePriceHelper";
  import {useUtils} from "~/composables/useUtils";
  import {storeToRefs} from "pinia";
  import {useDetailStore} from "../store/detail";

  const props = defineProps({
    product: { type: Object, default() { return null; } },
    isLazyImage: { type: Boolean, default: true },
    compared: { type: Boolean, default: false },
    titleEllipsis: { type: Number, default: 2 },
  });
  const {product, isLazyImage, compared, titleEllipsis} = toRefs(props);
  const emit = defineEmits(['removed']);
  const {ajaxingCompare, addToCompare} = useCompareHelper({product, emit});
  const {wishListAction, wishListed} = useCartHelper({product});
  defineExpose({ addToCompare, wishListAction });
  const { prevPrice, currentPricing, reducedPercent } = usePriceHelper({product});
  const {getThumbImageURL, productLink} = useUtils();
  const badge = computed(() => product.value?.badge);
  const detailStore = useDetailStore();
  const {setProduct} = detailStore;
  const goToProduct = () => { setProduct(product.value); };

  const whatsappUrl = computed(() => {
    const title = product.value?.title || 'Product';
    const message = encodeURIComponent(`Hello DC Tech, I would like to inquire about the price for: "${title}".`);
    return `https://wa.me/962778265676?text=${message}`;
  });
</script>
