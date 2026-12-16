<template>
  <div v-if="product" class="sticky-cart-wrap">
    <div class="container-fluid">
      <div class="sticky-cart">

        <div class="sticky-title">
          <ImageLazy
            :lazy-src="getThumbImageURL(product.image)"
            :title="productTitle"
            :alt="productTitle"
          />
          <h5 class="ellipsis ellipsis-2">{{ productTitle }}</h5>
        </div>

        <div class="btn-wrap">

          <ajax-button
            id="add-to-cart"
            class="primary-btn btn"
            :disabled="disabled"
            type="button"
            :fetching-data="ajaxing"
            @clicked="addToCart"
            :loading-text="$t('detailRight.adding')"
            :text="$t('detailRight.addToCart')"
          />
          <ajax-button
            class=" outline-btn btn"
            :disabled="disabled"
            type="button"
            color="primary"
            :fetching-data="buyingNow"
            @clicked="addToCart(true)"
            :loading-text="$t('detailRight.buyNow')"
            :text="$t('detailRight.buyNow')"
          />

          <button
            aria-label="submit"
            class="compare-btn"
            @click.prevent="wishListAction"
          >
            <spinner
              v-if="ajaxingWishlist"
              class="mr-15"
            />
            <i v-else class="icon" :class="favouriteIcon"/>
          </button>

          <button
            aria-label="submit"
            class="compare-btn"
            :title="$t('product.compare')"
            @click.prevent="addToCompare"
          >
            <i class="icon reload-icon"/>
          </button>

          <button
            aria-label="Download Datasheet"
            class="compare-btn pdf-btn"
            title="Download Datasheet"
            @click.prevent="downloadProductPdf"
            :disabled="downloadingPdf"
          >
            <span v-if="downloadingPdf" style="font-size:11px;">...</span>
            <svg v-else xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
              <path fill="#DC2626" d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6z"/>
              <path fill="#B91C1C" d="M14 2v6h6"/>
              <text x="5.5" y="17" fill="#fff" font-size="7" font-weight="700" font-family="Arial,sans-serif">PDF</text>
            </svg>
          </button>

        </div>
      </div>
    </div>
  </div>

</template>

<script setup>
  import {useUserStore} from "~/store/user";
  import {useLanguageStore} from "~/store/language";
  import {useCommonStore} from "~/store/common";
  import {useCartStore} from "~/store/cart";
  import {storeToRefs} from "pinia";
  import {useAuthStore} from "../store/auth";
  import {computed, defineEmits, toRefs} from "vue";
  import {useCartHelper} from "~/composables/useCartHelper";
  import {useUtils} from "~/composables/useUtils";
  import {useCompareHelper} from "~/composables/useCompareHelper";

  const config = useRuntimeConfig();

  // Declare langCode early so it's available to downloadProductPdf
  const languageStore = useLanguageStore();
  const {langCode} = storeToRefs(languageStore);

  const props = defineProps({
    product: {
      type: Object,
      default() {
        return null
      },
    },
    disabled: {
      type: Boolean,
      default: false
    },
    productInventory: {
      type: Object
    }
  });

  const {product, disabled, productInventory} = toRefs(props);

  const {getThumbImageURL} = useUtils();

  const commonStore = useCommonStore()
  const {currencyIcon, setting} = storeToRefs(commonStore)
  const {setToastMessage, setToastError, unAuthPost, postRequest} = commonStore;

  const emit = defineEmits(['cart-error']);

  const {wishListAction, addToCart, ajaxingWishlist, buyingNow, cartError, quantity, ajaxing, wishListed} =
          useCartHelper({product, productInventory, emit});

  const {ajaxingCompare, addToCompare} = useCompareHelper({product});

  const downloadingPdf = ref(false);
  const downloadProductPdf = async () => {
    if (!product.value) return;
    downloadingPdf.value = true;
    try {
      const downloadUrl = `${config.public.apiBase}api/v1/product/${product.value.id}/download-pdf?lang=${langCode.value}`;
      const response = await fetch(downloadUrl);
      if (!response.ok) throw new Error('PDF generation failed');
      const blob = await response.blob();
      const blobUrl = URL.createObjectURL(blob);
      const link = document.createElement('a');
      link.href = blobUrl;
      link.download = `${product.value.title || 'product'}.pdf`;
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
      URL.revokeObjectURL(blobUrl);
    } catch (e) {
      console.error('PDF generation error:', e);
      alert('Failed to download product PDF. Please try again.');
    } finally {
      setTimeout(() => { downloadingPdf.value = false; }, 1000);
    }
  };

  const userStore = useUserStore()
  const {getUserToken} = userStore
  const {profile} = storeToRefs(userStore)

  const cartStore = useCartStore()
  const {cartAction, buyNow} = cartStore

  const authStore = useAuthStore();
  const {authenticated} = storeToRefs(authStore);

  const isLoggedIn = computed(() => {
    return authenticated.value || false
  });

  const favouriteIcon = computed(() => {
    return wishListed.value ? 'heart-fill-icon' : 'heart-icon'
  });

  const productTitle = computed(() => {
    return product.value?.title;
  });

</script>
