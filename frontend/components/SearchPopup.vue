<template>
  <div class="search-popup absolute top-full left-0 right-0 z-[110] mt-2 max-h-[80vh] overflow-y-auto overflow-x-hidden bg-white shadow-[0_20px_50px_rgba(0,0,0,0.15)] border border-slate-100 rounded-2xl scrollbar-thin scrollbar-thumb-slate-200">
    <div class="popup-inner p-4 md:p-6 text-left w-full">
      <div class="pop-over-content w-full text-left">
        <div class="spinner-wrapper flex items-center justify-center py-10" v-if="fetchingData">
          <spinner :radius="40"/>
        </div>

        <div v-if="!props.searchedText" class="w-full text-left">
          <div v-if="recentSearches.length > 0" class="flex flex-col gap-2 w-full text-left">
            <div class="flex items-center justify-between border-b-2 border-slate-800 pb-2 mb-3">
               <h4 class="text-[13px] font-bold text-slate-800">
                 Recent searches
               </h4>
               <button @click.prevent="clearRecentSearches" class="text-[11px] text-red-500 hover:underline font-bold">Clear history</button>
            </div>
            <div class="flex flex-col">
              <button
                v-for="(history, index) in recentSearches"
                :key="`hist-${index}`"
                @click.prevent="makeSearch(history)"
                class="flex items-center gap-2 py-2 px-1 hover:bg-slate-50 transition-all text-sm text-slate-600 text-left border-b border-slate-100 last:border-0 group"
              >
                <svg class="w-4 h-4 text-slate-400 group-hover:text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="group-hover:text-blue-600">{{ history }}</span>
              </button>
            </div>
          </div>
          <div v-else class="py-6 text-center text-slate-400 text-sm">
             Start typing to search for products...
          </div>
        </div>

        <div v-else-if="matchedResult" class="flex flex-col gap-6 w-full text-left overflow-x-hidden">
          
          <!-- Brands / Suggested -->
          <div v-if="suggested.length" class="w-full text-left max-w-full">
            <h4 class="block w-full text-left text-[14px] font-bold text-slate-800 border-b-2 border-slate-800 pb-2 mb-3 uppercase tracking-wider">
              Brands
            </h4>
            <div class="flex flex-col w-full text-left">
              <button
                v-for="(value, index) in suggested"
                :key="`sug-${index}`"
                @click.prevent="makeSearch(value.title)"
                class="block w-full py-2 px-1 text-left hover:bg-slate-50 transition-all group border-b border-slate-100 last:border-0"
              >
                <span class="block w-full text-[14px] font-normal text-slate-600 group-hover:text-blue-600 truncate text-left">{{value.title}}</span>
              </button>
            </div>
          </div>

          <!-- Categories -->
          <div v-if="categories.length" class="w-full text-left max-w-full">
            <h4 class="block w-full text-left text-[14px] font-bold text-slate-800 border-b-2 border-slate-800 pb-2 mb-3 uppercase tracking-wider">
              Categories
            </h4>
            <div class="flex flex-col w-full text-left">
              <nuxt-link
                v-for="(value, index) in categories"
                :key="`c-${index}`"
                :to="categoryLink(value)"
                class="block w-full py-2 px-1 text-left hover:bg-slate-50 transition-all group border-b border-slate-100 last:border-0"
                @click="closePopup"
              >
                <span class="block w-full text-[14px] font-normal text-slate-600 group-hover:text-blue-600 truncate text-left">{{value.title}}</span>
              </nuxt-link>
            </div>
          </div>

          <!-- Products -->
          <div v-if="products.length" class="w-full text-left max-w-full">
            <h4 class="block w-full text-left text-[14px] font-bold text-slate-800 border-b-2 border-slate-800 pb-2 mb-3 uppercase tracking-wider">
              {{ $t('searchPopup.products') || 'Products' }}
            </h4>
            <div class="flex flex-col gap-2 w-full max-w-full overflow-hidden">
              <SearchedProductTile
                v-for="(value, index) in products"
                :key="value.id"
                :product="value"
                @on-click="closePopup"
                class="w-full max-w-full text-left"
              />
            </div>
            <div class="mt-4 pt-4 border-t border-slate-100 text-center">
               <button @click.prevent="makeSearch(props.searchedText)" class="text-xs font-bold text-blue-600 hover:underline flex items-center justify-center w-full gap-1">
                 View all results <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
               </button>
            </div>
          </div>
          
          <div v-else class="py-6 text-center">
             <p class="text-sm text-slate-500">No products found.</p>
          </div>
        </div>


        <div v-else-if="props.searchedText" class="py-12 text-center">
          <div class="text-slate-300 mb-4">
            <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
          </div>
          <h4 class="text-slate-800 font-bold">{{ $t('searchPopup.nothingFound') }}</h4>
          <p class="text-slate-400 text-sm mt-1">We couldn't find any results for "{{ props.searchedText }}"</p>
        </div>

      </div>
    </div>
  </div>
