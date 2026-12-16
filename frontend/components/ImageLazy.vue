<template>
  <img
    ref="lazyImage"
    :alt="props.alt"
    :title="props.title"
    :height="props.height"
    :width="props.width"
    :style="{opacity: imgOpacity}"
    @error="onError"
  >
</template>

<script setup>
  import {onMounted, onUnmounted, ref, watch} from "vue";
  import {useUtils} from "~/composables/useUtils";

  const props = defineProps({
    alt: {
      type: String,
      default: null,
    },
    title: {
      type: String,
      default: null,
    },
    lazySrc: {
      type: String,
      default: null,
    },
    width: {
      type: [String, Number],
      default: null
    },
    height: {
      type: [String, Number],
      default: null
    }
  });

  const imgOpacity = ref(0);
  const lazyImage = ref(null);
  let observer = null;

  const loadImage = () => {
    if (lazyImage.value && props.lazySrc) {
      lazyImage.value.setAttribute('src', props.lazySrc);
    }
  };

  watch(() => props.lazySrc, (newVal) => {
    if (lazyImage.value) {
      lazyImage.value.dataset.errorHandled = 'false';
      loadImage();
    }
  });

  onMounted(() => {
    observer = new IntersectionObserver(([entry]) => {
      if (entry.isIntersecting) {
        loadImage();
        observer.unobserve(entry.target);
      }
    }, {
      root: null,
      threshold: 0
    });

    observer.observe(lazyImage.value);

    lazyImage.value.addEventListener('load', () => {
      if (lazyImage.value) {
        lazyImage.value.removeAttribute('data-src');
        imgOpacity.value = 1;
      }
    });
  });

  onUnmounted(() => {
    if (observer) {
      observer.disconnect();
    }
  });

  const {getImageURL} = useUtils();

  const onError = (e) => {
    const img = e.target;
    if (img.dataset.errorHandled === 'true') return;
    img.dataset.errorHandled = 'true';
    observer?.unobserve(img);
    img.removeAttribute('data-src');
    img.src = getImageURL();
    imgOpacity.value = 1;
  }

</script>

