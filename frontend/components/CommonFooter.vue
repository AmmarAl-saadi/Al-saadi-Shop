<template>
  <div>

    <!-- MAIN FOOTER  bg:#2D2D2D -->
    <footer style="background:#2D2D2D;color:#CCCCCC;">
      <div class="max-w-[1800px] mx-auto px-4 py-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">

          <!-- Col 1: Information -->
          <div>
            <h4 class="font-bold uppercase text-white mb-4" style="font-size:13px;">Information</h4>
            <ul class="space-y-2">
              <li><nuxt-link to="/about" class="text-[12px] hover:text-white transition-colors block" style="color:#CCCCCC;">About Us</nuxt-link></li>
              <li><nuxt-link to="/privacy" class="text-[12px] hover:text-white transition-colors block" style="color:#CCCCCC;">Privacy Policy</nuxt-link></li>
              <li><nuxt-link to="/terms" class="text-[12px] hover:text-white transition-colors block" style="color:#CCCCCC;">Terms &amp; Conditions</nuxt-link></li>
              <li><nuxt-link to="/refund" class="text-[12px] hover:text-white transition-colors block" style="color:#CCCCCC;">Refund Policy</nuxt-link></li>
              <li v-for="(item, i) in filteredServices" :key="i">
                <nuxt-link :to="pageLink(item)" class="text-[12px] hover:text-white transition-colors block" style="color:#CCCCCC;">{{ item.title }}</nuxt-link>
              </li>
            </ul>
          </div>

          <!-- Col 2: Customer Service -->
          <div>
            <h4 class="font-bold uppercase text-white mb-4" style="font-size:13px;">Customer Service</h4>
            <ul class="space-y-2">
              <li><nuxt-link to="/faq" class="text-[12px] hover:text-white transition-colors block" style="color:#CCCCCC;">FAQ</nuxt-link></li>
              <li><nuxt-link to="/help" class="text-[12px] hover:text-white transition-colors block" style="color:#CCCCCC;">Help</nuxt-link></li>
            </ul>
          </div>

          <!-- Col 3: My Account -->
          <div>
            <h4 class="font-bold uppercase text-white mb-4" style="font-size:13px;">My Account</h4>
            <ul class="space-y-2">
              <li><nuxt-link to="/profile/compared" class="text-[12px] hover:text-white transition-colors block" style="color:#CCCCCC;">Compare List</nuxt-link></li>
              <li><nuxt-link to="/cart" class="text-[12px] hover:text-white transition-colors block" style="color:#CCCCCC;">Cart</nuxt-link></li>
              <li><nuxt-link to="/profile/orders" class="text-[12px] hover:text-white transition-colors block" style="color:#CCCCCC;">Order History</nuxt-link></li>
              <li><nuxt-link to="/profile/wishlists" class="text-[12px] hover:text-white transition-colors block" style="color:#CCCCCC;">Wishlist</nuxt-link></li>
            </ul>
          </div>

          <!-- Col 5: Company Info -->
          <div>
            <!-- Logo -->
            <div class="mb-4 flex items-center gap-3">
              <img src="/images/ammar-logo.png" class="h-12 w-12 rounded-full object-cover border-2 border-[#FEFCEF]" alt="Al-Saadi Shop">
              <div class="flex flex-col">
                <div class="text-white font-extrabold text-lg leading-tight">Al-Saadi Shop</div>
                <div class="text-[#F5D9E0] font-semibold text-[10px] tracking-widest uppercase">Tech &amp; Security</div>
              </div>
            </div>
            <!-- Address -->
            <div class="space-y-1 text-[12px]" style="color:#FFFFFF !important;">
              <p style="color:#FFFFFF !important; line-height: 1.5;">Gardens, Wasfi Al-Tal St. <br> Building NO. 26</p>
              <div class="mt-2">
                <a href="tel:+962778265676" class="hover:text-white" style="color:#FFFFFF; font-size: 13px;">+962 77 826 5676</a>
              </div>
              <div class="mt-2">
                <a href="mailto:ammar.bzns@outlook.com" class="hover:text-white" style="color:#FFFFFF !important; font-size: 15px;">ammar.bzns@outlook.com</a>
              </div>
            </div>
          </div>

        </div>
      </div>
    </footer>

    <!-- BOTTOM BLUE BAR -->
    <div style="background:#66001F;" class="py-2 relative">
      <div class="max-w-[1800px] mx-auto px-4 flex items-center justify-between">
        <p class="text-white text-center text-[12px] flex-grow">
          Copyright &copy; {{ current_year }} {{ site_setting?.copyright_text || 'Ammar Al-Saadi For Computers' }}
        </p>
        <!-- Scroll to top -->
        <button
          @click="scrollToTop"
          class="w-7 h-7 bg-white flex items-center justify-center rounded-full flex-shrink-0 hover:opacity-90 transition-opacity"
          style="color:#66001F;"
          title="Back to top"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/></svg>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
  import {useCommonStore} from "~/store/common";
  import {storeToRefs} from "pinia";
  import {useUtils} from "../composables/useUtils";
  import {computed, ref} from "vue";

  const commonStore = useCommonStore();
  const {site_setting, setting, services, about, payment, social, current_year} = storeToRefs(commonStore);
  const {getImageURL, pageLink} = useUtils();
  const showTextLogo = ref(false);
  const handleLogoError = () => { showTextLogo.value = true; };

  const scrollToTop = () => window.scrollTo({ top: 0, behavior: 'smooth' });

  // Filter dynamic pages to eliminate duplicates with hardcoded entries
  const filteredServices = computed(() => {
    if (!services.value) return [];
    const duplicates = ['about', 'faq', 'contact', 'about us', 'contact us', 'refund policy'];
    return services.value.filter(item => {
      const title = item.title?.toLowerCase().trim() || '';
      return !duplicates.includes(title);
    });
  });

  const filteredAbout = computed(() => {
    if (!about.value) return [];
    const duplicates = ['privacy policy', 'help', 'sitemap', 'refund policy', 'about us', 'about', 'contact', 'contact us', 'faq'];
    return about.value.filter(item => {
      const title = item.title?.toLowerCase().trim() || '';
      return !duplicates.includes(title);
    });
  });
</script>
