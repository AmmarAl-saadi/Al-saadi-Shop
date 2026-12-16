<template>
  <div>

    <CartStickyBtn
      :product-inventory="selectedInventory"
      :disabled="!statusPublic"
      :product="product"
      @cart-error="hasCartError"
    />

    <div v-if="product">
      <div
        class="detail-menu hide-sm"
      >
        <div class=" container-fluid">
          <div v-if="currentCategories && currentCategories.length" class="mlr--15">
            <nuxt-link
              v-for="(value, i) in currentCategories"
              :title="value.title"
              :to="categoryLink(value)"
              :key="i"
            >
              {{ value.title }}
            </nuxt-link>
          </div>
          <div class="mlr--15 mn-h-40x" v-else><a></a></div>
        </div>
      </div>
      <div class="container-fluid mtb-15 mt-sm-10 mn-h-700x">
        <div>
          <breadcrumb
            class="mb-20 mb-sm-15"
            :slugs="preparedSlug"
            :page="productTitle"
          />
          <div class="product-detail">
            <div class="detail-left pr-30 pr-sm-0">
              <div class="flex start align-start block-md">
                <div class="product-main">
                  <div class="detail-image-wrapper">
                    <div class="detail-image-inner"
                         :class="{'z-2': imagePopup}"
                    >
                      <product-images
                        v-if="productImage || productImageList"
                        ref="productImagesRef"
                        :title="productTitle"
                        :product="product"
                        :main-image="productImage"
                        :images="productImageList"
                        @image-popup="setImagePopup"
                        @add-to-wishlist="addWishList"
                      />
                    </div>
                  </div>

                  <div class="pl-30 pl-md grow ">
                    <h1 class="f-16">
                      {{ productTitle }}
                    </h1>


                    <div class="devider w-md-100 mtb-15">&nbsp;</div>

                    <div v-if="endTime"
                         class="flex sided warning-msg ptb-10 plr-15 mb-15 wrap gap-10"
                    >
                      <h5 class="color-inherit">
                        {{ $t('product.shocking') }}
                      </h5>
                      <div class="gap-10 flex">
                        <h5 class="color-inherit">
                          {{ $t('product.endsIn') }}
                        </h5>
                        <b>
                          <countdown :time-zone="product.time_zone" :end-time="endTime"/>
                        </b>
                      </div>
                    </div>


                    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 mt-2 mb-6 w-full">
                      <!-- Left Column: Specs, Price, and Actions -->
                      <div class="xl:col-span-6 w-full">
                        <!-- Brand Section (Sleek logo directly below title, no left label) -->
                        <div v-if="product && product.brand" class="mb-3">
                          <nuxt-link
                            class="link inline-block"
                            :to="`/${product.brand.slug}/brand?brand=${product.brand.id}`"
                          >
                            <img
                              v-if="product.brand.image"
                              :src="getImageURL(product.brand.image)"
                              :alt="product.brand.title"
                              class="object-contain transition-all"
                              style="max-height: 55px; max-width: 200px; vertical-align: middle;"
                            />
                            <span v-else style="font-size: 18px; font-weight: 700; color: #1e293b;">
                              {{ brand }}
                            </span>
                          </nuxt-link>
                        </div>

                        <!-- Price Details Section -->
                        <div class="price-details-section mb-3 mt-0">
                          <template v-if="product && product.price_text">
                            <h2 class="price-wrapper mb-0" style="display: flex; align-items: baseline; gap: 12px; margin-bottom: 0;">
                              <a 
                                :href="productWhatsappUrl" 
                                target="_blank" 
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-bold text-white bg-[#25D366] hover:bg-[#20ba5a] transition-all shadow-md hover:scale-[1.02] no-underline"
                                style="font-size: 22px !important; text-decoration: none;"
                              >
                                <svg class="w-6 h-6 fill-current" viewBox="0 0 448 512"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L3 480l112.5-29.5c32.9 17.5 69.6 26.8 108.4 26.8 122.4 0 222-99.6 222-222 0-59.3-25.2-115-67.1-157.1zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-66.8 17.5 17.8-65.1-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/></svg>
                                <span>{{ product.price_text }}</span>
                              </a>
                            </h2>
                          </template>
                          <template v-else>
                            <h2 class="price-wrapper mb-0" style="display: flex; align-items: baseline; gap: 12px; margin-bottom: 0;">
                              <span class="price" style="color: #0A3D91 !important; font-size: 32px !important; font-weight: 700 !important;">
                                <price-format :price="productPrice"/>
                              </span>
                              <span class="strike-through text-slate-400" v-if="prevPrice" style="font-size: 16px !important; text-decoration: line-through !important; font-weight: 400 !important; color: #94a3b8 !important;">
                                <price-format :price="prevPrice"/>
                              </span>
                            </h2>
                          </template>
                        </div>

                        <!-- Subtle In Stock / Out of Stock status -->
                        <h4 class="mb-3 bold"
                            style="font-size: 18px; font-weight: 700;"
                            :class="[{'color-success': isInStock}, {'color-danger': !isInStock}]"
                        >
                          {{ inStock }}
                        </h4>

                        <!-- Quantity Section -->
                        <div class="quantity-section mb-4 mt-3" style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
                          <span style="font-weight: 700; font-size: 15px; color: #334155;">Quantity</span>
                          <quantity-nav
                            :quantity="quantity"
                            :product-inventory="selectedInventory"
                            :max="maxQuantity"
                            @value-changed="quantityChanged"
                          />

                          <p v-if="cartError.inventory" class="error" style="color: #ef4444; font-size: 12px; margin: 0; font-weight: 500;">
                            {{ cartError.inventory }}
                          </p>
                        </div>

                        <!-- Intermediate details (Bundle, Vouchers, Attributes, Overview) -->
                        <template
                          v-if="description"
                        >
                          <div v-if="bundleDeal" class="two-sided mb-15">
                            <h6 class="left">
                              {{ $t('product.bundleDeal') }}
                            </h6>
                            <div class="right bundle-deal">
                              {{ bundleDeal.title }}
                            </div>
                          </div>

                          <div ref="attrRef"></div>
                        </template>
                        <template v-else>
                          <div class="two-sided mb-15">
                            <h6 class="left">{{ $t('product.bundleDeal') }}</h6>
                            <div class="right bundle-deal  opacity-0">xxx</div>
                          </div>

                          <div class="two-sided mb-15">
                            <h6 class="left">{{ $t('product.brand') }}</h6>
                            <div class="right  opacity-0">xxx</div>
                          </div>

                          <div class="two-sided mb-15 opacity-0">
                            <span class="left ">xxx</span>
                            <div class="start flex wrap gap-10">
                              <label class="rd-container rd-attr">
                                <span class="input-content">xxx</span>
                              </label>
                            </div>
                          </div>

                          <div class="two-sided mb-15 ">
                            <h6 class="left">
                              {{ $t('accountLayout.vouchers') }}
                            </h6>
                            <div class="pos-rel ">
                              <div class="right mlr--2-5"></div>
                            </div>
                          </div>
                        </template>

                        <div
                          v-for="(value, index) in productAttributes"
                          :key="index"
                          class="two-sided mb-15"
                        >
                          <span class="left">{{value.title}}</span>

                          <div class="start flex wrap gap-10">
                            <label
                              v-for="(av, avIndex) in value.values"
                              :key="`av-${avIndex}`"
                              class="rd-container rd-attr"
                              @click.prevent="handleAttrClick(value.id, av.id, avIndex, av)"
                            >
                              <input
                                type="radio"
                                :name="`${value.id}`"
                                :checked="clickedAttributes[value.id] === av.id"
                                :value="av.id"
                              >
                              <span class="rd-checkmark"></span>

                              <span class="input-content">{{ av.title }}</span>
                            </label>
                          </div>
                        </div>

                        <div
                          v-if="cartError.attribute"
                          class="two-sided mb-15 align-start">

                          <div class="right">
                            <p class="detail-error error mb-10">
                              {{cartError.attribute}}
                            </p>
                          </div>
                        </div>

                        <div v-if="vouchers && vouchers.length"
                             class="two-sided mb-15 ">
                          <h6 class="left">
                            {{ $t('accountLayout.vouchers') }}
                          </h6>
                          <div class="pos-rel ">
                            <div
                              class="right mlr--2-5 cp"
                              data-ignore="voucher-pop-over"
                              @click.passive="toggleVoucherPopOver"
                            >
                              <span
                                v-for="(value, index) in vouchers"
                                :key="index"
                                class="no-click info-msg ptb-5 mlr-2-5 mb-5 f-9"
                              >
                                {{ $t('detailRight.off', { amount: getPriceType(value) }) }}
                              </span>
                            </div>
                            <pop-over
                              v-if="voucherPopOver"
                              :title="$t('filter.shop')"
                              @close="closeVoucherPopOver"
                              elem-id="voucher-pop-over"
                              :layer="false"
                            >
                              <template v-slot:content>
                                <Vouchers
                                  ref="voucherPagination"
                                  :changing-route="false"
                                />
                              </template>
                            </pop-over>
                          </div>
                        </div>

                        <div class="mt-4">
                          <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 8px;">
                            <h6 style="font-size: 20px; font-weight: bold; color: #000000; margin: 0;">Overview</h6>
                          </div>
                          <div
                            class="editor mt-2"
                            v-dompurify-html="overview"
                          ></div>

                          <div style="display: flex; justify-content: flex-start; margin-top: 20px; margin-left: 32px; width: 100%;">
                            <button
                              v-if="product"
                              class="datasheet-red-btn"
                              type="button"
                              @click.prevent="downloadProductPdf"
                              :disabled="downloadingPdf"
                            >
                              <span v-if="downloadingPdf">⏳ Generating...</span>
                              <span v-else>Download Datasheet</span>
                            </button>
                          </div>
                        </div>
                      </div>

                      <!-- Right Column: Payments and Recommended Grid -->
                      <!-- Right Column: Payments and Recommended Grid -->
                      <div class="carousel-wrapper xl:col-span-6 pr-0 xl:pr-30 w-full xl:max-w-[550px] xl:ml-auto">
                        <!-- Payment Methods Banner -->
                        <div class="payment-methods-banner mb-3" style="width: 100%;">
                          <img
                            src="/images/payments.png?v=2"
                            alt="Payment Methods"
                            class="object-contain"
                            style="max-height: 200px; max-width: 500px; width: 100%; height: auto; display: block;"
                          />
                        </div>

                        <RecommendedCarousel :product-id="product?.id" :category-slug="product?.category?.slug" />
                      </div>
                    </div>

                  </div><!-- plr-30 grow -->
                </div><!-- flex -->
              </div>

              <!-- Description Section -->
              <div v-if="description" class="mt-30 mt-sm-15 product-description-container">
                <div
                  class="modern-description-layout"
                  v-dompurify-html="formattedDescription"
                ></div>
              </div>
            </div>
            <!-- product-detail -->

            <detail-right
              ref="detailRightEl"
              id="detail-right"
              v-model:quantity="quantity"
              :product-inventory="selectedInventory"
              :disabled="!statusPublic"
              :product="product"
              @cart-error="hasCartError"
            />
          </div><!-- product-detail -->
        </div>

      </div><!-- container-fluid mtb-15 -->

      <client-only>


        <div class="container-fluid suggested-container mn-h-400x">
          <LoadSection v-slot="{renderArea}">
            <suggested-products
              v-if="renderArea"
              :product-id="productId"
            />
          </LoadSection>
        </div>
      </client-only>
    </div>
  </div>
</template>

<script setup>

  import {useCommonStore} from "~/store/common";
  import {useDetailStore} from "~/store/detail";
  import {useUserStore} from "~/store/user";
  import {useAsyncData} from "nuxt/app";
  import {useLanguageStore} from "~/store/language";
  import {prepareGetUrl} from "~/utils/fetchClient";
  import {useMetaData} from "~/composables/useMetaData";
  import {useUtils} from "~/composables/useUtils";
  import {useProductHelper} from "~/composables/useProductHelper";
  import {usePriceHelper} from "~/composables/usePriceHelper";

  definePageMeta({
    middleware: ['common-middleware'],
    layout: 'default',
  });

  const commonStore = useCommonStore();
  const {customScripts} = storeToRefs(commonStore);
  const {fetchLocation} = commonStore;

  const detailStore = useDetailStore();
  const {product} = storeToRefs(detailStore);
  const {emptySuggestedProducts, setProduct} = detailStore;

  const userStore = useUserStore();
  const {emptyVoucher} = userStore;
  const {profile} = storeToRefs(userStore);

  const {t} = useI18n();

  const detailRightEl = ref(null);

  const languageStore = useLanguageStore();
  const {langCode} = storeToRefs(languageStore);

  const {pageMeta, route, preloadScript} = useMetaData();
  const {getThumbImageURL, getImageURL, categoryLink} = useUtils();
  const {unAuthGet} = commonStore;


  useHead(() => {
    const metaTitle = product.value?.meta_title || product.value?.title || 'Product';
    const metaDescription = product.value?.meta_description || '';
    const metaKeywords = product.value?.meta_keywords || '';
    const imageUrl = product.value?.image ? getThumbImageURL(product.value.image) : '';
    
    return {
      title: metaTitle,
      meta: [
        { name: 'description', content: metaDescription },
        { name: 'keywords', content: metaKeywords },
        { property: 'og:title', content: metaTitle },
        { property: 'og:description', content: metaDescription },
        { property: 'og:image', content: imageUrl },
      ],
      link: imageUrl ? [
        { rel: 'preload', as: 'image', href: imageUrl }
      ] : []
    };
  });

  const userId = computed(() => {
    return profile.value?.id || null;
  });

  const { data } = await useAsyncData(`product-${route.params.id}`, async () => {
    const response = await unAuthGet({
      api: 'product',
      params: `/${route.params.id}?${prepareGetUrl({id: route.params.id, user_id: userId.value})}`,
      lang: langCode.value
    });
    return response.data;
  }, { dedupe: 'cancel' });

  if (!data.value || !data.value.id) {
    throw createError({
      statusCode: 404,
      statusMessage: 'Product Not Found',
      fatal: true
    });
  }

  // Set initial product
  setProduct(data.value);

  // When navigating between products client-side, clear the old product and fetch the new one directly
  watch(() => route.params.id, async (newId, oldId) => {
    if (newId && newId !== oldId) {
      setProduct(null);
      selectedInventory.value = {};
      clickedAttributes.value = {};
      cartError.value = { attribute: null, quantity: null, inventory: null };
      quantity.value = 1;
      
      try {
        const response = await unAuthGet({
          api: 'product',
          params: `/${newId}?${prepareGetUrl({id: newId, user_id: userId.value})}`,
          lang: langCode.value
        });
        
        if (response && response.data && response.data.id) {
          setProduct(response.data);
        } else {
          throw createError({
            statusCode: 404,
            statusMessage: 'Product Not Found',
            fatal: true
          });
        }
      } catch (err) {
        console.error("Failed to load new product:", err);
      }
    }
  });


  const {refundable, warranty, getPriceType} = useProductHelper();

  const handleIntersection = (entries) => {
    entries.forEach((entry) => {

      if (entry.isIntersecting) {
        document.body.classList.remove('show-cart')

      } else {
        document.body.classList.add('show-cart')
      }
    });
  }

  const detailRightDoc = ref(null)
  const sectionObserver = ref(null);

  const initIntersection = async () => {
    if (detailRightDoc.value) {
      return
    }

    await nextTick();
    detailRightDoc.value = document.querySelector('#detail-right');
    if (detailRightDoc.value) {
      sectionObserver.value = new IntersectionObserver(handleIntersection, {});
      sectionObserver.value.observe(detailRightDoc.value);
    }
  };

  watch(product, async () => {
    await initIntersection();

    //Checking if the product has no attribute
    if (product.value?.inventory?.length === 1 && product.value?.inventory[0]?.inventory_attributes?.length === 0) {
      selectedInventory.value = product.value?.inventory[0]
    }
  });

  // Canonical URL redirect: when product loads with full category data,
  // redirect to the proper /parent-cat/sub-cat/product-slug/id URL
  watch(product, (newProd) => {
    if (!newProd?.id || !import.meta.client) return;
    if (String(newProd.id) !== String(route.params.id)) return;

    let categorySlugs = [];
    if (newProd.category_data && newProd.category_data.length) {
      categorySlugs = newProd.category_data.map(c => c.slug).reverse();
    } else if (newProd.category) {
      let current = newProd.category;
      while (current) {
        if (current.slug) {
          categorySlugs.unshift(current.slug);
        }
        current = current.parent;
      }
    }
    categorySlugs = categorySlugs.filter(s => s);

    if (categorySlugs.length === 0) return; // Not enough data to build canonical

    const productSlug = newProd.slug || null;
    const productPart = productSlug ? `${productSlug}/${newProd.id}` : `${newProd.id}`;

    const canonicalPath = `/${categorySlugs.join('/')}/${productPart}`;

    // Only redirect if the current path is different (avoid redirect loops)
    if (route.path !== canonicalPath) {
      navigateTo(canonicalPath, { replace: true });
    }
  }, { immediate: true });


  const clickedAttributes = ref({});
  const cartError = ref({
    attribute: null,
    quantity: null,
    inventory: null // for quantity/inventory errors
  });
  const selectedInventory = ref({});
  const currentAttributes = ref([])
  const descriptionExpand = ref(false);
  const optionChange = ref(false);
  const productInventory = ref(null);
  const imagePopup = ref(false);
  const hasReview = ref(true);
  const reviewLoaded = ref(true);
  const activatedPage = ref(false);
  const voucherPopOver = ref(false);

  // Price, Quantity, Shipping details
  const {productPrice, prevPrice} = usePriceHelper({product, productInventory: selectedInventory});
  const quantity = ref(1);
  const pricePopOver = ref(false);

  const downloadingPdf = ref(false);
  const downloadProductPdf = async () => {
    if (!product.value) return;
    downloadingPdf.value = true;
    try {
      const config = useRuntimeConfig();
      const downloadUrl = `${config.public.apiBase}api/v1/product/${product.value.id}/download-pdf?lang=${langCode.value}`;
      // Fetch the PDF as a binary blob — user stays on the same page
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

  const maxQuantity = computed(() => {
    return parseInt(selectedInventory.value?.quantity || 0);
  });

  const quantityChanged = (evt) => {
    quantity.value = evt.value;
  };

  const togglePricePopOver = () => {
    pricePopOver.value = !pricePopOver.value;
  };

  const closePricePopOver = () => {
    pricePopOver.value = false;
  };

  const toFixed = (num) => {
    return parseFloat(num).toFixed(2);
  };

  const shippingRule = computed(() => {
    return product.value?.shipping_rule?.shipping_places;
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

  const shippingPrice = computed(() => {
    return shippingPlace.value?.price || 0
  });

  const isFreeShipping = computed(() => {
    return !(parseFloat(shippingPrice.value) > 0)
  });

  const totalPrice = computed(() => {
    return parseFloat(productPrice.value) + parseFloat(shippingPrice.value);
  });

  const toggleVoucherPopOver = () => {
    voucherPopOver.value = !voucherPopOver.value;
  };

  const addWishList = () => {
    detailRightEl.value?.makeWishListed();
  };

  const productWhatsappUrl = computed(() => {
    const title = product.value?.title || 'Product';
    const message = encodeURIComponent(`Hello DC Tech, I would like to inquire about the price for: "${title}".`);
    return `https://wa.me/962782683333?text=${message}`;
  });

  onMounted(async () => {
    await initIntersection();

    emptyVoucher()
    emptySuggestedProducts()

    //Checking if the product has no attribute
    if (product.value?.inventory?.length === 1 && product.value?.inventory[0]?.inventory_attributes?.length === 0) {
      selectedInventory.value = product.value?.inventory[0]
    }

    document.body.classList.add('detail-page');
  });

  onUnmounted(() => {
    sectionObserver.value?.disconnect();
    document.body.classList.remove('detail-page');
  });


  const description = computed(() => {
    return product.value?.description || null
  })

  const extractListItems = (bodyHtml, listClass = 'desc-list', returnArray = false) => {
    // Clean up HTML space entities, multiple spaces, and image tags
    let cleaned = bodyHtml
      .replace(/&nbsp;/gi, ' ')
      .replace(/\u00a0/g, ' ')
      .replace(/\s+/g, ' ')
      .replace(/<img[\s\S]*?>/gi, '');

    let rawItems = [];

    // Case -1: Inline bullet characters like • or ·
    const cleanText = cleaned.replace(/<[^>]*>/g, '').trim();
    if (cleanText.includes('•') || cleanText.includes('·')) {
      const parts = cleanText.split(/[•·]/);
      parts.forEach(part => {
        const content = part.trim();
        if (content) rawItems.push(content);
      });
    }
    // Case 0: Table rows <tr> — parse table structures to bullet points
    else if (cleaned.toLowerCase().includes('<tr')) {
      const trMatches = cleaned.match(/<tr[^>]*>([\s\S]*?)<\/tr>/gi) || [];

      trMatches.forEach(tr => {
        const tdMatches = tr.match(/<td[^>]*>([\s\S]*?)<\/td>/gi) || [];
        if (tdMatches.length > 0) {
          const cells = tdMatches.map(td => td.replace(/<[^>]*>/g, '').trim()).filter(c => c);
          if (cells.length >= 2) {
            rawItems.push(`${cells[0]}: ${cells.slice(1).join(' ')}`);
          } else if (cells.length === 1) {
            rawItems.push(cells[0]);
          }
        } else {
          const content = tr.replace(/<[^>]*>/g, '').trim();
          if (content) rawItems.push(content);
        }
      });
    }
    // Case 1: Standard <li> list items — keep each <li> as one full bullet
    else if (cleaned.toLowerCase().includes('<li')) {
      const liMatches = cleaned.match(/<li[^>]*>([\s\S]*?)<\/li>/gi) || [];
      liMatches.forEach(li => {
        const content = li.replace(/<li[^>]*>/i, '').replace(/<\/li>/i, '').replace(/<[^>]*>/g, '').trim();
        if (content) rawItems.push(content);
      });
    }
    // Case 2: Standard <p> paragraphs — keep each <p> as one full bullet
    else if (cleaned.toLowerCase().includes('<p')) {
      const pMatches = cleaned.match(/<p[^>]*>([\s\S]*?)<\/p>/gi) || [];
      pMatches.forEach(p => {
        const content = p.replace(/<p[^>]*>/i, '').replace(/<\/p>/i, '').replace(/<[^>]*>/g, '').trim();
        if (content) rawItems.push(content);
      });
    }
    // Case 3: Line breaks <br> — split by <br>
    else if (cleaned.toLowerCase().includes('<br')) {
      const brParts = cleaned.split(/<br[^>]*>/gi);
      brParts.forEach(part => {
        const content = part.replace(/<[^>]*>/g, '').trim();
        if (content) rawItems.push(content);
      });
    }
    // Case 4: Newlines
    else {
      const lines = cleaned.split(/\r?\n/);
      lines.forEach(line => {
        const content = line.replace(/<[^>]*>/g, '').trim();
        if (content) rawItems.push(content);
      });
    }

    // Clean up each item — strip leading bullet chars, minimum 3 chars to avoid noise
    const items = rawItems
      .map(item => {
        let c = item.replace(/^[•\-\*\s✓:·]+/, '').trim();
        if (c) c = c.charAt(0).toUpperCase() + c.slice(1);
        return c;
      })
      .filter(item => item.length > 3);

    if (returnArray) return items;

    if (items.length > 0) {
      let listItems = '';
      items.forEach(content => {
        if (listClass === 'desc-list') {
          listItems += `<li><span class="list-bullet"></span><span class="list-content">${content}</span></li>`;
        } else {
          listItems += `<li>${content}</li>`;
        }
      });
      if (listItems) {
        return `<ul class="${listClass}">${listItems}</ul>`;
      }
    }

    return returnArray ? [] : cleaned;
  };

  const formatDescription = (html) => {
    if (!html) return '';
    
    // Normalize pseudo-headings and real headings to h3
    let standardized = html
      .replace(/<p>\s*<strong[^>]*>(.*?)<\/strong>\s*<\/p>/gi, '<h3>$1</h3>')
      .replace(/<p>\s*<b[^>]*>(.*?)<\/b>\s*<\/p>/gi, '<h3>$1</h3>')
      .replace(/<strong[^>]*>(.*?)<\/strong>\s*<br[^>]*>/gi, '<h3>$1</h3>')
      .replace(/<b[^>]*>(.*?)<\/b>\s*<br[^>]*>/gi, '<h3>$1</h3>')
      .replace(/<h[2456][^>]*>/gi, '<h3>')
      .replace(/<\/h[2456]>/gi, '</h3>');
      
    const sections = standardized.split(/<h3[^>]*>/gi);
    
    if (sections.length <= 1) {
      // No structured headings — chunk the items into multiple generic cards
      const itemsArray = extractListItems(standardized, 'desc-list', true);
      let cardsHtml = '';
      
      const fallbackTitles = [
        'Key Features',
        'Specifications',
        'Additional Details',
        'More Features',
        'General Specs',
        'Other Details'
      ];

      if (Array.isArray(itemsArray) && itemsArray.length > 0) {
        // Target ~5-6 items per card, but distribute evenly if there are many
        const numCards = Math.max(1, Math.ceil(itemsArray.length / 6));
        const chunkSize = Math.ceil(itemsArray.length / numCards);
        
        let cardIndex = 0;
        for (let i = 0; i < itemsArray.length; i += chunkSize) {
          const chunk = itemsArray.slice(i, i + chunkSize);
          let listHtml = '';
          chunk.forEach(content => {
            listHtml += `<li><span class="list-bullet"></span><span class="list-content">${content}</span></li>`;
          });
          
          const cardTitle = fallbackTitles[cardIndex] || `Features ${cardIndex + 1}`;
          
          cardsHtml += `
            <div class="desc-card">
              <h4 class="desc-heading">${cardTitle}</h4>
              <div class="desc-body">
                <ul class="desc-list">${listHtml}</ul>
              </div>
            </div>
          `;
          cardIndex++;
        }
      } else {
        // Absolute fallback if no items extracted
        cardsHtml = `
          <div class="desc-card desc-card--full">
            <h4 class="desc-heading">Key Features</h4>
            <div class="desc-body">${extractListItems(standardized)}</div>
          </div>
        `;
      }

      return `
        <div class="desc-specs-wrapper">
          <div class="desc-specs-container">${cardsHtml}</div>
        </div>
      `;
    }
    
    let specsHtml = '';
    
    // Skip the first section (plain description text before any h3 heading)
    // Only process named sections (h3 headings) and skip any "Description" ones
    for (let i = 1; i < sections.length; i++) {
      const parts = sections[i].split(/<\/h3>/i);
      if (parts.length < 2) continue;
      
      let headingHtml = parts[0];
      let bodyHtml = parts[1];
      
      const headingText = headingHtml.replace(/<[^>]*>/g, '').trim();
      
      // Skip Description sections entirely
      if (/description/i.test(headingText)) continue;
      
      // Skip empty sections
      const hasBodyText = bodyHtml.replace(/<[^>]*>/g, '').trim().length > 0;
      if (!hasBodyText) continue;
      
      const formattedBody = extractListItems(bodyHtml);
      
      specsHtml += `
        <div class="desc-card">
          <h4 class="desc-heading">${headingText}</h4>
          <div class="desc-body">${formattedBody}</div>
        </div>
      `;
    }
    
    if (!specsHtml) {
      // All sections filtered — chunk the items into multiple generic cards
      const itemsArray = extractListItems(standardized, 'desc-list', true);
      let cardsHtml = '';
      
      if (Array.isArray(itemsArray) && itemsArray.length > 0) {
        const numCards = Math.max(1, Math.ceil(itemsArray.length / 6));
        const chunkSize = Math.ceil(itemsArray.length / numCards);
        
        for (let i = 0; i < itemsArray.length; i += chunkSize) {
          const chunk = itemsArray.slice(i, i + chunkSize);
          let listHtml = '';
          chunk.forEach(content => {
            listHtml += `<li><span class="list-bullet"></span><span class="list-content">${content}</span></li>`;
          });
          cardsHtml += `
            <div class="desc-card">
              <div class="desc-body">
                <ul class="desc-list">${listHtml}</ul>
              </div>
            </div>
          `;
        }
      } else {
        cardsHtml = `
          <div class="desc-card desc-card--full">
            <div class="desc-body">${extractListItems(standardized)}</div>
          </div>
        `;
      }

      return `
        <div class="desc-specs-wrapper">
          <div class="desc-specs-container">${cardsHtml}</div>
        </div>
      `;
    }
    
    return `
      <div class="desc-specs-wrapper">
        <div class="desc-specs-container">${specsHtml}</div>
      </div>
    `;
  };

  const formattedDescription = computed(() => {
    return formatDescription(description.value);
  });

  const overview = computed(() => {
    return extractListItems(product.value?.overview || '', 'overview-list')
  });
  const reviewCount = computed(() => {
    return product.value?.review_count || 0
  });
  const productRating = computed(() => {
    return product.value?.rating || 0
  });
  const productImage = computed(() => {
    return product.value?.image || null
  });
  const productImageList = computed(() => {
    return product.value?.product_image_names || []
  });

  /*
  const timeDifference = computed(() => {
      const len = product.value.id.toString()?.length
      let highest = ''
      for (let i = 1; i <= len; i++) {
          highest += '9'
      }
      return ((product.value.id / highest) * 100).toFixed(2)
  });
  */

  const endTime = computed(() => {
    return product.value?.end_time || null
  });
  const productId = computed(() => {
    return route.params.id
  });
  const statusPublic = computed(() => {
    return parseInt(product.value?.status) === 1
  });
  const category = computed(() => {
    return product.value?.category
  });
  const currentCategories = computed(() => {
    return product.value?.current_categories
  });
  const productTitle = computed(() => {
    return product.value?.title || ''
  });

  const preparedSlug = computed(() => {
    return categoryData.value?.map(i => {
      return {title: i.title, link: categoryLink(i)};
    })?.reverse();
  });

  const categoryData = computed(() => {
    return product.value?.category_data
  });

  /*
  const productSlug = computed(() => {
      return product.value?.slug
  });
  */

  const bundleDeal = computed(() => {
    return product.value?.bundle_deal
  });

  const isInStock = computed(() => {
    if (optionChange.value) {
      return productInventory.value?.quantity > 0
    }

    if (product.value.in_stock !== undefined) {
      return product.value.in_stock
    }
    return true
  });

  const inStock = computed(() => {
    return isInStock.value ? t('detail.inStock') : t('detail.outOfStock');
  });

  const vouchers = computed(() => {
    return product.value?.vouchers;
  });

  const brand = computed(() => {
    return product.value?.brand?.title || '';
  });

  /*
  const productAttributeImage = computed(() => {
      const attrImg = []
      product.value.product_image_names.forEach((i, key) => {

          if (i.attributes.length) {
              attrImg[i.attributes[0]?.attribute_value_id] = {value: i, key: key}
          }
      });
      return attrImg;
  });
  */

  watch(product, (newVal) => {
    if (newVal?.attribute) {
      newVal.attribute.forEach(attr => {
        if (!clickedAttributes.value[attr.id]) {
          clickedAttributes.value[attr.id] = null;
        }
      });
    }
  }, { immediate: true });

  const productAttributes = computed(() => {
    return product.value?.attribute?.map(i => {
      return {
        ...i,
        values: i.values.reduce((a, item) => {
          a[`${item.attribute_id}-${item.attribute_value_id}`] = item
          return a;
        }, {})
      }
    }) || [];
  });

  const attrRef = ref(null);
  const productImagesRef = ref(null);

  const hasCartError = (event) => {
    cartError.value = event
    attrRef.value.scrollIntoView({behavior: 'smooth', block: 'center', inline: 'center'});
  };

  const setImagePopup = (event) => {
    imagePopup.value = event;
  };

  const handleAttrClick = (attrId, valId, avIndex, av) => {
    if (clickedAttributes.value[attrId] === valId) {
      // Toggle off
      clickedAttributes.value[attrId] = null;
      delete currentAttributes.value[attrId];
      selectedInventory.value = {};
      
      // Update image if needed (back to default or best remaining match)
      selectedAttribute({key: avIndex, value: null}); 
    } else {
      // Select new
      clickedAttributes.value[attrId] = valId;
      selectedAttribute({key: avIndex, value: av});
    }
  };

  const selectedAttribute = (data) => {
    cartError.value.attribute = null;
    //this.attrHover(data.value)

    currentAttributes.value[data.key.split('-')[0]] = data.value

    const imageMap = []
    product.value.product_image_names.map(i => {
      imageMap[i.attributes.map(j => {
        return j.attribute_value_id
      }).sort().join('-')] = i.image
    })

    const currentSelected = currentAttributes.value.map(i => {
      return i?.attribute_value_id
    }).filter(i => {
      return i
    })

    let bestMatch = null;
    let highestScore = -1;

    Object.keys(imageMap).forEach(key => {
      const splitKey = key.split('-').map(Number);
      const score = splitKey.reduce((acc, value) => acc + (currentSelected.includes(value) ? 1 : 0), 0);

      if (score > highestScore) {
        highestScore = score;
        bestMatch = imageMap[key];
      }
    });

    const selectedImage = highestScore > 0 ? bestMatch : null
    const imageIndex = productImageList.value?.findIndex(i => {
      return i.image === selectedImage
    })
    productImagesRef.value.zoomActiveChange(imageIndex > -1 ? imageIndex + 1 : 0)

    if (Object.values(currentAttributes.value).length === productAttributes.value.length) {

      const selected = Object.values(currentAttributes.value).map(i => {
        return i.attribute_value_id
      })

      const selectedAttr = selected.sort().join('-')

      let currentInventory = null
      const inventoryAttr = []


      for (var i of product.value?.inventory) {
        const invAttr = []
        i.inventory_attributes.forEach(j => {
          invAttr.push(parseInt(j.attribute_value_id))
        })

        inventoryAttr[invAttr.sort().join('-')] = i
      }

      if (inventoryAttr[selectedAttr]) {
        currentInventory = inventoryAttr[selectedAttr]
      }

      selectedInventory.value = currentInventory
      optionChanged(currentInventory)
    } else {
      selectedInventory.value = {}
    }
  };

  const descriptionToggle = () => {
    descriptionExpand.value = !descriptionExpand.value
  };

  const closeVoucherPopOver = () => {
    voucherPopOver.value = false
  };

  const fetchedReview = (evt) => {
    hasReview.value = !!evt
    reviewLoaded.value = !!!evt
  };

  const optionChanged = (evt) => {
    optionChange.value = true
    productInventory.value = evt

  };

  const qty = (direction) => {
    if (quantity.value + direction === 0) {
      return
    }
    quantity.value += direction
  };

</script>

<style>
#price-pop-over {
  margin-left: 24px !important;
}

@media only screen and (min-width: 768px) {
  .product-detail .detail-right .sticky-right {
    margin-top: 130px !important;
  }
}

/* Modern Description Styling */
.product-description-container {
  margin-top: 40px;
}

.modern-description-layout {
  display: flex;
  flex-direction: column;
  gap: 24px;
}

.desc-main-container {
  width: 100%;
}

.desc-specs-container {
  display: grid;
  grid-template-columns: 1fr;
  gap: 24px;
  width: 100%;
  align-items: start;
}

@media only screen and (min-width: 1024px) {
  .desc-specs-container {
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
  }
}

.desc-card {
  background: #ffffff;
  border-radius: 12px;
  border: 1px solid #f1f5f9;
  padding: 24px;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.01);
  transition: all 0.3s ease;
  height: 100%;
}

.desc-card:hover {
  box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.04), 0 4px 6px -2px rgba(0, 0, 0, 0.02);
  border-color: #e2e8f0;
}

.desc-heading {
  font-size: 1.25rem !important;
  font-weight: 700 !important;
  color: #0f172a !important;
  margin-bottom: 16px !important;
  padding-bottom: 10px;
  border-bottom: 2px solid #f1f5f9;
  position: relative;
  text-transform: capitalize;
}

.desc-heading::after {
  content: '';
  position: absolute;
  bottom: -2px;
  left: 0;
  width: 40px;
  height: 2px;
  background-color: #0a3d91;
  border-radius: 2px;
}

.desc-body p {
  color: #475569;
  font-size: 0.95rem;
  line-height: 1.7;
  margin-bottom: 12px;
}

.desc-body p:last-child {
  margin-bottom: 0;
}

/* Standard bullet list for Overview & Key Features */
.overview-list {
  list-style-type: disc !important;
  padding-left: 32px !important;
  margin: 12px 0 0 0 !important;
}

.overview-list li {
  list-style-type: disc !important;
  display: list-item !important;
  margin-bottom: 0 !important;
  color: #0f172a !important;
  font-size: 16px !important;
  line-height: 1.6 !important;
}

.overview-list li::marker {
  color: #0a3d91 !important;
}

.overview-list li:last-child {
  margin-bottom: 0 !important;
}

/* Beautiful custom list for Key Features / Compatibility */
.desc-list {
  list-style: none;
  padding: 0 !important;
  margin: 0;
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.desc-list li {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  padding: 10px 14px;
  background: #f8fafc;
  border-radius: 8px;
  border: 1px solid #f1f5f9;
  transition: transform 0.2s ease, background-color 0.2s ease;
}

.desc-list li:hover {
  transform: translateY(-2px);
  background: #f1f5f9;
  border-color: #cbd5e1;
}

.list-bullet {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  height: 1.35rem;
  width: 8px;
  min-width: 8px;
}

.list-bullet::before {
  content: '';
  width: 5px;
  height: 5px;
  background-color: #0a3d91;
  border-radius: 50%;
}

.list-content {
  color: #334155;
  font-size: 0.9rem;
  line-height: 1.5;
  font-weight: 500;
}

/* Specific styling for sections */
.desc-card.compatibility li {
  background: #f0fdf4;
  border-color: #dcfce7;
}

.desc-card.compatibility li:hover {
  border-color: #bbf7d0;
}

.datasheet-inline-btn {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: #ffffff;
  border: 1px solid #ddd;
  border-radius: 6px;
  padding: 6px 12px;
  font-size: 13px;
  font-weight: 600;
  color: #475569;
  cursor: pointer;
  box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
  transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.datasheet-inline-btn:hover:not(:disabled) {
  background: #f8fafc;
  border-color: #ccc;
  color: #0f172a;
  transform: translateY(-1px);
}

.datasheet-inline-btn:active:not(:disabled) {
  transform: translateY(0) scale(0.98);
}

.datasheet-inline-btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.datasheet-btn-content {
  display: inline-flex;
  align-items: center;
  gap: 8px;
}

.datasheet-red-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  background: #dc2626;
  color: #ffffff;
  border: none;
  border-radius: 8px;
  padding: 12px 30px;
  font-size: 16px;
  font-weight: 700;
  cursor: pointer;
  box-shadow: 0 4px 6px -1px rgba(220, 38, 38, 0.2), 0 2px 4px -1px rgba(220, 38, 38, 0.1);
  transition: all 0.25s ease;
}

.datasheet-red-btn:hover:not(:disabled) {
  background: #b91c1c;
  transform: translateY(-1px);
  box-shadow: 0 10px 15px -3px rgba(220, 38, 38, 0.3), 0 4px 6px -2px rgba(220, 38, 38, 0.15);
}

.datasheet-red-btn:active:not(:disabled) {
  transform: translateY(0) scale(0.98);
}

.datasheet-red-btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}
</style>


