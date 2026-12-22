<template>
  <div class="detail-right">
    <div class="sticky-right" style="position: static !important;">
      <div class="content">
        <!-- Add to Cart / Buy Now / WhatsApp Inquiry buttons -->
        <div class="mb-10">
          <template v-if="product && product.price_text">
            <a 
              :href="whatsappUrl" 
              target="_blank" 
              rel="noopener noreferrer"
              class="w-100 flex items-center justify-center gap-2 py-3 px-4 rounded-lg font-bold text-white bg-[#25D366] hover:bg-[#20ba5a] transition-all text-sm uppercase tracking-wider shadow-sm text-center no-underline"
            >
              <svg class="w-5 h-5 fill-current" viewBox="0 0 448 512"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L3 480l112.5-29.5c32.9 17.5 69.6 26.8 108.4 26.8 122.4 0 222-99.6 222-222 0-59.3-25.2-115-67.1-157.1zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-66.8 17.5 17.8-65.1-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/></svg>
              <span>{{ product.price_text }}</span>
            </a>
          </template>
          <template v-else>
            <ajax-button
              id="add-to-cart"
              class="w-100 primary-btn"
              style="background: #66001F !important; margin: 0 !important;"
              :disabled="disabled"
              type="button"
              :fetching-data="ajaxing"
              @clicked="addToCart"
              :loading-text="$t('detailRight.adding')"
              :text="$t('detailRight.addToCart')"
            />
          </template>
        </div>

        <!-- Get Price Quotation Button -->
        <div class="mb-10">
          <button
            id="get-price-quotation-btn"
            type="button"
            class="quotation-btn"
            @click.prevent="addToQuotationList"
          >
            Get Price Quotation
          </button>
        </div>

        <client-only>
          <social-share
            class="mb-10"
            :product="product"
          />
        </client-only>

        <div class="pos-rel inline">
          <button
            class="clear-height ml--7-5 mtb-10 f-10 semi-bold flex color-deep"
            aria-label="submit"
            @click.prevent="toggleSecureTrans"
            data-ignore="secure-trans"
          >
            <i
              class="no-click icon lock-icon mr-5 opacity-35 dimen-20x"
            />
            {{ $t('detailRight.secureTransaction') }}
          </button>
          <pop-over
            :title="$t('detailRight.transactionIsSecured')"
            v-if="secureTrans"
            @close="closeSecureTrans"
            class="secure-trans"
            elem-id="secure-trans"
          >
            <template v-slot:content>
              <p class="mn-w-350x mn-w-sm-0">
                {{ $t('detailRight.secureTransaction') }}
                {{ $t('detailRight.secureTransactionMsg') }}
              </p>
            </template>
          </pop-over>
        </div>

        <ajax-button
          class="mt-15 w-100 outline-btn hide-sm"
          type="button"
          color="primary"
          :fetching-data="ajaxingWishlist"
          @clicked="makeWishListed"
          :loading-text="!isWishListed ? $t('detailRight.addingToWishlist') : $t('detailRight.removingFromWishlist')"
          :text="!isWishListed ? $t('detailRight.addToWishlist') : $t('detailRight.removeFromWishlist')"
        />

        <ajax-button
          class="mt-10 w-100 outline-btn hide-sm"
          type="button"
          color="primary"
          :fetching-data="ajaxingCompare"
          @clicked="() => addToCompare(true)"
          :text="'Add To Compare List'"
        />

        <button
          class="mt-10 w-100 outline-btn hide-sm"
          type="button"
          @click.prevent="addToQuotationList"
        >
          Add To Quotation List
        </button>




      </div>

    </div><!-- detail-right -->

    <!-- ══════════════════════════════════
         PRICE QUOTATION MODAL
    ══════════════════════════════════ -->
    <teleport to="body">
      <div v-if="quotationModal" class="quotation-overlay" @click.self="closeQuotationModal">
        <div class="quotation-dialog">

          <!-- Header -->
          <div class="quotation-header">
            <h3>Get Price Quotation</h3>
            <button class="quotation-close" @click="closeQuotationModal" aria-label="Close">✕</button>
          </div>

          <!-- Product name hint -->
          <p class="quotation-product-name">{{ product.title }}</p>

          <!-- Success state -->
          <div v-if="quotationSuccess" class="quotation-success">
            <div class="quotation-success-icon">✅</div>
            <p class="quotation-success-msg">Quote has been generated and sent to your email</p>
          </div>

          <!-- Form state -->
          <form v-else @submit.prevent="submitQuotation" class="quotation-form">
            <div class="quotation-field">
              <label for="q-name">Name</label>
              <input id="q-name" type="text" v-model="quotationForm.name" placeholder="Your full name" required />
            </div>
            <div class="quotation-field">
              <label for="q-company">Company Name</label>
              <input id="q-company" type="text" v-model="quotationForm.company" placeholder="Your company" />
            </div>
            <div class="quotation-field">
              <label for="q-email">Email</label>
              <input id="q-email" type="email" v-model="quotationForm.email" placeholder="you@example.com" required />
            </div>
            <div class="quotation-field">
              <label for="q-phone">Phone</label>
              <input id="q-phone" type="tel" v-model="quotationForm.phone" placeholder="+962 7x xxx xxxx" required />
            </div>
            <div class="quotation-field">
              <label for="q-quantity">Quantity</label>
              <input id="q-quantity" type="number" v-model="quotationForm.quantity" min="1" required />
            </div>

            <button type="submit" class="quotation-submit" :disabled="submittingQuotation">
              <span v-if="submittingQuotation">⏳ Sending...</span>
              <span v-else>Submit Request</span>
            </button>
          </form>

        </div>
      </div>
    </teleport>

  </div><!-- detail-right -->
