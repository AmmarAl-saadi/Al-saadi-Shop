<template>
  <div style="background:#FFFFFF;min-height:100vh;padding-top:98px;">
    <div class="max-w-[1800px] mx-auto px-4 py-8">
      
      <!-- Page Header -->
      <div class="mb-8 border-b-2 border-[#0A3D91] pb-4">
        <h1 class="text-2xl font-black text-slate-900 uppercase tracking-tight">Help &amp; Support Center</h1>
        <p class="text-sm text-slate-500 mt-1">Need help with computing hardware, network configurations, or security setups? We are here to assist.</p>
      </div>

      <!-- Support Cards Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 max-w-[900px]">
        
        <!-- Card 1: Remote Support -->
        <div class="p-6 bg-slate-50 border border-slate-100 rounded-lg space-y-3">
          <div class="w-10 h-10 rounded-full bg-[#0A3D91]/10 flex items-center justify-center text-[#0A3D91]">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
          </div>
          <h3 class="font-bold text-slate-900 text-sm uppercase tracking-wide">Remote Technical Assistance</h3>
          <p class="text-xs text-slate-600 leading-relaxed">
            Have software or configuration issues? Download TeamViewer or AnyDesk, and contact our engineering desk to initiate a secure, direct remote session.
          </p>
          <a href="tel:+962782683333" class="text-xs font-bold text-[#0A3D91] hover:underline block pt-1">Call for Remote Support →</a>
        </div>

        <!-- Card 2: WhatsApp Channel -->
        <div class="p-6 bg-slate-50 border border-slate-100 rounded-lg space-y-3">
          <div class="w-10 h-10 rounded-full bg-[#0A3D91]/10 flex items-center justify-center text-[#0A3D91]">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
          </div>
          <h3 class="font-bold text-slate-900 text-sm uppercase tracking-wide">WhatsApp Quick Response</h3>
          <p class="text-xs text-slate-600 leading-relaxed">
            Message our service desk directly. Ideal for checking component stock, getting instant quotations, or requesting order delivery tracking links.
          </p>
          <a href="https://wa.me/962782683333" target="_blank" class="text-xs font-bold text-[#0A3D91] hover:underline block pt-1">Open WhatsApp Chat →</a>
        </div>

      </div>

      <!-- Support FAQs Summary -->
      <div class="max-w-[900px] bg-slate-50 p-6 border border-slate-200 rounded-lg">
        <h3 class="text-base font-black text-slate-900 uppercase tracking-tight border-b border-slate-200 pb-2 mb-4">Warranty Claim Guide</h3>
        <ol class="list-decimal pl-5 space-y-3 text-xs text-slate-600">
          <li>
            <strong class="text-slate-800">Verify Purchase Invoice:</strong> Ensure your warranty claim falls within the designated coverage window listed on your invoice.
          </li>
          <li>
            <strong class="text-slate-800">Visit Technical Lab:</strong> Bring the faulty component along with its packaging box and components to our service location in Amman.
          </li>
          <li>
            <strong class="text-slate-800">Diagnostic Inspection:</strong> Our test bench engineers will evaluate the hardware within 24 hours to confirm standard mechanical failure.
          </li>
          <li>
            <strong class="text-slate-800">Replacement Approval:</strong> Once certified, we replace or repair the component according to official local brand distributor regulations.
          </li>
        </ol>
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
    ...{meta_title: `Help Center | ${site_setting.value?.meta_title || 'Digital Creativity Tech Shop'}`}
  }));
</script>
