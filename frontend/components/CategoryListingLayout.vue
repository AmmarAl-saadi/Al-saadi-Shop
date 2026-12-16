<template>
  <client-only>
    <div class="container-fluid ptb-20 ptb-sm-15 flow-hidden">
      <div class="mlr--5">
        <div
          v-if="fetchingCategoryData"
          class="tile-container category-tile-wrapper"
        >
          <div class="shimmer-wrapper">
            <tile-shimmer
              class="category-tile"
              v-for="index in shimmerCount.PRODUCT"
              :key="index"
            />
          </div>
        </div>
        <div
          v-else
          class="pos-rel"
        >
          <div
            v-if="!currentItems.length"
            class="info-msg"
          >
            {{ $t('categoryListingLayout.noItemFound') }}
          </div>
          <div
            v-else
          >
            <div
              v-if="isBrandPage"
              class="category-tile-wrapper"
            >
              <brand-tile
                class="category-tile"
                v-for="(value, index) in currentItems"
                :key="index"
                :brand="value"
              />
            </div>

            <div
              v-else
              class="category-tile-wrapper"
            >
              <sub-category-tile
                class="category-tile"
                v-for="(value, index) in currentItems"
                :key="index"
                :sub-category="value"
                :category="subCategoriesMap[value.id]"
              />
            </div>

          </div>
          <pagination
            class="mt-15 mt-sm-10"
            :total-page="totalPage"
          />
        </div>
      </div>
    </div>
  </client-only>
</template>
<script setup>

  import {useCommonStore} from "~/store/common";
  import {useCategoryStore} from "~/store/category";
  import {useLanguageStore} from "~/store/language";
  import {storeToRefs} from "pinia";
  import {prepareGetUrl} from "~/utils/fetchClient";
  import {onMounted} from "vue";
  import {useConstants} from "~/composables/useConstants";


  const props = defineProps({
    subCategoriesMap: {
      type: Object,
      default: null
    },
  });

  const languageStore = useLanguageStore();
  const {langCode} = storeToRefs(languageStore);


  const categoryStore = useCategoryStore();
  const {emptyCategories} = categoryStore;

  const commonStore = useCommonStore();
  const {getRequest} = commonStore;

  const result = ref(null);
  const fetchingCategoryData = ref(true);

  const route = useRoute();
  const {shimmerCount} = useConstants();

  const isBrandPage = computed(() => {
    return route?.name?.includes('brands')
  });

  const currentItems = computed(() => {
    const items = result.value?.data || []
    if (isBrandPage.value) return items

    // Define the 12 essential categories for DC Tech
    const essential = [
      { id: 1, title: 'Computer Systems', slug: 'computer-systems' },
      { id: 2, title: 'Components', slug: 'components' },
      { id: 3, title: 'Security Solutions', slug: 'security-solutions' },
      { id: 4, title: 'Network', slug: 'network' },
      { id: 5, title: 'Gaming', slug: 'gaming' },
      { id: 6, title: 'Point of Sale', slug: 'point-of-sale' },
      { id: 7, title: 'Connectors and Convertors', slug: 'connectors-and-convertors' },
      { id: 8, title: 'Camera and Recorder', slug: 'camera-and-recorder' },
      { id: 9, title: 'Audio', slug: 'audio' },
      { id: 10, title: 'Accessories', slug: 'accessories' },
      { id: 11, title: 'Printers & Supplies', slug: 'printers--supplies' },
      { id: 12, title: 'Cables', slug: 'cables' }
    ]

    // Create a copy of fetched items
    const finalItems = [...items]

    // If we are on the first page, ensure all essential categories are present
    if ((route.query?.page || 1) == 1) {
      essential.forEach(ess => {
        const found = finalItems.find(i => 
          i.slug === ess.slug || 
          i.title?.toLowerCase() === ess.title.toLowerCase()
        )
        if (!found) {
          finalItems.push({
            ...ess,
            image: null, // SubCategoryTile uses premium mapping if image is null
            status: 1
          })
        }
      })
    }

    return finalItems
  });

  const totalPage = computed(() => {
    return result.value?.last_page || 1
  });

  const fetchingData = async () => {
    fetchingCategoryData.value = true

    let apiName = 'categories'
    if (isBrandPage.value) {
      apiName = 'brands'
    }

    const data = await getRequest({
      params: `?${prepareGetUrl({
        page: route.query?.page || 1
      })}`,
      lang: langCode.value,
      api: apiName
    })

    result.value = data?.data
    fetchingCategoryData.value = false
  };

  watch(() => route.query, async () => {
    emptyCategories();
    await fetchingData();
  });

  onMounted(async () => {
    emptyCategories();
    await fetchingData();
  });

</script>
