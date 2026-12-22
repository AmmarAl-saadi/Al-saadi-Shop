<template>
  <div class="h-[calc(100vh-80px)] flex bg-slate-50 overflow-hidden font-sans">
    <!-- Panel 1: Conversations List -->
    <div class="w-80 border-r border-slate-200 bg-white flex flex-col">
      <div class="p-6 border-b border-slate-100">
        <h2 class="text-xl font-bold text-slate-800">Messages</h2>
        <p class="text-xs text-slate-400 mt-1">{{ activeConversations.length }} Active Chats</p>
      </div>
      
      <div class="flex-1 overflow-y-auto no-scrollbar">
        <div 
          v-for="chat in activeConversations" 
          :key="chat.id"
          @click="selectConversation(chat)"
          :class="['p-4 border-b border-slate-50 cursor-pointer transition-all hover:bg-slate-50', selectedId === chat.id ? 'bg-blue-50 border-l-4 border-l-[#66001F]' : '']"
        >
          <div class="flex justify-between items-start mb-1">
            <span class="font-bold text-sm text-slate-700 truncate w-2/3">Guest #{{ chat.guest_token.substring(0, 8) }}</span>
            <span class="text-[10px] text-slate-400">{{ formatTime(chat.last_message_at) }}</span>
          </div>
          <p class="text-xs text-slate-500 truncate mb-2">
            {{ chat.messages?.[0]?.body || 'New conversation...' }}
          </p>
          <div class="flex justify-between items-center">
            <span :class="getStatusBadgeClass(chat.status)">{{ chat.status }}</span>
            <span v-if="chat.messages_count > 0" class="bg-red-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full">
              {{ chat.messages_count }}
            </span>
          </div>
        </div>
      </div>
    </div>

    <!-- Panel 2: Chat Thread -->
    <div class="flex-1 flex flex-col bg-white">
      <div v-if="selectedChat" class="flex-1 flex flex-col">
        <!-- Chat Header -->
        <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-white shadow-sm z-10">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-slate-200 flex items-center justify-center text-[#66001F] font-bold">
              {{ selectedChat.guest_token.substring(0, 1).toUpperCase() }}
            </div>
            <div>
              <h3 class="font-bold text-slate-800 text-sm">Guest Support Session</h3>
              <p class="text-[10px] text-slate-400 truncate w-40">{{ selectedChat.guest_token }}</p>
            </div>
          </div>
          <div class="flex items-center gap-2">
             <button 
              @click="markResolved(selectedChat.id)" 
              class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold rounded-lg transition-all border-none cursor-pointer"
             >
               Mark Resolved
             </button>
          </div>
        </div>

        <!-- Messages Area -->
        <div ref="adminScrollContainer" class="flex-1 overflow-y-auto p-6 space-y-6 bg-slate-50/50 no-scrollbar">
          <div v-for="msg in messages" :key="msg.id" :class="getMessageWrapperClass(msg)">
            <!-- System Message -->
            <div v-if="msg.sender_type === 'system'" class="w-full flex justify-center">
               <div class="bg-slate-200/50 text-slate-500 text-[10px] px-3 py-1 rounded-full uppercase tracking-wider font-semibold">
                 System: Welcome Message Sent
               </div>
            </div>

            <!-- Chat Bubble -->
            <div v-else :class="['max-w-[70%] group flex flex-col', msg.sender_type === 'guest' ? 'items-start' : 'items-end']">
              <!-- Image Attachment -->
              <div v-if="msg.image_path" class="mb-2 max-w-sm rounded-xl overflow-hidden shadow-sm">
                <img :src="apiBase + 'storage/' + msg.image_path" alt="Attachment" class="w-full h-auto object-cover max-h-64 cursor-pointer hover:opacity-90 transition-opacity" @click="openImage(apiBase + 'storage/' + msg.image_path)" />
              </div>
              
              <div v-if="msg.body" :class="['px-4 py-3 rounded-2xl text-sm shadow-sm whitespace-pre-wrap break-words', msg.sender_type === 'guest' ? 'bg-white text-slate-800 rounded-tl-none border border-slate-100' : 'bg-[#66001F] text-white rounded-tr-none']" v-html="linkify(msg.body)">
              </div>
              <span class="text-[10px] text-slate-400 mt-1 px-1">
                {{ formatDate(msg.created_at) }}
              </span>
            </div>
          </div>
        </div>

        <!-- Admin Input -->
        <div class="p-6 border-t border-slate-100 bg-white">
          <form @submit.prevent="sendReply" class="flex items-center gap-4">
            <textarea 
              v-model="replyText"
              rows="1"
              placeholder="Type your reply here..."
              class="flex-1 bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#66001F] focus:border-transparent outline-none transition-all resize-none"
              @keydown.enter.prevent="sendReply"
              :disabled="replyLoading"
            ></textarea>
            <button 
              type="submit"
              class="bg-[#66001F] hover:bg-[#0d3a7a] text-white px-6 py-3 rounded-xl font-bold text-sm transition-all shadow-lg shadow-blue-900/20 disabled:opacity-50 border-none cursor-pointer"
              :disabled="replyLoading || !replyText.trim()"
            >
              Send Reply
            </button>
          </form>
        </div>
      </div>

      <!-- Empty State -->
      <div v-else class="flex-1 flex flex-col items-center justify-center text-slate-400 bg-slate-50/30">
        <div class="w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center mb-6">
           <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
           </svg>
        </div>
        <h3 class="text-lg font-bold text-slate-800">Select a conversation</h3>
        <p class="text-sm">Pick a chat from the left to start helping customers.</p>
      </div>
    </div>

    <!-- Panel 3: Details (Right) -->
    <div v-if="selectedChat" class="w-64 border-l border-slate-200 bg-white p-6 hidden lg:block">
      <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-6">Details</h4>
      
      <div class="space-y-6">
        <div>
          <label class="text-[10px] text-slate-400 uppercase font-bold">Status</label>
          <div class="mt-2">
             <span :class="getStatusBadgeClass(selectedChat.status)" class="text-xs">{{ selectedChat.status }}</span>
          </div>
        </div>

        <div>
          <label class="text-[10px] text-slate-400 uppercase font-bold">First Seen</label>
          <p class="text-xs text-slate-700 mt-1 font-medium">{{ formatDate(selectedChat.created_at) }}</p>
        </div>

        <div>
          <label class="text-[10px] text-slate-400 uppercase font-bold">Guest Token</label>
          <p class="text-[10px] text-slate-500 mt-1 break-all bg-slate-50 p-2 rounded border border-slate-100 leading-relaxed">{{ selectedChat.guest_token }}</p>
        </div>

        <div class="pt-6 border-t border-slate-100">
           <button class="w-full py-2 bg-red-50 text-red-600 text-xs font-bold rounded-lg hover:bg-red-100 transition-colors border-none cursor-pointer">
             Block Guest
           </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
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

