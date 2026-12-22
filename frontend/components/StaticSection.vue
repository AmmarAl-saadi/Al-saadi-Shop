<template>
  <div>
    <!-- SOCIAL / PORTFOLIO BAR -->
    <div style="background:#FFFFFF;border-bottom:1px solid #E9E0CE;">
      <div class="max-w-[1800px] mx-auto px-4 py-3 grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x" style="border-color:#E9E0CE;">
        <a
          href="https://github.com/AmmarAl-saadi"
          target="_blank"
          rel="noopener noreferrer"
          class="flex flex-row items-center justify-center text-left gap-3 py-3 md:py-2 px-4 w-full hover:bg-[#FEFCEF] transition-colors"
        >
          <img
            src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/github/github-original.svg"
            alt="GitHub"
            class="flex-shrink-0 w-9 h-9 object-contain"
          />
          <div>
            <p class="font-bold text-[14px]" style="color:#2B1B21;">GitHub</p>
            <p class="text-[12px]" style="color:#6E5A60;">github.com/AmmarAl-saadi</p>
          </div>
        </a>

        <a
          href="https://www.linkedin.com/in/ammar-al-saadi"
          target="_blank"
          rel="noopener noreferrer"
          class="flex flex-row items-center justify-center text-left gap-3 py-3 md:py-2 px-4 w-full hover:bg-[#FEFCEF] transition-colors"
        >
          <div class="flex-shrink-0 w-9 h-9 rounded-full bg-[#0A66C2] flex items-center justify-center">
            <img
              src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/linkedin/linkedin-plain.svg"
              alt="LinkedIn"
              class="w-5 h-5 object-contain"
              style="filter: brightness(0) invert(1);"
            />
          </div>
          <div>
            <p class="font-bold text-[14px]" style="color:#2B1B21;">LinkedIn</p>
            <p class="text-[12px]" style="color:#6E5A60;">linkedin.com/in/ammar-al-saadi</p>
          </div>
        </a>

        <a
          href="https://ammaral-saadi.github.io/Portfolio"
          target="_blank"
          rel="noopener noreferrer"
          class="flex flex-row items-center justify-center text-left gap-3 py-3 md:py-2 px-4 w-full hover:bg-[#FEFCEF] transition-colors"
        >
          <img
            src="/images/ammar-logo.png"
            alt="Portfolio"
            class="flex-shrink-0 w-9 h-9 rounded-full object-cover"
          />
          <div>
            <p class="font-bold text-[14px]" style="color:#2B1B21;">Portfolio</p>
            <p class="text-[12px]" style="color:#6E5A60;">ammaral-saadi.github.io/Portfolio</p>
          </div>
        </a>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useUtils } from "~/composables/useUtils";

const props = defineProps({
  siteFeatures: {
    type: Array,
    default: () => []
  }
});

const { getImageURL } = useUtils();
</script>

<style scoped>
.site-feature-detail :deep(h3),
.site-feature-detail :deep(h4),
.site-feature-detail :deep(p:first-child) {
  font-weight: 500;
  font-size: 14px;
  color: #222222;
  margin: 0;
  line-height: 1.25;
}

.site-feature-detail :deep(strong),
.site-feature-detail :deep(b) {
  font-weight: 700 !important;
}

.site-feature-detail :deep(p),
.site-feature-detail :deep(span) {
  font-size: 12px;
  color: #888888;
  margin: 0;
  line-height: 1.25;
}

.site-feature-detail :deep(p ~ p) {
  font-size: 12px;
  color: #888888;
  font-weight: normal;
}
</style>
