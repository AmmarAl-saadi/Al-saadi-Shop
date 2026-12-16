<template>
  <account-layout
    active-route="compared"
    @clicked-compared="loadData"
    class="flow-hidden"
  >
    <template v-slot:rightArea>

      <transition name="fade" mode="out-in">
        <div
          class="spinner-wrapper flex"
          v-if="fetchingComparedData"
        >
          <spinner
            :radius="100"
          />
        </div>
      </transition>


      <div
        v-if="normalizedProducts && !normalizedProducts.length"
        class="info-msg"
      >
        {{ $t('compared.noData') }}
      </div>

      <div
        v-else
        class="area"
      >
        <div class="area-content overflow-x-auto">
          <table class="compare-table w-full text-left border-collapse bg-white shadow-sm rounded-lg overflow-hidden">
            <thead>
              <tr class="bg-gray-100">
                <th class="p-4 font-bold text-gray-800 border-b border-r min-w-[150px]">Product Details</th>
                <th v-for="product in normalizedProducts" :key="product.id" class="p-4 font-bold text-gray-800 border-b border-r text-center min-w-[250px]">
                  <nuxt-link :to="productLink(product)" class="hover:text-blue-600 transition-colors block py-2">
                    {{ product.title }}
                  </nuxt-link>
                </th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="p-4 font-bold text-gray-600 border-b border-r bg-gray-50/30">Image</td>
                <td v-for="product in normalizedProducts" :key="product.id" class="p-6 border-b border-r text-center">
                  <nuxt-link :to="productLink(product)" class="inline-block transform hover:scale-110 transition-all duration-300">
                    <img :src="getThumbImageURL(product.image)" :alt="product.title" class="max-h-32 object-contain mx-auto drop-shadow-md">
                  </nuxt-link>
                </td>
              </tr>
              <tr>
                <td class="p-4 font-bold text-gray-600 border-b border-r bg-gray-50/30">Price</td>
                <td v-for="product in normalizedProducts" :key="product.id" class="p-4 border-b border-r text-center">
                  <span class="text-lg font-black text-[#0A3D91]">
                    <price-format :price="product.selling" />
                  </span>
                </td>
              </tr>
              <tr>
                <td class="p-4 font-bold text-gray-600 border-b border-r bg-gray-50/30">Brand</td>
                <td v-for="product in normalizedProducts" :key="product.id" class="p-4 border-b border-r text-center text-gray-700 font-medium">
                  {{ product.brand?.title || 'N/A' }}
                </td>
              </tr>
              <tr>
                <td class="p-4 font-bold text-gray-600 border-b border-r bg-gray-50/30">Availability</td>
                <td v-for="product in normalizedProducts" :key="product.id" class="p-4 border-b border-r text-center">
                   <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-bold uppercase tracking-wide">
                     <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                     In Stock
                   </span>
                </td>
              </tr>
              <tr>
                <td class="p-4 font-bold text-gray-600 border-b border-r bg-gray-50/30">Key Features</td>
                <td v-for="product in normalizedProducts" :key="product.id" class="p-4 border-b border-r text-sm text-gray-500 leading-relaxed min-w-[250px] align-top">
                  <div class="editor text-left text-xs md:text-sm" style="padding-left: 15px;" v-html="extractKeyFeatures(product.description || product.overview || 'No description available.')"></div>
                </td>
              </tr>
              <tr>
                <td class="p-4 font-bold text-gray-600 border-b border-r bg-gray-50/30">Actions</td>
                <td v-for="product in normalizedProducts" :key="product.id" class="p-6 border-b border-r text-center">
                  <div class="flex flex-col gap-4 items-center">
                    <button 
                      class="w-full max-w-[180px] px-6 py-3 bg-[#0A3D91] text-white font-bold rounded-lg shadow-lg shadow-blue-900/20 hover:bg-blue-800 transform active:scale-95 transition-all uppercase text-xs tracking-widest"
                      @click="handleAddToCart(product)"
                    >
                      Add to Cart
                    </button>
                    <button 
                      class="text-gray-400 hover:text-red-500 transition-all text-[11px] font-bold uppercase tracking-widest flex items-center gap-1.5"
                      @click="handleRemove(product)"
                    >
                      <span class="text-sm">✕</span> Remove Item
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <pagination
        class="mt-20 mt-sm-15"
        ref="comparedPagination"
        :total-page="totalPage"
      />

    </template>
  </account-layout>