</template>

<script setup>

  import moment from "moment";
  import {useCartHelper} from "~/composables/useCartHelper";
  import {useCompareHelper} from "~/composables/useCompareHelper";
  import {usePriceHelper} from "~/composables/usePriceHelper";
  import {useCommonStore} from "~/store/common";
  import {useUserStore} from "~/store/user";
  import {useLanguageStore} from "~/store/language";
  import {useCartStore} from "~/store/cart";
  import {useAuthStore} from "~/store/auth";

  const props = defineProps({
    disabled: {
      type: Boolean,
      default: false
    },
    product: {
      type: Object
    },
    productInventory: {
      type: Object
    },
    quantity: {
      type: Number,
      default: 1
    }
  });

  const {disabled, product, productInventory} = toRefs(props);
  const emit = defineEmits(['cart-error', 'update:quantity']);


  const {wishListAction, addToCart, ajaxingWishlist, buyingNow, cartError, quantity, ajaxing} =
    useCartHelper({product, productInventory, emit});

  watch(() => props.quantity, (newVal) => {
    if (newVal !== quantity.value) {
      quantity.value = newVal;
    }
  }, { immediate: true });

  watch(quantity, (newVal) => {
    emit('update:quantity', newVal);
  });

  const {ajaxingCompare, addToCompare} = useCompareHelper({product});

  const {productPrice, prevPrice} = usePriceHelper({product, productInventory});

  const whatsappUrl = computed(() => {
    const title = product.value?.title || 'Product';
    const message = encodeURIComponent(`Hello DC Tech, I would like to inquire about the price for: "${title}".`);
    return `https://wa.me/962778265676?text=${message}`;
  });

  const {t} = useI18n();

  const { addSelectedItem, showQuotationWizard } = useQuotationState();

  const addToQuotationList = () => {
    if (!product.value) return;
    addSelectedItem(product.value, quantity.value || 1);
    showQuotationWizard.value = true;
  };

  const inventory = ref(null);
  const price = ref(0);
  const pricePopOver = ref(false);
  const secureTrans = ref(false);

  // ── Quotation modal state ──────────────────────────────────
  const quotationModal = ref(false);
  const quotationSuccess = ref(false);
  const submittingQuotation = ref(false);
  const quotationForm = ref({ name: '', company: '', email: '', phone: '', quantity: 1 });

  const openQuotationModal = () => {
    quotationSuccess.value = false;
    quotationForm.value = { 
      name: '', 
      company: '', 
      email: '', 
      phone: '',
      quantity: quantity.value || 1 
    };
    quotationModal.value = true;
  };

  const closeQuotationModal = () => {
    quotationModal.value = false;
    quotationSuccess.value = false;
  };

  const submitQuotation = async () => {
    if (submittingQuotation.value) return;
    submittingQuotation.value = true;

    try {
      // Send to Laravel backend via POST /api/v1/quotation
      const res = await postRequest({
        api: 'quotation',
        params: {
          name: quotationForm.value.name,
          company: quotationForm.value.company,
          email: quotationForm.value.email,
          phone: quotationForm.value.phone,
          product_id: product.value?.id,
          product_title: product.value?.title,
          product_price: productPrice.value,
          quantity: quotationForm.value.quantity,
          total_price: (parseFloat(productPrice.value) * parseInt(quotationForm.value.quantity)).toFixed(2)
        }
      });

      // Only show success if server responded OK
      if (res && res.status === 200) {
        const downloadUrl = res.data?.download_url;
        if (downloadUrl) {
          const iframe = document.createElement('iframe');
          iframe.style.display = 'none';
          iframe.src = downloadUrl;
          document.body.appendChild(iframe);
          setTimeout(() => {
            document.body.removeChild(iframe);
          }, 5000);
        }
        quotationSuccess.value = true;
        setTimeout(() => { closeQuotationModal(); }, 4000);
      } else {
        // Show the actual backend error if available
        const errMsg = res?.message || 'Something went wrong. Please try again or contact us directly.';
        alert(errMsg);
      }
    } catch (e) {
      console.error('Quotation submission error:', e);
      alert('Failed to submit quotation. Please check your connection and try again.');
    } finally {
      submittingQuotation.value = false;
    }
  };
  // ────────────────────────────────────────────────────────────

  const commonStore = useCommonStore();
  const {currencyIcon, setting} = storeToRefs(commonStore);
  const {setToastMessage, setToastError, postRequest, getRequest} = commonStore;

  const userStore = useUserStore();
  const {getUserToken, setProfile} = userStore;
  const {profile} = storeToRefs(userStore);

  const isWishListed = computed(() => {
    if (authenticated.value) {
      const index = profile.value?.wishlist?.findIndex(i => {return i?.toString() === product.value?.id?.toString()});
      return index > -1;
    }
    // Guest mode
    if (process.client) {
      const wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
      return wishlist.includes(product.value?.id);
    }
    return false;
  });

  const languageStore = useLanguageStore();
  const {langCode} = storeToRefs(languageStore);

  const cartStore = useCartStore();
  const {cartAction, buyNow} = cartStore;
  const {cartProducts} = storeToRefs(cartStore);

  const authStore = useAuthStore();
  const {authenticated} = storeToRefs(authStore);

  const makeWishListed = async () => {
    const res = await wishListAction();

    if (!authenticated.value) {
      // For guests, wishListAction already updated localStorage and returned {wishlisted: ...}
      // No need to fetch profile
      return;
    }

    if (!profile.value?.wishlist) {
      return false;
    }

    if (res?.wishlisted) {
      profile.value.wishlist.push(product.value?.id)
    } else {
      profile.value.wishlist = profile.value.wishlist.filter(id => id?.toString() !== product.value?.id?.toString())
    }

    const data = await getRequest({
      params: '',
      lang: langCode.value,
      api: 'profile'
    });

    if (data?.status === 200) {
      setProfile(data.data);
    }
  };

  defineExpose({ wishListAction, makeWishListed });


  const maxQuantity = computed(() => {
    return parseInt(productInventory.value?.quantity || 0);
  });

  const togglePricePopOver = () => {
    pricePopOver.value = !pricePopOver.value;
  };

  const toggleSecureTrans = () => {
    secureTrans.value = !secureTrans.value;
  };

  const toFixed = (num) => {
    return parseFloat(num).toFixed(2);
  };

  const closePricePopOver = () => {
    pricePopOver.value = false;
  };

  const closeSecureTrans = () => {
    secureTrans.value = false;
  };

  const quantityChanged = (evt) => {
    quantity.value = evt.value;
  };


  const totalPrice = computed(() => {
    return parseFloat(productPrice.value) + parseFloat(shippingPrice.value);
  });

  const shippingPlace = computed(() => {
    const all = shippingRule.value?.find(obj => {
      return obj.country.toUpperCase() === 'ALL';
    });
    if (!all) {
      let maxPrice = 0
      let maxObj = 0
      shippingRule.value?.forEach((obj) => {
        if (parseFloat(obj.price) > maxPrice) {
          maxPrice = obj.price;
          maxObj = obj;
        }
      })
      return maxObj;
    } else return all;
  });

  const arrivesAt = computed(() => {
    const momentDate = moment().add(shippingPlace.value?.day_needed, 'days')

    const day = momentDate.format('ddd').toLowerCase()
    const mon = momentDate.format('MMM').toLowerCase()
    const date = momentDate.format('D')
    return t('date.ddddMMMD', {day: t(`date.${day}`), mon: t(`date.${mon}`), date: date})
  });

  const isFreeShipping = computed(() => {
    return !(parseFloat(shippingPrice.value) > 0)
  });

  const shippingPrice = computed(() => {
    return shippingPlace.value?.price || 0
  });

  const shippingRule = computed(() => {
    return product.value?.shipping_rule?.shipping_places;
  });


