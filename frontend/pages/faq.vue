<template>
  <div style="background:#FFFFFF;min-height:100vh;padding-top:98px;">
    <div class="max-w-[1800px] mx-auto px-4 py-8">
      
      <!-- Page Header -->
      <div class="mb-8 border-b-2 border-[#0A3D91] pb-4">
        <h1 class="text-2xl font-black text-slate-900 uppercase tracking-tight">Frequently Asked Questions (FAQ)</h1>
        <p class="text-sm text-slate-500 mt-1">Find quick answers to common queries regarding shipping, warranties, custom PCs, and CCTV integrations.</p>
      </div>

      <!-- FAQ Section -->
      <div class="max-w-[900px] space-y-4">
        <div v-for="(item, index) in faqs" :key="index" class="border border-slate-100 rounded-lg overflow-hidden">
          <button 
            @click="toggle(index)" 
            class="w-full flex justify-between items-center p-4 bg-slate-50 hover:bg-slate-100 transition-colors text-left"
          >
            <span class="font-semibold text-slate-900 text-sm">{{ item.question }}</span>
            <span class="text-[#0A3D91] font-bold text-lg select-none ml-4">{{ activeIndex === index ? '−' : '+' }}</span>
          </button>
          
          <div 
            v-show="activeIndex === index" 
            class="p-4 border-t border-slate-100 text-slate-600 text-xs leading-relaxed space-y-2 bg-white"
          >
            <p>{{ item.answer }}</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup>
  import {useCommonStore} from "~/store/common";
  import {useMetaData} from "../composables/useMetaData";
  import {storeToRefs} from "pinia";
  import {ref} from "vue";

  definePageMeta({
    middleware: ['common-middleware'],
    layout: 'default',
  });

  const commonStore = useCommonStore();
  const {site_setting} = storeToRefs(commonStore);
  const {pageMeta} = useMetaData();

  useHead(pageMeta({
    ...site_setting.value,
    ...{meta_title: `FAQ | ${site_setting.value?.meta_title || 'Digital Creativity Tech Shop'}`}
  }));

  const activeIndex = ref(0);

  const toggle = (index) => {
    if (activeIndex.value === index) {
      activeIndex.value = null;
    } else {
      activeIndex.value = index;
    }
  };

  const faqs = ref([
    {
      question: "Do you offer delivery to all regions in Jordan?",
      answer: "Yes, we offer fast door-to-door delivery across all governorates in Jordan. Standard shipping to Amman usually takes 24 to 48 hours, while delivery to other areas (Irbid, Zarqa, Aqaba, etc.) takes between 2 to 3 business days."
    },
    {
      question: "Do you provide professional installation services for CCTV cameras?",
      answer: "Absolutely! We feature a highly qualified, certified installation team. When you purchase security bundles or cameras, we schedule professional visits to install wiring, set up remote app viewers, mount camera housing, and calibrate angles perfectly."
    },
    {
      question: "Can I customize a gaming PC or server build?",
      answer: "Yes, we specialize in high-end computing! You can select parts on our platform or consult directly with our experienced assembly engineers via WhatsApp or by visiting our showroom on Wasfi Al-Tal St."
    },
    {
      question: "What are your payment methods?",
      answer: "We support a range of secure payment options including: Cash on Delivery (COD), Visa/Mastercard payments at checkout or upon delivery using our mobile POS terminals, and direct Bank Wire transfers."
    },
    {
      question: "How do I claim a warranty for my purchase?",
      answer: "All hardware components and cameras feature full local distributor warranties. If a component fails within its warranty period, simply visit our Amman showroom with the original purchase invoice, and our technical support lab will handle testing and replacements."
    }
  ]);
</script>
