<template>
  <div style="background:#FFFFFF;min-height:100vh;padding-top:98px;">
    <div class="max-w-[1800px] mx-auto px-4 py-8">
      
      <!-- Page Header -->
      <div class="mb-8 border-b-2 border-[#0A3D91] pb-4">
        <h1 class="text-2xl font-black text-slate-900 uppercase tracking-tight">Terms &amp; Conditions</h1>
        <p class="text-sm text-slate-500 mt-1">Review the terms, rules, and guidelines governing our sales and installation services.</p>
      </div>

      <!-- Content -->
      <div class="max-w-[900px] text-slate-700 text-sm leading-relaxed space-y-6">
        <p class="text-xs text-slate-400 uppercase font-bold tracking-wider">Last updated: May 18, 2026</p>

        <p>
          Welcome to <strong>Al-Saadi Shop (Ammar Al-Saadi)</strong>! These terms and conditions outline the rules and regulations for the use of Ammar Al-Saadi's Website, located at <nuxt-link to="/" class="text-[#0A3D91] font-bold hover:underline">al-saadi-shop.example.com</nuxt-link>.
        </p>

        <p>
          By accessing this website and/or purchasing products or scheduling services, we assume you accept these terms and conditions in full. Do not continue to use Ammar Al-Saadi's web portal if you do not agree to take all of the terms and conditions stated on this page.
        </p>

        <h3 class="text-base font-bold text-[#0A3D91] uppercase tracking-wide">1. Custom Computer Builds &amp; Assembly</h3>
        <p>
          For custom-built gaming PCs or professional workstations assembled by our technical department:
        </p>
        <ul class="list-disc pl-5 space-y-1.5 text-xs text-slate-600">
          <li><strong>Assembly Duration:</strong> Standard custom assembly, cabling management, and OS installation require 24 to 72 hours from the time of deposit clearance.</li>
          <li><strong>Component Availability:</strong> If any requested component (e.g. specific graphics card model) is out of stock, we will offer alternative upgrades of equal or higher performance.</li>
          <li><strong>Deposits:</strong> Special order hardware requires a non-refundable assembly deposit to secure high-value parts from suppliers.</li>
        </ul>

        <h3 class="text-base font-bold text-[#0A3D91] uppercase tracking-wide">2. CCTV &amp; Security Installation Services</h3>
        <p>
          For security, camera, surveillance, and smart system integrations scheduled on your premises in Jordan:
        </p>
        <ul class="list-disc pl-5 space-y-1.5 text-xs text-slate-600">
          <li><strong>Premises Access:</strong> The client must guarantee full site access for installers during scheduled installation blocks, including necessary electrical connections.</li>
          <li><strong>Calibration &amp; App Setup:</strong> Our team will configure camera views, record settings, and install viewing applications on up to 3 mobile devices as part of standard setups.</li>
          <li><strong>Infrastructure Adjustments:</strong> Extra cabling, metal brackets, or conduits required due to unique site structures not reported in initial site audits may incur additional material fees.</li>
        </ul>

        <h3 class="text-base font-bold text-[#0A3D91] uppercase tracking-wide">3. Warranty Policy</h3>
        <p>
          All computing products, screens, and CCTV components come with official local distributor/brand warranties. Warranty terms strictly cover hardware failures under normal operational conditions. Physical damage, voltage burns/spikes, liquid entry, or unauthorized opening of casings immediately voids warranties.
        </p>

        <h3 class="text-base font-bold text-[#0A3D91] uppercase tracking-wide">4. Limitation of Liability</h3>
        <p>
          Ammar Al-Saadi, its staff, or certified installation partners shall not be held liable for any data loss, system downtime, business interruption, or collateral property alterations resulting from the physical installation of surveillance fixtures, unless directly caused by gross negligence. Customers are encouraged to back up critical data prior to any server or workstation technical maintenance.
        </p>

        <h3 class="text-base font-bold text-[#0A3D91] uppercase tracking-wide">5. Governing Law</h3>
        <p>
          These Terms &amp; Conditions are governed by and construed in accordance with the laws of the Hashemite Kingdom of Jordan. Any disputes arising out of website usage, products, or service implementations shall be subject to the exclusive jurisdiction of the courts of Amman.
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
    ...{meta_title: `Terms & Conditions | ${site_setting.value?.meta_title || 'Al-Saadi Shop'}`}
  }));
</script>