const activeConversations = ref([]);
const selectedChat = ref(null);
const selectedId = ref(null);
const messages = ref([]);
const replyText = ref('');
const replyLoading = ref(false);
const adminScrollContainer = ref(null);

const openImage = (url) => {
  window.open(url, '_blank');
};

definePageMeta({
  layout: 'portal',
  middleware: ['auth']
});

onMounted(() => {
  fetchConversations();
  initAdminEcho();
});

const initAdminEcho = () => {
  if (!$echo) return;

  $echo.private('admin-portal')
    .listen('ChatMessageSent', (e) => {
      // 1. Update the list preview
      updateConversationList(e);
      
      // 2. If it's the currently selected chat, push the message
      if (selectedId.value === e.message.conversation_id) {
        messages.value.push(e.message);
        scrollToBottom();
      }
    });
};

const fetchConversations = async () => {
  try {
    const res = await $fetch('/api/admin/chat/conversations');
    activeConversations.value = res;
  } catch (err) {
    console.error('Fetch error:', err);
  }
};

const selectConversation = async (chat) => {
  selectedId.value = chat.id;
  selectedChat.value = chat;
  try {
    const res = await $fetch(`/api/v1/chat/messages/${chat.id}`);
    messages.value = res.data; // Nuxt pagination data
    scrollToBottom();
  } catch (err) {
    console.error('Fetch messages error:', err);
  }
};

const sendReply = async () => {
  if (!replyText.value.trim() || replyLoading.value) return;

  const body = replyText.value;
  replyText.value = '';
  replyLoading.value = true;

  try {
    const res = await $fetch('/api/admin/chat/reply', {
      method: 'POST',
      body: { 
        conversation_id: selectedId.value,
        body: body
      }
    });
    
    // Message will come back via Echo, but we can push it locally too for speed
    if (!messages.value.some(m => m.id === res.id)) {
      messages.value.push(res);
      scrollToBottom();
    }
  } catch (err) {
    console.error('Reply error:', err);
  } finally {
    replyLoading.value = false;
  }
};

const markResolved = async (id) => {
  try {
    await $fetch(`/api/admin/chat/resolve/${id}`, { method: 'POST' });
    selectedChat.value.status = 'resolved';
    fetchConversations();
  } catch (err) {
    console.error('Resolve error:', err);
  }
};

const updateConversationList = (e) => {
  const index = activeConversations.value.findIndex(c => c.id === e.message.conversation_id);
  if (index !== -1) {
    activeConversations.value[index].last_message_at = e.message.created_at;
    activeConversations.value[index].messages = [e.message];
    if (selectedId.value !== e.message.conversation_id && e.message.sender_type === 'guest') {
       activeConversations.value[index].messages_count++;
    }
    // Move to top
    const item = activeConversations.value.splice(index, 1)[0];
    activeConversations.value.unshift(item);
  } else {
    fetchConversations();
  }
};

const getMessageWrapperClass = (msg) => {
  if (msg.sender_type === 'system') return 'flex justify-center';
  return msg.sender_type === 'guest' ? 'flex justify-start' : 'flex justify-end';
};

const getStatusBadgeClass = (status) => {
  const base = 'px-2 py-0.5 rounded-full text-[10px] font-bold uppercase';
  if (status === 'open') return `${base} bg-green-100 text-green-700`;
  if (status === 'pending') return `${base} bg-yellow-100 text-yellow-700`;
  return `${base} bg-slate-100 text-slate-500`;
};

const formatDate = (date) => {
  return new Date(date).toLocaleString([], { month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' });
};

const formatTime = (date) => {
  if (!date) return '';
  return new Date(date).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
};

const scrollToBottom = () => {
  nextTick(() => {
    if (adminScrollContainer.value) {
      adminScrollContainer.value.scrollTop = adminScrollContainer.value.scrollHeight;
    }
  });
};
</script>

<style scoped>
.no-scrollbar::-webkit-scrollbar {
  display: none;
}
.no-scrollbar {
  -ms-overflow-style: none;
  scrollbar-width: none;
}
</style>