</template>

<script setup>
  import {storeToRefs} from "pinia";
  import {useCommonStore} from "../store/common";
  import debounce from "debounce";
  import {prepareGetUrl} from "../utils/fetchClient";
  import {onMounted} from "vue";
  import {useUtils} from "~/composables/useUtils";
  import {useLanguageStore} from "../store/language";
  import {useListingStore} from "../store/listing";

  const emit = defineEmits(['close']);

  const props = defineProps({
    searchedText: {
      type: String,
      default: '',
    }
  });

  const languageStore = useLanguageStore();
  const {langCode} = storeToRefs(languageStore);

  const listingStore = useListingStore();
  const {searchedSuggestion, searched} = storeToRefs(listingStore);
  const {fetchSearchedSuggestion, updateSearch, setSearchedSuggestion} = listingStore;

  const commonStore = useCommonStore();
  const {unAuthGet} = commonStore;

  const router = useRoute();

  const makeSearch = (searched) => {
    if (searched !== searched.value) {
      router.push({path: 'search', query: {q: searched}});
      updateSearch(searched);
    }
  };

  const currentPricing = (value) => {
    return value?.offered ? value?.offered : value?.selling;
  };

  const closePopup = () => {
    emit('close');
  };

  const handleSearch = debounce((value) => {
    if (value) {
      fetchData();
    } else {
      setSearchedSuggestion({ product: [], suggested: [], category: [] });
      loadRecentSearches();
    }
  }, 300);

  watch(() => props.searchedText, (value) => {
    handleSearch(value);
  });

  const {getImageURL, categoryLink} = useUtils();


  const matchedResult = computed(() => {
    return products.value.length || suggested.value.length || categories.value.length;
  });

  const products = computed(() => {
    return searchedSuggestion.value?.product || [];
  });

  const suggested = computed(() => {
    return searchedSuggestion.value?.suggested || [];
  });

  const categories = computed(() => {
    return searchedSuggestion.value?.category || [];
  });

  const fetchingData = ref(false);

  const recentSearches = ref([]);
  
  const loadRecentSearches = () => {
    try {
      recentSearches.value = JSON.parse(localStorage.getItem('recent_searches') || '[]');
    } catch(e) {
      recentSearches.value = [];
    }
  };

  const clearRecentSearches = () => {
    localStorage.removeItem('recent_searches');
    recentSearches.value = [];
  };

  const fetchData = async () => {
    fetchingData.value = true;

    const data = await unAuthGet({
      api: 'search',
      params: `?${prepareGetUrl({q: props.searchedText})}`,
      lang: langCode.value
    });
    fetchingData.value = false;
    setSearchedSuggestion(data.data);
  };

  onMounted(async () => {
    loadRecentSearches();
    if (props.searchedText && !searchedSuggestion.value) {
      await fetchData();
    }
  })
</script>
