<template>
  <div class="recommended-grid-container w-full max-w-[550px] mt-4">
    <!-- Header -->
    <div class="flex items-center justify-between mb-3.5">
      <h3 class="text-[11px] font-extrabold text-slate-500 uppercase tracking-widest">
        Products you may like
      </h3>
    </div>

    <!-- Product Grid (6 items: 3 per row x 2 rows) -->
    <div v-if="!loading && displayProducts.length" class="grid grid-cols-3 gap-2.5">
      <nuxt-link
        v-for="item in displayProducts"
        :key="item.id"
        :to="productLink(item)"
        class="bg-white rounded-xl border border-slate-100 p-2 hover:border-blue-300 hover:shadow-md transition-all duration-300 group cursor-pointer flex flex-col h-full"
      >
        <!-- Image Wrapper -->
        <div class="aspect-square w-full bg-slate-50 rounded-lg overflow-hidden mb-2 flex items-center justify-center p-1 relative">
          <img
            :src="getThumbImageURL(item.image)"
            :alt="item.title"
            class="max-h-full max-w-full object-contain group-hover:scale-105 transition-transform duration-500"
          />
        </div>
        
        <!-- Details -->
        <div class="flex flex-col justify-between flex-grow">
          <h4 class="text-[11.5px] font-normal text-slate-800 mb-1.5 group-hover:text-blue-600 transition-colors leading-tight">
            {{ item.title }}
          </h4>
          <p class="text-[13.5px] font-extrabold text-[#66001F] whitespace-nowrap mt-auto">
            <price-format :price="getProductPrice(item)" />
          </p>
        </div>
      </nuxt-link>
    </div>

    <!-- Skeleton Loading Grid -->
    <div v-else-if="loading" class="grid grid-cols-3 gap-2.5">
      <div v-for="i in 6" :key="i" class="bg-white rounded-xl border border-slate-100 p-2 animate-pulse flex flex-col h-full">
        <div class="aspect-square w-full bg-slate-100 rounded-lg mb-2"></div>
        <div class="h-3 bg-slate-100 rounded w-5/6 mb-1.5"></div>
        <div class="h-3 bg-slate-100 rounded w-1/2 mt-auto"></div>
      </div>
    </div>

    <!-- Empty/No suggested products fallback -->
    <div v-else class="text-center py-4 text-xs text-slate-400 font-medium">
      No recommendations available
    </div>
  </div>
</template>

<script setup>
import { ref, watch, onMounted } from 'vue';
import { useCommonStore } from "~/store/common";
import { useLanguageStore } from "~/store/language";
import { storeToRefs } from "pinia";
import { useUtils } from "~/composables/useUtils";

const props = defineProps({
  productId: {
    type: [String, Number],
    default: ''
  },
  categorySlug: {
    type: String,
    default: ''
  }
});

const commonStore = useCommonStore();
const languageStore = useLanguageStore();
const { langCode } = storeToRefs(languageStore);
const { unAuthGet } = commonStore;
const { getThumbImageURL, productLink } = useUtils();

const displayProducts = ref([]);
const loading = ref(true);

const getProductPrice = (item) => {
  const fPrice = parseFloat(item?.price);
  const oPrice = parseFloat(item?.offered);
  const sPrice = parseFloat(item?.selling);
  
  if (!isNaN(fPrice) && fPrice > 0) return fPrice;
  if (!isNaN(oPrice) && oPrice > 0) return oPrice;
  return !isNaN(sPrice) ? sPrice : 0;
};

const loadSuggestedProducts = async () => {
  if (!props.categorySlug && !props.productId) return;
  loading.value = true;
  try {
    let filteredProducts = [];

    // 1. Try to load products from the exact same category
    if (props.categorySlug) {
      const response = await unAuthGet({
        api: 'all',
        params: `?category=${props.categorySlug}`,
        lang: langCode.value
      });

      const allProducts = response.data?.result?.data || [];
      filteredProducts = allProducts.filter(p => p && p.id && String(p.id) !== String(props.productId));
    }

    // 2. Fallback to standard suggested products if category products are empty
    if (filteredProducts.length === 0 && props.productId) {
      const suggestResponse = await unAuthGet({
        api: 'suggested_products',
        params: `/${props.productId}`,
        lang: langCode.value
      });
      const list1 = suggestResponse.data?.suggestion_1?.data || [];
      const list2 = suggestResponse.data?.suggestion_2?.data || [];
      const uniqueMap = {};
      [...list1, ...list2].forEach(p => {
        if (p && p.id && String(p.id) !== String(props.productId)) {
          uniqueMap[p.id] = p;
        }
      });
      filteredProducts = Object.values(uniqueMap);
    }

    if (filteredProducts.length > 0) {
      // Shuffle randomly and take exactly 6 items
      const shuffled = filteredProducts.sort(() => 0.5 - Math.random());
      displayProducts.value = shuffled.slice(0, 6);
    } else {
      displayProducts.value = [];
    }
  } catch (e) {
    console.error("Failed to load recommended products:", e);
    displayProducts.value = [];
  } finally {
    loading.value = false;
  }
};

watch(() => props.categorySlug, () => {
  loadSuggestedProducts();
});

watch(() => props.productId, () => {
  loadSuggestedProducts();
});

onMounted(() => {
  loadSuggestedProducts();
});
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;  
  overflow: hidden;
}
</style>
