<template>
  <div style="background:#FFFFFF;min-height:100vh;padding-top:98px;">
    <div class="max-w-[1800px] mx-auto px-4 py-8">
      
      <!-- Page Header -->
      <div class="mb-8 border-b-2 border-[#0A3D91] pb-4">
        <h1 class="text-2xl font-black text-slate-900 uppercase tracking-tight">Refund &amp; Return Policy</h1>
        <p class="text-sm text-slate-500 mt-1">Understand the guidelines for returns, exchanges, and refund claims.</p>
      </div>

      <!-- Content -->
      <div class="max-w-[900px] text-slate-700 text-sm leading-relaxed space-y-6">
        <p class="text-xs text-slate-400 uppercase font-bold tracking-wider">Last updated: May 18, 2026</p>

        <p>
          At <strong>Digital Creativity Tech Shop (DC Tech)</strong>, customer satisfaction is our top priority. We want you to be fully satisfied with your computer hardware and security installations. If you are not entirely pleased with a purchase, we are here to assist you through our straightforward Refund and Return Policy.
        </p>

        <h3 class="text-base font-bold text-[#0A3D91] uppercase tracking-wide">1. Return &amp; Exchange Window</h3>
        <p>
          You have up to <strong>7 calendar days</strong> from the date of delivery or store purchase to request a return or product exchange for eligible retail hardware.
        </p>

        <h3 class="text-base font-bold text-[#0A3D91] uppercase tracking-wide">2. Return Eligibility Requirements</h3>
        <p>
          To qualify for a refund or product exchange, items must be in brand-new, resaleable condition:
        </p>
        <ul class="list-disc pl-5 space-y-1.5 text-xs text-slate-600">
          <li>The product must be completely sealed, unopened, and in its original retail box.</li>
          <li>All original accessories, manuals, warranty booklets, and promotional materials must be intact.</li>
          <li>You must provide the original purchase invoice or order receipt.</li>
        </ul>

        <h3 class="text-base font-bold text-[#0A3D91] uppercase tracking-wide">3. Return Exclusions</h3>
        <p>
          The following products are strictly non-returnable and non-refundable unless they possess a verified manufacturing defect:
        </p>
        <ul class="list-disc pl-5 space-y-1.5 text-xs text-slate-600">
          <li><strong>Custom-Assembled Gaming or Workstation PCs:</strong> Once we assemble, cable manage, and load systems, components cannot be returned as retail stock.</li>
          <li><strong>Software Licenses:</strong> Digital keys, operating system codes, and activated software suites.</li>
          <li><strong>Surveillance &amp; Cables:</strong> Cut copper/fiber wires or surveillance components that have been physically screwed or installed on premises.</li>
        </ul>

        <h3 class="text-base font-bold text-[#0A3D91] uppercase tracking-wide">4. Technical Inspection Process</h3>
        <p>
          Before a refund or exchange is authorized, returned hardware is routed through our technical service lab at the Wasfi Al-Tal store. Our certified service engineers will perform a diagnostic test (taking 24 to 48 hours) to verify:
        </p>
        <ul class="list-disc pl-5 space-y-1.5 text-xs text-slate-600">
          <li>Component serial numbers match original billing receipts.</li>
          <li>Zero physical damage, static burnouts, or over-clocking burns are present on processors, motherboards, or graphics cards.</li>
        </ul>

        <h3 class="text-base font-bold text-[#0A3D91] uppercase tracking-wide">5. Refund Methods</h3>
        <p>
          Upon verification and approval of returned goods, refunds are processed as follows:
        </p>
        <ul class="list-disc pl-5 space-y-1.5 text-xs text-slate-600">
          <li><strong>Cash Purchases:</strong> Refunded immediately in Cash at our physical Amman showroom.</li>
          <li><strong>Credit/Debit Card Purchases:</strong> Refunded directly to your bank card. Card reversals typically take 5-10 business days depending on banking operators.</li>
          <li><strong>Store Credit Vouchers:</strong> Optional instant store vouchers valid for 1 year, usable for any hardware purchase.</li>
        </ul>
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
    ...{meta_title: `Refund Policy | ${site_setting.value?.meta_title || 'Digital Creativity Tech Shop'}`}
  }));
</script>
