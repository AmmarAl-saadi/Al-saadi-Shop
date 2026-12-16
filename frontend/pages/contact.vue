<template>
  <div style="background:#FFFFFF;min-height:100vh;padding-top:98px;">
    <div class="max-w-[1800px] mx-auto px-4 py-8">
      
      <!-- Page Header -->
      <div class="mb-8 border-b-2 border-[#0A3D91] pb-4">
        <h1 class="text-2xl font-black text-slate-900 uppercase tracking-tight">Contact Us</h1>
        <p class="text-sm text-slate-500 mt-1">Get in touch with Jordan's leading tech and security experts.</p>
      </div>

      <!-- Contact Grid -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left 2 Cols: Form -->
        <div class="lg:col-span-2 space-y-6">
          <div class="bg-slate-50 p-6 border border-slate-100 rounded-lg">
            <h3 class="text-lg font-bold text-slate-900 mb-4 border-l-4 border-[#0A3D91] pl-3">Send Us a Message</h3>
            
            <form @submit.prevent="handleSubmit" class="space-y-4">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Your Name</label>
                  <input v-model="form.name" type="text" required class="w-full px-3 py-2 border border-slate-200 rounded focus:outline-none focus:border-[#0A3D91] text-sm" placeholder="John Doe">
                </div>
                <div>
                  <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Email Address</label>
                  <input v-model="form.email" type="email" required class="w-full px-3 py-2 border border-slate-200 rounded focus:outline-none focus:border-[#0A3D91] text-sm" placeholder="john@example.com">
                </div>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Phone Number</label>
                  <input v-model="form.phone" type="tel" required class="w-full px-3 py-2 border border-slate-200 rounded focus:outline-none focus:border-[#0A3D91] text-sm" placeholder="+962 7 XXXX XXXX">
                </div>
                <div>
                  <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Subject</label>
                  <select v-model="form.subject" class="w-full px-3 py-2 border border-slate-200 rounded focus:outline-none focus:border-[#0A3D91] text-sm bg-white">
                    <option value="General Inquiry">General Inquiry</option>
                    <option value="CCTV & Security Consultation">CCTV &amp; Security Consultation</option>
                    <option value="Custom PC Assembly">Custom PC Assembly</option>
                    <option value="Bulk Order/Corporate Quotation">Bulk Order / Corporate Quotation</option>
                    <option value="Technical Support">Technical Support</option>
                  </select>
                </div>
              </div>

              <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Your Message</label>
                <textarea v-model="form.message" rows="5" required class="w-full px-3 py-2 border border-slate-200 rounded focus:outline-none focus:border-[#0A3D91] text-sm" placeholder="How can our technical specialists assist you today?"></textarea>
              </div>

              <button type="submit" :disabled="sending" class="px-6 py-2.5 bg-[#0A3D91] hover:bg-[#0A3D91]/95 disabled:bg-slate-400 text-white font-bold text-xs uppercase tracking-wider rounded transition-colors">
                {{ sending ? 'Sending...' : 'Send Message' }}
              </button>

              <div v-if="success" class="mt-4 p-3 bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold rounded">
                Your message has been received! Our support specialists will get back to you shortly.
              </div>
            </form>
          </div>
        </div>

        <!-- Right Col: Showroom Info -->
        <div class="space-y-6">
          <div class="bg-slate-50 p-6 border border-slate-200 rounded-lg space-y-4">
            <h3 class="text-base font-black text-slate-900 uppercase tracking-tight border-b border-slate-200 pb-2">Showroom Location</h3>
            <div class="text-xs space-y-3 text-slate-600">
              <p class="flex gap-2">
                <strong class="text-slate-800 flex-shrink-0">Address:</strong>
                <span>Wasfi Al-Tal St. (Gardens), Building No. 26, Amman, Jordan</span>
              </p>
              <p class="flex gap-2">
                <strong class="text-slate-800 flex-shrink-0">Hotline:</strong>
                <a href="https://wa.me/962782683333" target="_blank" class="lg:hidden text-[#0A3D91] hover:underline font-bold">+962 7 8268 3333</a>
                <a href="tel:+962782683333" class="hidden lg:inline text-[#0A3D91] hover:underline font-bold">+962 7 8268 3333</a>
              </p>
              <p class="flex gap-2">
                <strong class="text-slate-800 flex-shrink-0">Email:</strong>
                <a href="mailto:ammar.bzns@outlook.com" class="text-[#0A3D91] hover:underline">ammar.bzns@outlook.com</a>
              </p>
            </div>
          </div>

          <div class="bg-slate-50 p-6 border border-slate-200 rounded-lg space-y-4">
            <h3 class="text-base font-black text-slate-900 uppercase tracking-tight border-b border-slate-200 pb-2">Operating Hours</h3>
            <div class="text-xs space-y-2 text-slate-600">
              <div class="flex justify-between">
                <span>Saturday – Thursday:</span>
                <span class="font-semibold text-slate-800">10:00 AM – 8:00 PM</span>
              </div>
              <div class="flex justify-between border-t border-slate-100 pt-2">
                <span>Friday:</span>
                <span class="font-semibold text-red-500">Closed</span>
              </div>
            </div>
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
    ...{meta_title: `Contact Us | ${site_setting.value?.meta_title || 'Al-Saadi Shop'}`}
  }));

  const form = ref({
    name: '',
    email: '',
    phone: '',
    subject: 'General Inquiry',
    message: ''
  });

  const sending = ref(false);
  const success = ref(false);

  const handleSubmit = async () => {
    sending.value = true;
    // Simulate API call for form submission
    setTimeout(() => {
      sending.value = false;
      success.value = true;
      form.value = {
        name: '',
        email: '',
        phone: '',
        subject: 'General Inquiry',
        message: ''
      };
      setTimeout(() => {
        success.value = false;
      }, 5000);
    }, 1000);
  };
</script>
