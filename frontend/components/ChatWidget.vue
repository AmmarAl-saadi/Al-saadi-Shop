<template>
  <div class="fixed bottom-20 lg:bottom-6 right-4 lg:right-6 z-[9999] font-sans flex flex-col gap-2 items-center">
    <!-- WhatsApp Floating Button -->
    <a 
      href="https://wa.me/962782683333"
      target="_blank"
      class="w-12 h-12 rounded-full bg-[#25D366] shadow-2xl flex items-center justify-center text-white hover:scale-110 transition-all duration-300 group overflow-hidden relative border-none outline-none cursor-pointer"
      aria-label="Chat on WhatsApp"
    >
      <svg class="w-6 h-6 text-white" viewBox="0 0 448 512" fill="currentColor">
        <path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L3 480l112.5-29.5c32.9 17.5 69.6 26.8 108.4 26.8 122.4 0 222-99.6 222-222 0-59.3-25.2-115-67.1-157.1zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-66.8 17.5 17.8-65.1-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/>
      </svg>
    </a>

    <!-- Floating Button -->
    <button 
      @click="toggleChat"
      class="w-12 h-12 rounded-full bg-[#0A3D91] shadow-2xl flex items-center justify-center text-white hover:scale-110 transition-all duration-300 group overflow-hidden relative border-none outline-none cursor-pointer"
      id="chat-toggle-btn"
      aria-label="Toggle support chat"
    >
      <div v-if="!isOpen" class="flex items-center justify-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
        </svg>
      </div>
      <div v-else class="flex items-center justify-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </div>
      
      <!-- New Message Badge -->
      <span v-if="hasNewMessage" class="absolute top-0 right-0 block h-3 w-3 rounded-full ring-2 ring-white bg-red-500 animate-pulse"></span>
    </button>

    <!-- Chat Window -->
    <transition name="chat-slide">
      <div 
        v-if="isOpen" 
        class="absolute bottom-[116px] right-0 w-[380px] h-[600px] bg-white border border-slate-100 rounded-3xl shadow-2xl flex flex-col overflow-hidden transform-gpu"
      >
        <!-- Header -->
        <div class="bg-white border-b border-slate-100 p-6 flex items-center gap-4 text-slate-800">
          <div class="w-10 h-10 rounded-full bg-[#0A3D91]/5 flex items-center justify-center border border-[#0A3D91]/10 overflow-hidden">
             <img src="/favicon.png" alt="Logo" class="w-6 h-6 object-contain" />
          </div>
          <div>
            <h3 class="font-bold text-lg leading-tight text-[#0A3D91]">Al-Saadi Shop Support</h3>
            <p class="text-xs text-slate-500 flex items-center gap-1">
              <span class="w-2 h-2 rounded-full bg-green-500"></span> Online & Ready to help
            </p>
          </div>
        </div>

        <!-- Message Thread -->
        <div ref="scrollContainer" class="flex-1 overflow-y-auto p-4 space-y-4 no-scrollbar">
          <!-- Welcome Screen -->
          <div v-if="messages.length === 0" class="py-8 flex flex-col items-center justify-center text-center">
            <div class="w-20 h-20 bg-[#0A3D91]/10 rounded-full flex items-center justify-center mb-6">
               <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-[#0A3D91]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" />
               </svg>
            </div>
            <h2 class="text-2xl font-bold text-slate-800 mb-2">Hi there 👋</h2>
            <p class="text-slate-500 mb-2 px-4">How can we help you today?</p>
            <p class="text-slate-400 text-xs px-8 italic">Send us a message and our team will get right back to you.</p>
          </div>

          <!-- Messages -->
          <div v-for="msg in sortedMessages" :key="msg.id" :class="getMessageWrapperClass(msg) + ' w-full flex mb-2'">
            <!-- System Message -->
            <div v-if="msg.sender_type === 'system'" class="w-full flex justify-center my-4">
              <div class="bg-blue-50/50 border border-blue-100/50 text-blue-600 px-5 py-2 rounded-2xl text-[10px] max-w-[85%] text-center leading-relaxed font-medium">
                {{ msg.body }}
              </div>
            </div>
            
            <!-- User/Admin Bubble -->
            <div v-else :class="['max-w-[80%] min-w-[60px] rounded-2xl shadow-sm text-[13px] leading-relaxed relative group transition-all overflow-hidden', msg.sender_type === 'guest' ? 'bg-[#0A3D91] text-white rounded-tr-none ml-auto' : 'bg-slate-100 text-slate-800 rounded-tl-none mr-auto']">
              <!-- Image Attachment -->
              <div v-if="msg.image_path" class="w-full">
                <img :src="apiBase + 'storage/' + msg.image_path" alt="Attachment" class="w-full h-auto object-cover max-h-64 cursor-pointer hover:opacity-90 transition-opacity" @click="openImage(apiBase + 'storage/' + msg.image_path)" />
              </div>
              
              <div v-if="msg.body" class="px-4 py-3">
                <div class="whitespace-pre-wrap break-words" v-html="linkify(msg.body)"></div>
                <div :class="['text-[9px] mt-1.5 opacity-50 uppercase font-bold tracking-tighter', msg.sender_type === 'guest' ? 'text-white/80 text-right' : 'text-slate-400 text-left']">
                  {{ formatTime(msg.created_at) }}
                </div>
              </div>
              <div v-else class="px-4 py-2">
                <div :class="['text-[9px] opacity-50 uppercase font-bold tracking-tighter', msg.sender_type === 'guest' ? 'text-white/80 text-right' : 'text-slate-400 text-left']">
                  {{ formatTime(msg.created_at) }}
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Input Area -->
        <div class="p-6 bg-white border-t border-slate-100">
          <div v-if="imagePreview" class="mb-3 relative inline-block">
             <img :src="imagePreview" class="w-20 h-20 object-cover rounded-xl border border-slate-200" />
             <button @click="removeImage" aria-label="Remove uploaded image" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1 shadow-lg hover:bg-red-600">
               <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path></svg>
             </button>
          </div>

          <form @submit.prevent="handleSend" class="flex items-center gap-3 bg-slate-50 rounded-2xl p-1.5 border border-slate-100 focus-within:border-[#0A3D91]/30 focus-within:ring-4 focus-within:ring-[#0A3D91]/5 transition-all">
            <button type="button" @click="$refs.fileInput.click()" aria-label="Attach file or image" class="w-10 h-10 flex items-center justify-center text-slate-400 hover:text-[#0A3D91] transition-colors">
               <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
            </button>
            <input 
              ref="fileInput"
              type="file" 
              accept="image/*" 
              class="hidden" 
              @change="onFileChange"
            />
            <input 
              v-model="newMessage" 
              type="text" 
              placeholder="Type your message..." 
              class="flex-1 bg-transparent border-none focus:ring-0 text-sm px-1 py-2 text-slate-700"
              :disabled="loading"
              @paste="handlePaste"
            />
            <button 
              type="submit" 
              aria-label="Send message"
              class="w-10 h-10 bg-[#0A3D91] text-white rounded-xl flex items-center justify-center hover:scale-105 active:scale-95 transition-all shadow-lg shadow-[#0A3D91]/20 disabled:opacity-50"
              :disabled="(!newMessage.trim() && !selectedFile) || loading"
            >
              <svg v-if="!loading" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"></path>
              </svg>
              <div v-else class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>
            </button>
          </form>
          <div class="flex items-center justify-center gap-1 mt-3">
             <span class="text-[9px] text-slate-400 font-medium tracking-wider">SECURE CHAT BY AL-SAADI SHOP</span>
             <svg xmlns="http://www.w3.org/2000/svg" class="h-2.5 w-2.5 text-slate-400" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 4.925-3.467 9.49-8 10.999-4.533-1.51-8-6.074-8-10.999 0-.681.056-1.35.166-2.001zm8.341 8.56a.75.75 0 00-1.014-1.108 2.25 2.25 0 01-1.708.406 1.5 1.5 0 00-1.258 2.444A3.75 3.75 0 0010.507 13.56z" clip-rule="evenodd" />
             </svg>
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>

<script setup>
import { v4 as uuidv4 } from 'uuid';

const { $echo } = useNuxtApp();
const config = useRuntimeConfig();
const apiBase = config.public.apiBase;

const linkify = (text) => {
  if (!text) return '';
  const urlRegex = /(https?:\/\/[^\s]+)/g;
  const escaped = text
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#039;');
  
  return escaped.replace(urlRegex, (url) => {
    return `<a href="${url}" target="_blank" class="underline hover:opacity-85 font-semibold" rel="noopener noreferrer">${url}</a>`;
  });
};

const isOpen = ref(false);
const loading = ref(false);
const newMessage = ref('');
const messages = ref([]);
const guestToken = ref('');
const conversationId = ref(null);
const conversationStarted = ref(false);
const hasNewMessage = ref(false);
const scrollContainer = ref(null);
const selectedFile = ref(null);
const imagePreview = ref(null);

const onFileChange = (e) => {
  const file = e.target.files[0];
  if (!file || !file.type.startsWith('image/')) return;
  selectedFile.value = file;
  imagePreview.value = URL.createObjectURL(file);
};

const handlePaste = (e) => {
  const items = e.clipboardData || e.originalEvent?.clipboardData;
  if (!items) return;
  
  for (const item of items.items) {
    if (item.type.indexOf('image') !== -1) {
      const file = item.getAsFile();
      if (file) {
        selectedFile.value = file;
        imagePreview.value = URL.createObjectURL(file);
        e.preventDefault();
        break;
      }
    }
  }
};

const removeImage = () => {
  selectedFile.value = null;
  imagePreview.value = null;
};

const openImage = (url) => {
  window.open(url, '_blank');
};

const sortedMessages = computed(() => {
  return [...messages.value].sort((a, b) => {
    const da = new Date(a.created_at?.replace(' ', 'T') || a.created_at);
    const db = new Date(b.created_at?.replace(' ', 'T') || b.created_at);
    return da - db;
  });
});

onMounted(() => {
  // 1. Initialize Guest Token
  let token = localStorage.getItem('chat_guest_token');
  if (!token) {
    token = uuidv4();
    localStorage.setItem('chat_guest_token', token);
  }
  guestToken.value = token;

  // 2. Fetch history
  fetchHistory();

  // 3. Start Echo Listening
  initEcho();
});

const fetchHistory = async () => {
  try {
    const res = await $fetch(`${apiBase}api/v1/chat/history/${guestToken.value}`);
    if (res.conversation_id) {
      conversationId.value = res.conversation_id;
      conversationStarted.value = true;
      messages.value = res.messages;
      scrollToBottom();
    }
  } catch (err) {
    console.error('History fetch error:', err);
  }
};

const initEcho = () => {
  if (!$echo) {
    console.error('❌ Echo instance not found in ChatWidget');
    return;
  }
  
  console.log('📡 Starting Echo listener on channel:', `chat.${guestToken.value}`);
  
  $echo.channel(`chat.${guestToken.value}`)
    .listen('ChatMessageSent', (e) => {
      console.log('⚡ [GUEST ECHO EVENT]', e);
      // Don't duplicate messages sent by self
      if (e.message.sender_type !== 'guest') {
        messages.value.push(e.message);
        if (!isOpen.value) hasNewMessage.value = true;
        scrollToBottom();
      }
    });
};

const toggleChat = () => {
  isOpen.value = !isOpen.value;
  if (isOpen.value) {
    hasNewMessage.value = false;
    scrollToBottom();
  }
};

const handleSend = async () => {
  if ((!newMessage.value.trim() && !selectedFile.value) || loading.value) return;

  const bodyToSend = newMessage.value.trim();
  const fileToSend = selectedFile.value;
  const tempId = 'temp-' + Date.now();

  // Optimistic Update: Show the message immediately for better UX
  const tempMsg = {
    id: tempId,
    sender_type: 'guest',
    body: bodyToSend,
    created_at: new Date().toISOString(),
    is_temp: true
  };
  messages.value.push(tempMsg);
  
  newMessage.value = '';
  const prevPreview = imagePreview.value;
  removeImage();
  scrollToBottom();
  
  loading.value = true;

  try {
    console.log('📤 Sending message...', { body: bodyToSend, token: guestToken.value });
    
    // If first message, start conversation
    if (!conversationStarted.value) {
      const startRes = await $fetch(`${apiBase}api/v1/chat/start`, {
        method: 'POST',
        body: { guest_token: guestToken.value }
      });
      conversationId.value = startRes.conversation_id;
      conversationStarted.value = true;
      if (startRes.system_message && !messages.value.some(m => m.id === startRes.system_message.id)) {
        messages.value.push(startRes.system_message);
      }
    }

    const formData = new FormData();
    formData.append('guest_token', guestToken.value);
    if (bodyToSend) formData.append('body', bodyToSend);
    if (fileToSend) formData.append('image', fileToSend);

    const msgRes = await $fetch(`${apiBase}api/v1/chat/send`, {
      method: 'POST',
      body: formData
    });
    
    console.log('✅ Message sent successfully:', msgRes);
    
    // Replace temp message with real one
    const idx = messages.value.findIndex(m => m.id === tempId);
    if (idx !== -1) {
      messages.value[idx] = msgRes;
    } else {
      messages.value.push(msgRes);
    }
  } catch (err) {
    console.error('❌ Send failed:', err);
    // Remove the temp message if it failed
    messages.value = messages.value.filter(m => m.id !== tempId);
    // Restore the text/image so user doesn't lose it
    newMessage.value = bodyToSend;
    if (fileToSend) {
        selectedFile.value = fileToSend;
        imagePreview.value = prevPreview;
    }
    alert('Failed to send message. Please check your connection.');
  } finally {
    loading.value = false;
    scrollToBottom();
  }
};

const getMessageWrapperClass = (msg) => {
  if (msg.sender_type === 'system') return 'flex justify-center';
  return msg.sender_type === 'guest' ? 'flex justify-end' : 'flex justify-start';
};

const formatTime = (date) => {
  if (!date) return '';
  // Replace space with T to make it ISO compliant for all browsers
  const normalizedDate = typeof date === 'string' ? date.replace(' ', 'T') : date;
  const d = new Date(normalizedDate);
  if (isNaN(d.getTime())) return '';
  return d.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
};

const scrollToBottom = () => {
  nextTick(() => {
    if (scrollContainer.value) {
      scrollContainer.value.scrollTop = scrollContainer.value.scrollHeight;
    }
  });
};
</script>

<style scoped>
.chat-slide-enter-active, .chat-slide-leave-active {
  transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
}
.chat-slide-enter-from, .chat-slide-leave-to {
  opacity: 0;
  transform: translateY(20px) scale(0.95);
}

.no-scrollbar::-webkit-scrollbar {
  display: none;
}
.no-scrollbar {
  -ms-overflow-style: none;
  scrollbar-width: none;
}
</style>
