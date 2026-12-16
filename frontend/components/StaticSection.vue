<template>
  <div>
    <!-- TRUST BAR -->
    <div style="background:#FFFFFF;border-bottom:1px solid #EEEEEE;">
      <div class="max-w-[1800px] mx-auto px-4 py-3 grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x" style="border-color:#EEEEEE;">
        <template v-if="siteFeatures && siteFeatures.length > 0">
          <div
            v-for="(feature, index) in siteFeatures"
            :key="index"
            class="flex flex-row items-center justify-center text-left py-3 md:py-2 w-full"
          >
            <component
              :is="feature.url ? 'a' : 'div'"
              :href="feature.url || undefined"
              :target="feature.url && feature.url.startsWith('http') ? '_blank' : undefined"
              class="flex flex-row items-center text-left gap-3 px-12 md:px-4 w-full justify-center hover:opacity-90 transition-opacity"
            >
              <!-- Icon/Image -->
              <div class="flex-shrink-0 w-9 h-9 flex items-center justify-center overflow-hidden">
                <img
                  v-if="feature.image"
                  :src="getImageURL(feature.image)"
                  class="w-full h-full object-contain"
                  alt="Feature Icon"
                />
                <div v-else class="w-full h-full flex items-center justify-center text-[#0A3D91]">
                  <!-- Default fallback icon -->
                  <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2l2.39 4.84 5.34.78-3.87 3.77.91 5.32L10 14.27l-4.77 2.44.91-5.32L2.27 7.62l5.34-.78z"/></svg>
                </div>
              </div>
              <!-- Text details -->
              <div class="site-feature-detail" v-html="feature.detail"></div>
            </component>
          </div>
        </template>
        
        <!-- Fallback if siteFeatures is empty -->
        <template v-else>
          <div class="flex flex-row items-center justify-center text-left gap-3 px-12 md:px-4 py-3 md:py-2 w-full" style="width: 100% !important;">
            <div class="flex-shrink-0 w-9 h-9 flex items-center justify-center text-[#0A3D91]">
              <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2l2.39 4.84 5.34.78-3.87 3.77.91 5.32L10 14.27l-4.77 2.44.91-5.32L2.27 7.62l5.34-.78z"/></svg>
            </div>
            <div>
              <p class="font-medium text-[14px]" style="color:#222222;">#1 Computer Store</p>
              <p class="text-[12px]" style="color:#888888;">Best computer store in jordan</p>
            </div>
          </div>
          <div class="flex flex-row items-center justify-center text-left gap-3 px-12 md:px-4 py-3 md:py-2 w-full" style="width: 100% !important;">
            <div class="flex-shrink-0 w-9 h-9 flex items-center justify-center text-[#e6683c]">
              <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
            </div>
            <div>
              <p class="font-medium text-[14px]" style="color:#222222;">Follow Us On Instagram</p>
              <p class="text-[12px]" style="color:#888888;">Participate in our public community</p>
            </div>
          </div>
          <div class="flex flex-row items-center justify-center text-left gap-3 px-12 md:px-4 py-3 md:py-2 w-full" style="width: 100% !important;">
            <div class="flex-shrink-0 w-9 h-9 flex items-center justify-center text-[#2D2D2D]">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
            <div>
              <p class="font-medium text-[14px]" style="color:#222222;">Industry Experience</p>
              <p class="text-[12px]" style="color:#888888;">Over 19 years of IT hardware supply</p>
            </div>
          </div>
        </template>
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
