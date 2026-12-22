<template>
  <account-layout
    active-route="wishlists"
    @clicked-wishlists="loadData"
    class="flow-hidden"
  >
    <template v-slot:rightArea>

      <transition name="fade" mode="out-in">
        <div
          class="spinner-wrapper flex"
          v-if="fetchingWishlistData"
        >
          <spinner
            :radius="100"
          />
        </div>
      </transition>

      <div v-if="currentWishLists && !currentWishLists.length"
           class="info-msg"
      >
        {{ $t('wishlist.noWishlist') }}
      </div>

      <div
        v-else
        class="area"
      >
        <div class="area-content">
          <div class="tile-container">
            <div class="shimmer-wrapper pt-15" v-if="fetchingWishlistData">
              <tile-shimmer
                v-for="index in 8"
                :key="index"
              />
            </div>
            <template v-else>
              <div
                v-for="(value, index) in currentWishLists"
                :key="authenticated ? value.id : value.id"
                class="flex flex-col bg-white border-r border-b border-gray-200 group"
              >
                <div class="flex-grow">
                  <product-tile
                    :product="authenticated ? value.product : value"
                  />
                </div>
                <div class="flex flex-col gap-4 items-center p-6 border-t border-gray-100 mt-auto">
                  <button 
                    class="w-full max-w-[180px] px-6 py-3 bg-[#66001F] text-white font-bold rounded-lg shadow-lg shadow-blue-900/20 hover:bg-blue-800 transform active:scale-95 transition-all uppercase text-xs tracking-widest"
                    @click="handleAddToCart(authenticated ? value.product : value)"
                  >
                    Add to Cart
                  </button>
                  <button 
                    class="text-gray-400 hover:text-red-500 transition-all text-[11px] font-bold uppercase tracking-widest flex items-center gap-1.5"
                    @click="handleRemove(authenticated ? value.product : value)"
                  >
                    <span class="text-sm">✕</span> Remove Item
                  </button>
                </div>
              </div>
            </template>
          </div>
        </div>
      </div>

      <pagination
        class="mt-20 mt-sm-15"
        ref="wishlistPaginationRef"
        :total-page="totalPage"
      />

    </template>
  </account-layout>
</template>

<script setup>

  import {useCommonStore} from "~/store/common";
  import {useLanguageStore} from "~/store/language";
  import {useAuthStore} from "~/store/auth";
  import {storeToRefs} from "pinia";
  import {useCartHelper} from "~/composables/useCartHelper";
  import {useMetaData} from "~/composables/useMetaData";
  import {useUtils} from "~/composables/useUtils";
  import {prepareGetUrl} from "~/utils/fetchClient";

  const authStore = useAuthStore();
  const {authenticated} = storeToRefs(authStore);

  definePageMeta({
    middleware: ['common-middleware'],
    layout: 'default',
  });

  const commonStore = useCommonStore();
  const {getRequest} = commonStore;
  const {customScripts, site_setting} = storeToRefs(commonStore);

  const {pageMeta} = useMetaData();
  useHead(pageMeta(site_setting.value));

  const languageStore = useLanguageStore();
  const {langCode} = storeToRefs(languageStore);

  const allWishlist = ref(null);
  const fetchingWishlistData = ref(false);

  const selectedProduct = ref(null);
  const {addToCart} = useCartHelper({product: selectedProduct});

  const route = useRoute();

  const totalPage = computed(() => {
    return allWishlist.value?.last_page;
  });

  const currentWishLists = computed(() => {
    if (authenticated.value) {
      return allWishlist.value?.data;
    } else {
      // Guest mode
      return allWishlist.value;
    }
  });

  const handleRemove = async (product) => {
    // Optimistic UI update
    if (authenticated.value && allWishlist.value?.data) {
      allWishlist.value.data = allWishlist.value.data.filter(item => item.product_id.toString() !== product.id.toString());
    } else if (!authenticated.value && allWishlist.value) {
      allWishlist.value = allWishlist.value.filter(p => p.id.toString() !== product.id.toString());
    }

    if (authenticated.value) {
      // Call API directly instead of using composable
      const commonStore = useCommonStore();
      await commonStore.postRequest({
        api: 'userWishlistAction',
        params: { product_id: product.id }
      });
    } else {
      // Update local storage for guests
      let wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
      const productId = product.id.toString();
      const index = wishlist.findIndex(id => id.toString() === productId);
      if (index > -1) {
        wishlist.splice(index, 1);
        localStorage.setItem('wishlist', JSON.stringify(wishlist));
      }
    }

    await fetchingData();
  };

  const handleAddToCart = async (product) => {
    selectedProduct.value = product;
    await addToCart();
  };

  const wishlistPaginationRef = ref(null);

  const loadData = async () => {
    wishlistPaginationRef.value.routeParam()
  };

  const {getTimeZone} = useUtils();

  const fetchingData = async () => {
    fetchingWishlistData.value = true

    if (authenticated.value) {
      const data = await getRequest({
        params: `?${prepareGetUrl({
          time_zone: getTimeZone(),
          order_by: route.query.orderBy || 'created_at',
          type: route.query.orderByType || 'desc',
          page: route.query.page || 1,
          q: route.query.q || null
        })}`,
        api: 'userWishlistAll',
        lang: langCode.value,
      })

      if (data?.status === 200) {
        allWishlist.value = data.data;
      }
    } else {
      // Guest mode
      if (process.client) {
        const wishlistIds = JSON.parse(localStorage.getItem('wishlist') || '[]');
        if (wishlistIds.length > 0) {
          const data = await getRequest({
            params: `?ids=${wishlistIds.join(',')}`,
            api: 'productsByIds',
            lang: langCode.value,
          });
          if (data?.status === 200) {
            allWishlist.value = data.data;
          }
        } else {
          allWishlist.value = [];
        }
      }
    }

    fetchingWishlistData.value = false
  };

  watch(() => route.query, async () => {
    await fetchingData();
  });

  onMounted(async () => {
    await fetchingData();
  });

</script>
