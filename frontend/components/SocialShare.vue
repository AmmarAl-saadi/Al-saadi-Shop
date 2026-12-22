<template>
  <div class="flex flex-col gap-3 mt-5 w-full social-share">
    <!-- Share to WhatsApp -->
    <a
      target="_blank"
      :href="whatsappShareLink"
      class="whatsapp-btn-modern-link"
    >
      <button class="whatsapp-btn-modern">
        <div class="whatsapp-icon-bg">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
          </svg>
        </div>
        <span class="whatsapp-btn-text">Share to Whatsapp</span>
      </button>
    </a>

    <!-- Copy Link -->
    <button @click="copyProductLink" class="copy-link-btn-modern">
      <div class="copy-icon-bg">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" />
          <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" />
        </svg>
      </div>
      <span class="copy-btn-text">{{ copyStatusText }}</span>
    </button>
  </div>
</template>

<script setup>
  import {useCommonStore} from "~/store/common";
  import {storeToRefs} from "pinia";
  import {ref, computed, toRefs} from "vue";

  const props = defineProps({
    product: {
      type: Object
    }
  });

  const {product} = toRefs(props);

  const commonStore = useCommonStore();
  const {site_setting} = storeToRefs(commonStore);

  const route = useRoute();

  const currentURL = computed(() => {
    const baseUrl = window.location.origin
    return route ? baseUrl + route.path : baseUrl
  });

  const whatsappShareLink = computed(() => {
    const text = `Check out this product: ${currentURL.value}`;
    return `https://api.whatsapp.com/send?text=${encodeURIComponent(text)}`;
  });

  const metaTitle = computed(() => {
    return product.value?.meta_title || site_setting.value?.meta_title || ""
  });

  const metaDescription = computed(() => {
    return product.value?.meta_description || site_setting.value?.meta_description || ""
  });

  const productTags = computed(() => {
    return product.value?.tags ?? ''
  });

  const copyStatusText = ref("Copy link");

  const copyProductLink = async () => {
    try {
      await navigator.clipboard.writeText(currentURL.value);
      copyStatusText.value = "Copied!";
      setTimeout(() => {
        copyStatusText.value = "Copy link";
      }, 2000);
    } catch (err) {
      copyStatusText.value = "Failed to copy";
      setTimeout(() => {
        copyStatusText.value = "Copy link";
      }, 2000);
    }
  };

</script>

<style scoped>
.whatsapp-btn-modern-link {
  text-decoration: none;
  width: 100%;
}

.whatsapp-btn-modern {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 12px;
  background: #25D366; /* Official WhatsApp Green */
  color: #ffffff;
  height: 44px;
  border: none;
  border-radius: 10px;
  font-size: 1em;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.2s ease;
  box-shadow: 0 1px 0 rgba(255, 255, 255, .3) inset;
  width: 100%;
}

.whatsapp-btn-modern:hover {
  background: #20BA5A;
  transform: translateY(-1px);
}

.whatsapp-btn-modern:active {
  transform: translateY(0);
}

.whatsapp-icon-bg {
  display: flex;
  align-items: center;
  justify-content: center;
  color: #ffffff;
}

.whatsapp-btn-text {
  letter-spacing: 0.01em;
}

.copy-link-btn-modern {
  display: none; /* Hidden by default on desktop/laptop views */
  align-items: center;
  justify-content: center;
  gap: 12px;
  background: #F8F3E2; /* Slate 100 */
  color: #0f172a; /* Slate 900 */
  height: 44px;
  border: 1px solid #cbd5e1; /* Slate 300 */
  border-radius: 10px;
  font-size: 1em;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.2s ease;
  width: 100%;
}

.copy-link-btn-modern:hover {
  background: #E9E0CE; /* Slate 200 */
  border-color: #94a3b8; /* Slate 400 */
}

.copy-link-btn-modern:active {
  transform: translateY(0);
}

.copy-icon-bg {
  display: flex;
  align-items: center;
  justify-content: center;
}

.copy-btn-text {
  letter-spacing: 0.01em;
}

/* Show only on mobile and tablet views */
@media only screen and (max-width: 992px) {
  .copy-link-btn-modern {
    display: flex;
  }
}
</style>
