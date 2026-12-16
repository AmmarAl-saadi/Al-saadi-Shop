<template>
  <div style="background:#FFFFFF;min-height:100vh;padding-top:98px;">
    <div class="max-w-[1800px] mx-auto px-4 py-8">
      
      <!-- Page Header -->
      <div class="mb-8 border-b-2 border-[#0A3D91] pb-4">
        <h1 class="text-2xl font-black text-slate-900 uppercase tracking-tight">Privacy Policy</h1>
        <p class="text-sm text-slate-500 mt-1">Learn how we collect, use, protect, and manage your personal data.</p>
      </div>

      <!-- Content -->
      <div class="max-w-[900px] text-slate-700 text-sm leading-relaxed space-y-6">
        <p class="text-xs text-slate-400 uppercase font-bold tracking-wider">Last updated: May 18, 2026</p>

        <p>
          At <strong>Al-Saadi Shop (Ammar Al-Saadi)</strong>, accessible from <nuxt-link to="/" class="text-[#0A3D91] font-bold hover:underline">al-saadi-shop.example.com</nuxt-link>, one of our main priorities is the privacy of our visitors. This Privacy Policy document contains types of information that is collected and recorded by Ammar Al-Saadi and how we use it.
        </p>

        <h3 class="text-base font-bold text-[#0A3D91] uppercase tracking-wide">1. Information We Collect</h3>
        <p>
          If you register an account or place an order with us, we may ask you for personal information, including but not limited to:
        </p>
        <ul class="list-disc pl-5 space-y-1.5 text-xs text-slate-600">
          <li><strong>Personal details:</strong> Your full name, telephone/mobile number, and email address.</li>
          <li><strong>Order Details:</strong> Shipping address, billing address, and details of hardware/security components purchased.</li>
          <li><strong>Surveillance Installations:</strong> If you purchase installation packages, site maps or layout parameters provided by you for installation plans are kept strictly confidential.</li>
        </ul>

        <h3 class="text-base font-bold text-[#0A3D91] uppercase tracking-wide">2. How We Use Your Information</h3>
        <p>
          We use the information we collect in various ways, including to:
        </p>
        <ul class="list-disc pl-5 space-y-1.5 text-xs text-slate-600">
          <li>Process, fulfill, and ship your computer hardware orders.</li>
          <li>Schedule professional CCTV/Security technicians to install requested security architectures.</li>
          <li>Understand and analyze how you use our web portal to improve storefront speeds and layouts.</li>
          <li>Communicate with you for customer support, order updates, and quotation summaries.</li>
          <li>Send security advisory emails or new product offerings (you can opt out at any time).</li>
        </ul>

        <h3 class="text-base font-bold text-[#0A3D91] uppercase tracking-wide">3. Cookies and Session Caches</h3>
        <p>
          Ammar Al-Saadi utilizes basic "Cookies" to cache session configurations, shopping cart holdings, and active user logins. These standard cookies are used to enhance the user experience by remembering items you've added to your cart or compare list between pages, and saving you from retyping details.
        </p>

        <h3 class="text-base font-bold text-[#0A3D91] uppercase tracking-wide">4. Sharing and Third-Party Policies</h3>
        <p>
          We do not sell, rent, or trade your personal data to anyone. Information is only shared with essential, secure business handlers including:
        </p>
        <ul class="list-disc pl-5 space-y-1.5 text-xs text-slate-600">
          <li><strong>Delivery Partners:</strong> Courier and shipping logistics services to deliver packages to your doorstep in Jordan.</li>
          <li><strong>Payment Processors:</strong> Gateways utilized for online credit card operations (all transaction data is encrypted securely).</li>
          <li><strong>Technical Teams:</strong> Certified security installers tasked with CCTV setups.</li>
        </ul>

        <h3 class="text-base font-bold text-[#0A3D91] uppercase tracking-wide">5. Security of Data</h3>
        <p>
          The security of your personal data is paramount. Our storefront and checkout portals use industrial-grade SSL (Secure Sockets Layer) encryption. While no method of digital transmission or storage is 100% secure, we follow rigorous protocol standards to guarantee protection for your personal records.
        </p>

        <h3 class="text-base font-bold text-[#0A3D91] uppercase tracking-wide">6. Contact Information</h3>
        <p>
          If you have any questions or require more information about our Privacy Policy, do not hesitate to contact us at <a href="mailto:ammar.bzns@outlook.com" class="text-[#0A3D91] font-bold hover:underline">ammar.bzns@outlook.com</a> or call our customer service hotline at <a href="https://wa.me/962782683333" target="_blank" class="lg:hidden text-[#0A3D91] font-bold hover:underline">+962 7 8268 3333</a><a href="tel:+962782683333" class="hidden lg:inline text-[#0A3D91] font-bold hover:underline">+962 7 8268 3333</a>.
        </p>
      </div>

    </div>
  </div>
</template>

<script setup>
  import {useCommonStore} from "~/store/common";
  import {useMetaData} from "../composables/useMetaData";
  import {storeToRefs} from "pinia";

  definePageMeta({
    middleware: ['common-middleware'],
    layout: 'default',
  });

  const commonStore = useCommonStore();
  const {site_setting} = storeToRefs(commonStore);
  const {pageMeta} = useMetaData();

  useHead(pageMeta({
    ...site_setting.value,
    ...{meta_title: `Privacy Policy | ${site_setting.value?.meta_title || 'Al-Saadi Shop'}`}
  }));
</script>