</script>

<style scoped>
/* ── Quotation Button ─────────────────────────────────────── */
.quotation-btn {
  width: 100%;
  height: 44px;
  background: #313131;
  color: #ffffff;
  border: none;
  border-radius: 10px;
  font-size: 1em;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.2s ease;
  box-shadow: 0 1px 0 rgba(255, 255, 255, .3) inset;
  text-transform: none;
  display: flex;
  align-items: center;
  justify-content: center;
}
.quotation-btn:hover {
  background: #1a1a1a;
  transform: translateY(-1px);
}

/* ── Overlay / Dialog ─────────────────────────────────────── */
.quotation-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.55);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 9999;
  backdrop-filter: blur(3px);
  animation: fadeIn 0.2s ease;
}

@keyframes fadeIn {
  from { opacity: 0; }
  to   { opacity: 1; }
}

.quotation-dialog {
  background: #ffffff;
  border-radius: 12px;
  padding: 30px;
  width: 420px;
  max-width: 95vw;
  box-shadow: 0 20px 60px rgba(0,0,0,0.25);
  animation: slideUp 0.25s ease;
}

@keyframes slideUp {
  from { transform: translateY(30px); opacity: 0; }
  to   { transform: translateY(0);    opacity: 1; }
}

/* ── Header ─────────────────────────────────────────────── */
.quotation-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 6px;
}
.quotation-header h3 {
  font-size: 18px;
  font-weight: 800;
  color: #111827;
  margin: 0;
}
.quotation-close {
  background: none;
  border: none;
  font-size: 18px;
  cursor: pointer;
  color: #6b7280;
  line-height: 1;
  padding: 4px 8px;
  border-radius: 4px;
  transition: background 0.2s;
}
.quotation-close:hover {
  background: #F8F3E2;
  color: #111;
}

