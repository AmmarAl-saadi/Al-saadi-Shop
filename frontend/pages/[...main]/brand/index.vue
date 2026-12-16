<template>
  <listing-layout/>
</template>

<script setup>

  import {useCommonStore} from "~/store/common";
  import {storeToRefs} from "pinia";
  import {useMetaData} from "~/composables/useMetaData";

  definePageMeta({
    middleware: ['common-middleware'],
    layout: 'default',
  });

  const commonStore = useCommonStore();
  const {customScripts} = storeToRefs(commonStore);

  const route = useRoute();
  const {pageMeta, slugToText} = useMetaData();
  const {site_setting} = storeToRefs(commonStore);

  const mainParam = computed(() => {
    const m = route?.params?.main;
    return Array.isArray(m) ? m[m.length - 1] : m;
  });

  useHead(pageMeta({
    ...site_setting.value,
    ...{meta_title: `${slugToText(mainParam.value)} | ${site_setting.value?.meta_title}`}
  }));

</script>
