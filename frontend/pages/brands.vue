<template>
  <div style="background:#FFFFFF;min-height:100vh;padding-top:98px;">
    <div class="max-w-[1800px] mx-auto px-4 py-8">
      
      <!-- Page Header -->
      <div class="mb-8 border-b-2 border-[#66001F] pb-4">
        <h1 class="text-2xl font-black text-slate-900 uppercase tracking-tight">Our Brands</h1>
        <p class="text-sm text-slate-500 mt-1">Discover the leading technology brands we partner with.</p>
      </div>

      <!-- Brands Grid -->
      <div v-if="brands && brands.length > 0" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
        <nuxt-link
          v-for="brand in brands"
          :key="brand.slug"
          :to="`/${brand.slug}/brand?brand=${brand.id}`"
          class="brand-card group bg-white border border-gray-200 p-4 flex items-center justify-center h-36 transition-all hover:shadow-xl hover:border-[#66001F] relative overflow-hidden"
        >
          <img :src="getImageURL(brand.image)" :alt="brand.title" class="max-h-full max-w-full object-contain transform scale-125 group-hover:scale-150 transition-transform duration-500 relative z-10">
          <div class="absolute inset-0 bg-[#66001F]/0 group-hover:bg-[#66001F]/5 transition-colors"></div>
        </nuxt-link>
      </div>

      <!-- No Brands Found -->
      <div v-else-if="!fetching" class="py-20 text-center">
         <p class="text-slate-400 font-bold uppercase tracking-widest text-xs">No brands found.</p>
      </div>

      <!-- Loading State -->
      <div v-if="fetching" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
          <div v-for="n in 10" :key="n" class="h-36 bg-white animate-pulse border border-gray-100 rounded-lg"></div>
      </div>

    </div>
  </div>
</template>

<script setup>
  import {useCommonStore} from "~/store/common";
  import {useMetaData} from "../composables/useMetaData";
  import {storeToRefs} from "pinia";
  import {useUtils} from "~/composables/useUtils";

  definePageMeta({
    middleware: ['common-middleware'],
    layout: 'default',
  });

  const commonStore = useCommonStore();
  const {site_setting} = storeToRefs(commonStore);
  const {pageMeta} = useMetaData();
  const {getImageURL} = useUtils();

  useHead(pageMeta({
    ...site_setting.value,
    ...{meta_title: `Our Brands | ${site_setting.value?.meta_title}`}
  }));

  const brands = ref([]);
  const fetching = ref(true);

  const fetchBrands = async () => {
    fetching.value = true;
    try {
      const response = await commonStore.unAuthGet({api: 'brands', params: ''});
      if (response?.data?.data) {
        brands.value = response.data.data;
      }
    } catch (e) {
      console.error('Error fetching brands:', e);
    } finally {
      fetching.value = false;
    }
  };

  onMounted(() => {
    fetchBrands();
  });
</script>

<style scoped>
.brand-card {
  border-radius: 4px;
}
</style>
