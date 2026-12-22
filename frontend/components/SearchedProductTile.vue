<template>
  <nuxt-link
    :to="productLink(product)"
    class="group block w-full bg-white rounded-2xl border border-slate-100 p-4 hover:shadow-xl transition-all duration-300"
    @click="goToProduct"
  >
    <div class="flex items-center gap-5">
      <!-- Thumbnail -->
      <div class="w-16 h-16 flex-shrink-0 bg-slate-50 rounded-xl overflow-hidden flex items-center justify-center p-2 transform group-hover:scale-105 transition-transform">
        <ImageLazy
          :lazy-src="getThumbImageURL(product.image)"
          :title="product.title"
          :alt="product.title"
          class="max-h-full max-w-full object-contain"
        />
      </div>

      <!-- Info -->
      <div class="flex-grow min-w-0 space-y-1">
        <h5 class="text-[14px] font-medium text-slate-800 truncate group-hover:text-blue-600 transition-colors leading-tight">
          {{product.title}}
        </h5>
        
        <div class="flex items-center gap-3" style="justify-content: flex-start !important; text-align: left !important; margin-left: 0 !important; margin-right: auto !important;">
          <template v-if="product && product.price_text">
            <a 
              :href="whatsappUrl" 
              target="_blank" 
              rel="noopener noreferrer"
              class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[12px] font-bold text-white bg-[#25D366] hover:bg-[#20ba5a] transition-all shadow-sm"
              @click.stop
            >
              <svg class="w-3 h-3 fill-current" viewBox="0 0 448 512"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L3 480l112.5-29.5c32.9 17.5 69.6 26.8 108.4 26.8 122.4 0 222-99.6 222-222 0-59.3-25.2-115-67.1-157.1zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-66.8 17.5 17.8-65.1-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/></svg>
              <span>{{ product.price_text }}</span>
            </a>
          </template>
          <template v-else>
            <div class="flex flex-col" style="align-items: flex-start !important; text-align: left !important; margin: 0 !important;">
              <price-format v-if="prevPrice" :price="prevPrice" class="text-[12px]" style="text-align: left !important; text-decoration: line-through !important; color: #94a3b8 !important; display: block !important;" />
              <span class="text-[17.5px]" style="text-align: left !important; color: #0d4d92 !important; font-weight: 700 !important; display: block !important;">
                <price-format :price="currentPricing" />
              </span>
            </div>
            <span v-if="reducedPercent" class="text-[9px] font-black bg-[#FF6600] text-white px-2 py-0.5 rounded-full uppercase tracking-tighter shadow-sm">
              -{{reducedPercent}}%
            </span>
          </template>
        </div>
      </div>

      <!-- Quick Actions -->
      <div class="flex items-center gap-1">
        <button
          aria-label="Wishlist"
          class="flex-shrink-0 p-2 bg-slate-50 rounded-lg hover:bg-slate-100 transition-all transform active:scale-90"
          @click.prevent="wishListAction"
        >
          <svg class="w-4 h-4" :class="wishListed ? 'text-red-500 fill-current' : 'text-slate-400'" viewBox="0 0 24 24" stroke="currentColor" fill="none">
             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
          </svg>
        </button>
        <button
          aria-label="Compare"
          class="flex-shrink-0 p-2 bg-slate-50 text-slate-400 rounded-lg hover:bg-blue-600 hover:text-white transition-all transform active:scale-90"
          :title="$t('product.compare')"
          @click.prevent="addToCompare(true)"
        >
          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
          </svg>
        </button>
      </div>
    </div>
  </nuxt-link>
</template>

<script setup>
  import {defineEmits} from "vue";
  import {useUtils} from "../composables/useUtils";
  import {usePriceHelper} from "../composables/usePriceHelper";
  import {toRefs} from "vue";
  import {useCompareHelper} from "../composables/useCompareHelper";
  import {useCartHelper} from "../composables/useCartHelper";
  import {useDetailStore} from "../store/detail";

  const props = defineProps({
    product: {
      type: Object,
      default() {
        return null;
      }
    },
  });

  const {product} = toRefs(props);
  const emit = defineEmits(['removed', 'on-click']);

  const {prevPrice, currentPricing, reducedPercent} = usePriceHelper({product});
  const {getThumbImageURL, productLink} = useUtils();
  const {ajaxingCompare, addToCompare} = useCompareHelper({product, emit});
  const {wishListAction, wishListed} = useCartHelper({product});

  const detailStore = useDetailStore();
  const {setProduct} = detailStore;

  const goToProduct = () => {
    setProduct(product.value);
    emit('on-click');
  };

  const whatsappUrl = computed(() => {
    const title = product.value?.title || 'Product';
    const message = encodeURIComponent(`Hello DC Tech, I would like to inquire about the price for: "${title}".`);
    return `https://wa.me/962778265676?text=${message}`;
  });
</script>