/* ── Product hint ────────────────────────────────────────── */
.quotation-product-name {
  font-size: 12px;
  color: #6b7280;
  margin-bottom: 20px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

/* ── Form ───────────────────────────────────────────────── */
.quotation-form {
  display: flex;
  flex-direction: column;
  gap: 14px;
}
.quotation-field {
  display: flex;
  flex-direction: column;
  gap: 5px;
}
.quotation-field label {
  font-size: 13px;
  font-weight: 600;
  color: #374151;
}
.quotation-field input {
  padding: 10px 14px;
  border: 1.5px solid #d1d5db;
  border-radius: 6px;
  font-size: 14px;
  color: #111827;
  transition: border-color 0.2s;
  outline: none;
  width: 100%;
}
.quotation-field input:focus {
  border-color: #313131;
  box-shadow: 0 0 0 3px rgba(49, 49, 49, 0.15);
}

/* ── Submit ─────────────────────────────────────────────── */
.quotation-submit {
  margin-top: 4px;
  padding: 13px;
  background: #313131;
  color: white;
  border: none;
  border-radius: 6px;
  font-size: 15px;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.25s;
  display: flex;
  align-items: center;
  justify-content: center;
}
.quotation-submit:hover:not(:disabled) {
  background: #1a1a1a;
  transform: translateY(-1px);
}
.quotation-submit:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

/* ── Success ─────────────────────────────────────────────── */
.quotation-success {
  text-align: center;
  padding: 20px 10px;
}
.quotation-success-icon {
  font-size: 48px;
  margin-bottom: 12px;
  animation: popIn 0.4s ease;
}
@keyframes popIn {
  from { transform: scale(0.4); }
  to   { transform: scale(1); }
}
.quotation-success-msg {
  font-size: 15px;
  font-weight: 700;
  color: #313131;
  line-height: 1.6;
}

.datasheet-btn-content {
  display: inline-flex;
  align-items: center;
  gap: 8px;
}
.pdf-icon {
  flex-shrink: 0;
}


</style>
