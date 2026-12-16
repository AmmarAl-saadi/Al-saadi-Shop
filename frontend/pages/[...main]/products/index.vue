<template>
  <listing-layout
    :result-title="slugText"
    :product-params="productParams"
  />
</template>

<script setup>
  import {useCommonStore} from "~/store/common";
  import {useMetaData} from '~/composables/useMetaData'

  definePageMeta({
    middleware: ['common-middleware'],
    layout: 'default',
  });

  const commonStore = useCommonStore();
  const {customScripts} = storeToRefs(commonStore);

  const {pageMeta, slugToText} = useMetaData();
  const {site_setting} = storeToRefs(commonStore);

  const route = useRoute();

  const {t} = useI18n();

  const mainParam = computed(() => {
    const m = route?.params?.main;
    return Array.isArray(m) ? m[m.length - 1] : m;
  });

  const isDailyDiscover = computed(() => {
    return mainParam.value === 'daily-discover';
  });

  const slugText = computed(() => {
    return isDailyDiscover.value ? t('discover.dailyDiscover') : slugToText(mainParam.value);
  });

  useHead(pageMeta({
    ...site_setting.value,
    ...{meta_title: `${slugText.value} | ${site_setting.value?.meta_title}`}
  }));

  const productParams = computed(() => {
    return route.query;
  });

</script>