</template>

<script setup>

  import {useCommonStore} from "~/store/common";
  import {useLanguageStore} from "~/store/language";
  import {useAuthStore} from "~/store/auth";
  import {useUtils} from "~/composables/useUtils";
  import {useCartHelper} from "~/composables/useCartHelper";
  import {useCompareHelper} from "~/composables/useCompareHelper";
  import {storeToRefs} from "pinia";

  const authStore = useAuthStore();
  const {authenticated} = storeToRefs(authStore);
  import {prepareGetUrl} from "~/utils/fetchClient";
  import {useMetaData} from "~/composables/useMetaData";
  import {onMounted} from "vue";

  definePageMeta({
    middleware: ['common-middleware'],
    layout: 'default',
  });

  const commonStore = useCommonStore();
  const {getRequest, setToastMessage} = commonStore;
  const {customScripts, site_setting} = storeToRefs(commonStore);


  const {pageMeta} = useMetaData();
  useHead(pageMeta(site_setting.value));

  const languageStore = useLanguageStore();
  const {langCode} = storeToRefs(languageStore);

  const fetchingComparedData = ref(false);
  const allCompared = ref(null);

  const selectedProduct = ref(null);
  const {addToCart} = useCartHelper({product: selectedProduct});

  const {getThumbImageURL, productLink} = useUtils();

  const extractKeyFeatures = (html) => {
    if (!html) return '';
    
    // Normalize h2, h4, h5, h6 to h3
    let standardized = html
      .replace(/<h[2456][^>]*>/gi, '<h3>')
      .replace(/<\/h[2456]>/gi, '</h3>');
    
    const lowerHtml = standardized.toLowerCase();
    
    // Find "key features" or "features"
    let targetIndex = lowerHtml.indexOf('key features');
    if (targetIndex === -1) {
      targetIndex = lowerHtml.indexOf('features');
    }
    
    // If "key features" heading is not found, fallback to cleaning the entire HTML
    if (targetIndex === -1) {
      return formatAsBulletList(standardized);
    }
    
    // Find the end of the tag enclosing "key features"
    const closingTags = ['</h3>', '</p>', '</h2>', '</h4>', '</h5>', '</h6>'];
    let minEndIndex = -1;
    for (const tag of closingTags) {
      const idx = lowerHtml.indexOf(tag, targetIndex);
      if (idx !== -1 && (minEndIndex === -1 || idx < minEndIndex)) {
        minEndIndex = idx + tag.length;
      }
    }
    
    if (minEndIndex === -1) {
      minEndIndex = targetIndex + 12;
    }
    
    // Find the start of the next <h3> tag (next heading)
    let minNextIndex = lowerHtml.indexOf('<h3', minEndIndex);
    
    // If no <h3> is found, check if there's any other heading-like paragraph (e.g. <p><strong> or <p>Compatibility)
    if (minNextIndex === -1) {
      const nextSectionKeywords = ['compatibility', 'specification', 'warranty', 'package', 'description', 'overview', 'specs'];
      for (const keyword of nextSectionKeywords) {
        const idx = lowerHtml.indexOf(keyword, minEndIndex);
        if (idx !== -1 && (minNextIndex === -1 || idx < minNextIndex)) {
          // Verify if it's wrapped in a tag (like <p>Compatibility)
          const startOfTag = lowerHtml.lastIndexOf('<', idx);
          if (startOfTag !== -1 && startOfTag >= minEndIndex) {
            minNextIndex = startOfTag;
          }
        }
      }
    }
    
    let bodyHtml = '';
    if (minNextIndex !== -1) {
      bodyHtml = standardized.substring(minEndIndex, minNextIndex).trim();
    } else {
      bodyHtml = standardized.substring(minEndIndex).trim();
    }
    
    return formatAsBulletList(bodyHtml);
  };

  const formatAsBulletList = (bodyHtml) => {
    let cleaned = bodyHtml.replace(/<img[\s\S]*?>/gi, '');
    let items = [];
    
    if (cleaned.toLowerCase().includes('<li')) {
      const liMatches = cleaned.match(/<li[^>]*>([\s\S]*?)<\/li>/gi) || [];
      liMatches.forEach(li => {
        const content = li.replace(/<li[^>]*>/i, '').replace(/<\/li>/i, '').replace(/<[^>]*>/g, '').trim();
        if (content) items.push(content);
      });
    } 
    else if (cleaned.toLowerCase().includes('<p')) {
      const pMatches = cleaned.match(/<p[^>]*>([\s\S]*?)<\/p>/gi) || [];
      pMatches.forEach(p => {
        const content = p.replace(/<p[^>]*>/i, '').replace(/<\/p>/i, '').replace(/<[^>]*>/g, '').trim();
        if (content) items.push(content);
      });
    } 
    else if (cleaned.toLowerCase().includes('<br')) {
      const brParts = cleaned.split(/<br[^>]*>/gi);
      brParts.forEach(part => {
        const content = part.replace(/<[^>]*>/g, '').trim();
        if (content) items.push(content);
      });
    } 
    else {
      const lines = cleaned.split(/\r?\n/);
      lines.forEach(line => {
        const content = line.replace(/<[^>]*>/g, '').trim();
        if (content) items.push(content);
      });
    }
    
    if (items.length > 0) {
      let listItems = '';
      items.forEach(content => {
        const cleanedContent = content.replace(/^[•\-\*\s✓:]+/, '').trim();
        if (cleanedContent) {
          listItems += `<li style="margin-bottom: 6px; list-style-type: disc; margin-left: 16px; color: #475569; font-size: 0.85rem; line-height: 1.4;">${cleanedContent}</li>`;
        }
      });
      if (listItems) {
        return `<ul style="padding-left: 0; margin-top: 5px; margin-bottom: 5px;">${listItems}</ul>`;
      }
    }
    
    return cleaned || 'No features listed.';
  };

  const totalPage = computed(() => {
    return allCompared.value?.last_page;
  });

  const normalizedProducts = computed(() => {
    let prods = [];
    if (authenticated.value) {
      prods = (allCompared.value?.data || []).map(item => item.product);
    } else {
      prods = allCompared.value || [];
    }
    return prods.filter(p => p);
  });

  const handleAddToCart = async (product) => {
    selectedProduct.value = product;
    await addToCart();
  };

  const handleRemove = async (product) => {
    // Optimistic UI update
    if (authenticated.value && allCompared.value?.data) {
      allCompared.value.data = allCompared.value.data.filter(item => item.product_id.toString() !== product.id.toString());
    } else if (!authenticated.value && allCompared.value) {
      allCompared.value = allCompared.value.filter(p => p.id.toString() !== product.id.toString());
    }

    if (authenticated.value) {
      // Call API directly instead of using composable
      const commonStore = useCommonStore();
      await commonStore.postRequest({
        api: 'compareListAction',
        params: { product_id: product.id, compare: false }
      });
    } else {
      // Update local storage for guests
      let compared = JSON.parse(localStorage.getItem('compared') || '[]');
      const productId = product.id.toString();
      const index = compared.findIndex(id => id.toString() === productId);
      if (index > -1) {
        compared.splice(index, 1);
        localStorage.setItem('compared', JSON.stringify(compared));
      }
    }

    await fetchingData();
  };

  const comparedPagination = ref(null);

  const loadData = async () => {
    comparedPagination.value.routeParam();
  };

  const route = useRoute();
  const {getTimeZone} = useUtils();
  const fetchingData = async () => {
    fetchingComparedData.value = true;

    if (authenticated.value) {
      const data = await getRequest({
        params: `?${prepareGetUrl({
          time_zone: getTimeZone(),
          order_by: route.query.orderBy || 'created_at',
          type: route.query.orderByType || 'desc',
          page: route.query.page || 1,
          q: route.query.q || null
        })}`,
        api: 'compareListAll',
        lang: langCode.value,
      });

      if (data?.status === 200) {
        allCompared.value = data.data;
      }
    } else {
      // Guest mode
      if (process.client) {
        const comparedIds = JSON.parse(localStorage.getItem('compared') || '[]');
        if (comparedIds.length > 0) {
          const data = await getRequest({
            params: `?ids=${comparedIds.join(',')}`,
            api: 'productsByIds',
            lang: langCode.value,
          });
          if (data?.status === 200) {
            allCompared.value = data.data;
          }
        } else {
          allCompared.value = [];
        }
      }
    }
    fetchingComparedData.value = false;
  };

  watch(() => route.query, async () => {
    await fetchingData();
  });

  onMounted(async () => {
    await fetchingData();
  });
</script>
