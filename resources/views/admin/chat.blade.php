@extends('admin.layout')

@section('breadcrumb', 'Live Support Chat')

@section('content')

@php
    $stats = [
        'total' => \App\Models\Conversation::count(),
        'pending' => \App\Models\Conversation::where('status', 'pending')->count(),
        'open' => \App\Models\Conversation::where('status', 'open')->count(),
        'resolved' => \App\Models\Conversation::where('status', 'resolved')->count(),
    ];
@endphp

<div class="mb-8 flex items-center justify-between">
    <div>
        <h2 class="text-3xl font-black text-gray-900 leading-none">Live Support Chat</h2>
        <p class="text-gray-400 font-medium mt-2">Interact and support your active site visitors in real-time.</p>
    </div>
</div>

{{-- INTERACTIVE STATS CARDS --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <div id="card-all" onclick="setFilter('all')" class="stats-card bg-white p-5 rounded-2xl border border-[#66001F] ring-2 ring-blue-100 shadow-sm hover:shadow-md transition-all cursor-pointer">
        <div id="stats-total" class="text-3xl font-black text-gray-900">{{ $stats['total'] }}</div>
        <div class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">All Chats</div>
    </div>
    <div id="card-pending" onclick="setFilter('pending')" class="stats-card bg-white p-5 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all cursor-pointer">
        <div id="stats-pending" class="text-3xl font-black text-orange-500">{{ $stats['pending'] }}</div>
        <div class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">🔴 Pending</div>
    </div>
    <div id="card-open" onclick="setFilter('open')" class="stats-card bg-white p-5 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all cursor-pointer">
        <div id="stats-open" class="text-3xl font-black text-blue-500">{{ $stats['open'] }}</div>
        <div class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">💬 Active / Open</div>
    </div>
    <div id="card-resolved" onclick="setFilter('resolved')" class="stats-card bg-white p-5 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all cursor-pointer">
        <div id="stats-resolved" class="text-3xl font-black text-green-500">{{ $stats['resolved'] }}</div>
        <div class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">✅ Resolved</div>
    </div>
</div>

{{-- MAIN CHAT INTERFACE --}}
<div class="h-[calc(100dvh-360px)] min-h-[500px] flex bg-white border border-gray-200 rounded-3xl overflow-hidden shadow-sm relative">
    
    <!-- Panel 1: Conversations List -->
    <div id="conversations-panel" class="w-full lg:w-80 border-r border-gray-100 flex flex-col bg-white transition-all duration-300">
        <div class="p-5 flex items-center justify-between">
            <h2 class="text-sm font-black uppercase tracking-wider text-gray-800">Conversations (<span id="chat-count">0</span>)</h2>
        </div>
        
        <!-- Search bar inside sidebar -->
        <div class="px-5 pb-4 border-b border-gray-50">
            <div class="relative">
                <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                <input type="text" id="chat-search" oninput="filterConversations()" placeholder="Search active chats..." class="w-full pl-9 pr-4 py-2.5 text-xs border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-200 focus:border-[#66001F] transition-all">
            </div>
        </div>
        
        <div id="conversations-list" class="flex-1 overflow-y-auto overflow-x-hidden divide-y divide-gray-50">
            <!-- Loader -->
            <div class="p-10 text-center text-gray-400">
                <div class="animate-spin h-5 w-5 border-2 border-[#66001F] border-t-transparent rounded-full mx-auto mb-2"></div>
                <p class="text-[10px] font-bold uppercase tracking-widest">Loading Chats...</p>
            </div>
        </div>
    </div>

    <!-- Panel 2: Message Thread -->
    <div id="chat-main" class="fixed inset-0 z-50 bg-white lg:relative lg:inset-auto lg:z-0 lg:flex-1 flex flex-col bg-gray-50/30 transition-transform duration-300 translate-x-full lg:translate-x-0">
        <!-- Empty State (Desktop Only) -->
        <div id="empty-state" class="flex flex-1 flex flex-col items-center justify-center text-gray-300">
            <svg class="w-16 h-16 mb-4 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg>
            <h3 class="text-sm font-black uppercase tracking-widest opacity-40">Select a conversation</h3>
            <p class="text-[10px] font-bold opacity-30 mt-1">Pick a chat to start helping customers</p>
        </div>

        <!-- Active Chat -->
        <div id="active-chat-thread" class="hidden flex-1 flex flex-col h-full overflow-hidden bg-white">
            <!-- Thread Header -->
            <div class="p-4 bg-white border-b border-gray-100 flex justify-between items-center shadow-sm">
                <div class="flex items-center gap-3">
                    <button onclick="closeChat()" class="lg:hidden p-2 -ml-2 text-gray-400 hover:text-gray-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                    </button>
                    <div id="avatar-circle" class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-[#66001F] font-black text-xs">G</div>
                    <div>
                        <h3 id="current-guest-name" class="font-black text-xs text-gray-900 uppercase">Guest Support</h3>
                        <p id="current-guest-token" class="text-[9px] text-gray-400 font-bold uppercase tracking-tighter truncate w-32"></p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button onclick="markResolved()" class="px-3.5 py-2 bg-gray-50 border border-gray-200 rounded-xl text-[10px] font-black text-gray-600 hover:bg-gray-100 hover:text-[#66001F] transition-all uppercase">
                        Resolve Chat
                    </button>
                    <button onclick="deleteConversation()" class="px-3.5 py-2 bg-red-50 border border-red-200 rounded-xl text-[10px] font-black text-red-600 hover:bg-red-100 hover:text-red-700 transition-all uppercase">
                        Delete Chat
                    </button>
                </div>
            </div>

            <!-- Messages Area -->
            <div id="messages-container" class="flex-1 overflow-y-auto p-4 lg:p-6 space-y-4 bg-gray-50/50">
                <!-- Messages will be injected here -->
            </div>

            <!-- Input Area -->
            <div class="p-4 lg:p-6 bg-white border-t border-gray-100">
                <div id="image-preview-container" class="hidden mb-3 relative inline-block">
                    <img id="image-preview" src="" class="w-20 h-20 object-cover rounded-xl border border-gray-200 shadow-sm" />
                    <button onclick="removeSelectedImage()" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1 shadow-lg hover:bg-red-600">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                    </button>
                </div>

                <form id="reply-form" onsubmit="handleReply(event)" class="flex gap-2 lg:gap-4">
                    <input type="file" id="admin-file-input" accept="image/*" class="hidden" onchange="onAdminFileChange(event)">
                    <button type="button" onclick="document.getElementById('admin-file-input').click()" class="bg-gray-50 text-gray-400 p-3 rounded-xl hover:text-[#66001F] transition-all border border-gray-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                    </button>
                    <input 
                        type="text" 
                        id="reply-input"
                        placeholder="Type your message..." 
                        class="flex-1 bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#66001F] focus:border-transparent outline-none transition-all"
                        autocomplete="off"
                    >
                    <button type="submit" class="bg-[#66001F] text-white px-4 lg:px-6 py-3 rounded-xl font-black text-[10px] lg:text-xs uppercase tracking-widest shadow-lg shadow-blue-900/20 hover:scale-105 active:scale-95 transition-all">
                        Send
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Panel 3: Details (Desktop Only) -->
    <div id="details-panel" class="w-64 border-l border-gray-100 bg-white p-6 hidden xl:block">
        <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-6">Guest Info</h4>
        <div id="guest-details" class="space-y-6 hidden">
            <div>
                <label class="text-[9px] text-gray-400 uppercase font-black tracking-tighter">Status</label>
                <div class="mt-1"><span id="detail-status" class="px-2.5 py-1 rounded-full text-[9px] font-black uppercase">Pending</span></div>
            </div>
            <div>
                <label class="text-[9px] text-gray-400 uppercase font-black tracking-tighter">Session ID</label>
                <p id="detail-token" class="text-[10px] text-gray-700 mt-1 font-bold break-all bg-gray-50 p-2.5 rounded-xl border border-gray-100"></p>
            </div>
            <div>
                <label class="text-[9px] text-gray-400 uppercase font-black tracking-tighter">First Contact</label>
                <p id="detail-date" class="text-[10px] text-gray-700 mt-1 font-bold"></p>
            </div>
        </div>
    </div>
</div>

<audio id="notification-sound" src="/assets/audio/notification.mp3" preload="auto" class="hidden"></audio>

<script>
    let currentId = null;
    let conversations = [];
    let currentFilter = 'all';
    let searchQuery = '';

    document.addEventListener('DOMContentLoaded', () => {
        initEcho();
        fetchConversations();
    });

    function initEcho() {
        console.log('🚀 --- NEW CHAT SCRIPT LOADED (VERSION 12) ---');
        
        Pusher.logToConsole = true;

        const EchoConstructor = typeof Echo !== 'undefined' ? Echo : null;
        if (!EchoConstructor) {
            console.error('❌ Echo library is not loaded!');
            return;
        }
        
        window.EchoInstance = window.AdminEcho || new EchoConstructor({
            broadcaster: 'pusher',
            key: 'b7a7fd87e57d26312010',
            cluster: 'ap2',
            forceTLS: true,
            namespace: 'App.Events'
        });

        const handleNewMessage = (e) => {
            console.log('👉 [ECHO EVENT CAUGHT]', e);
            fetchConversations(); 
            
            if (e.message && e.message.sender_type === 'guest') {
                const sound = document.getElementById('notification-sound');
                if (sound) sound.play().catch(c => {});
            }

            if (currentId == e.message.conversation_id && e.message.sender_type === 'guest') {
                appendMessage(e.message); 
            }
        };

        window.EchoInstance.channel('admin-portal')
            .listen('ChatMessageSent', handleNewMessage);
            
        setTimeout(() => {
            const pusherChannel = window.EchoInstance.connector.pusher.channels.channels['admin-portal'];
            if (pusherChannel) {
                pusherChannel.bind_global((eventName, data) => {
                    console.log('🔍 [PUSHER RAW EVENT CAUGHT]', eventName, data);
                    
                    if (eventName === 'App\\Events\\ChatMessageSent' || eventName === '.ChatMessageSent') {
                        console.log('⚡ Manually triggering message handler from Pusher raw event');
                        handleNewMessage(data);
                    }
                });
            }
        }, 2000);
    }

    async function fetchConversations() {
        try {
            const res = await fetch('/portal/chat-api/conversations');
            conversations = await res.json();
            renderConversations();
        } catch (e) {}
    }

    function filterConversations() {
        searchQuery = document.getElementById('chat-search').value.toLowerCase();
        renderConversations();
    }

    function setFilter(filter) {
        currentFilter = filter;
        
        // Highlight active card
        document.querySelectorAll('.stats-card').forEach(card => {
            card.className = 'stats-card bg-white p-5 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all cursor-pointer';
        });
        
        const activeCard = document.getElementById(`card-${filter}`);
        if (activeCard) {
            if (filter === 'all') activeCard.className = 'stats-card bg-white p-5 rounded-2xl border border-[#66001F] ring-2 ring-blue-100 shadow-sm hover:shadow-md transition-all cursor-pointer';
            if (filter === 'pending') activeCard.className = 'stats-card bg-white p-5 rounded-2xl border border-orange-400 ring-2 ring-orange-100 shadow-sm hover:shadow-md transition-all cursor-pointer';
            if (filter === 'open') activeCard.className = 'stats-card bg-white p-5 rounded-2xl border border-blue-400 ring-2 ring-blue-100 shadow-sm hover:shadow-md transition-all cursor-pointer';
            if (filter === 'resolved') activeCard.className = 'stats-card bg-white p-5 rounded-2xl border border-green-400 ring-2 ring-green-100 shadow-sm hover:shadow-md transition-all cursor-pointer';
        }
        
        renderConversations();
    }

    function renderConversations() {
        const list = document.getElementById('conversations-list');
        
        // Dynamic stats updates
        document.getElementById('stats-total').innerText = conversations.length;
        document.getElementById('stats-pending').innerText = conversations.filter(c => c.status === 'pending').length;
        document.getElementById('stats-open').innerText = conversations.filter(c => c.status === 'open').length;
        document.getElementById('stats-resolved').innerText = conversations.filter(c => c.status === 'resolved').length;

        // Filtering
        let filtered = conversations;
        if (currentFilter !== 'all') {
            filtered = filtered.filter(c => c.status === currentFilter);
        }
        if (searchQuery) {
            filtered = filtered.filter(c => 
                c.guest_token.toLowerCase().includes(searchQuery) || 
                (c.messages?.[0]?.body || '').toLowerCase().includes(searchQuery)
            );
        }

        const countBadge = document.getElementById('chat-count');
        if (countBadge) countBadge.innerText = filtered.length;
        
        if (filtered.length === 0) {
            list.innerHTML = `<div class="p-10 text-center text-gray-400 text-[10px] font-bold uppercase">No chats found</div>`;
            return;
        }

        list.innerHTML = filtered.map(chat => `
            <div onclick="selectChat(${chat.id})" class="p-4 cursor-pointer hover:bg-gray-50 transition-all ${currentId == chat.id ? 'bg-blue-50 border-r-4 border-r-[#66001F]' : ''}">
                <div class="flex justify-between items-start mb-1">
                    <span class="font-black text-[11px] text-gray-800 uppercase truncate w-3/4">Guest #${chat.guest_token.substring(0, 8)}</span>
                    <span class="text-[9px] text-gray-400 font-bold uppercase">${formatTime(chat.last_message_at)}</span>
                </div>
                <p class="text-[10px] text-gray-500 font-medium truncate">${chat.messages?.[0]?.body || 'Waiting for reply...'}</p>
                <div class="mt-2 flex justify-between items-center">
                    <span class="px-1.5 py-0.5 rounded text-[8px] font-black uppercase ${getStatusClass(chat.status)}">${chat.status}</span>
                    ${chat.messages_count > 0 ? `<span class="bg-red-500 text-white text-[8px] font-black px-1.5 py-0.5 rounded-full">${chat.messages_count}</span>` : ''}
                </div>
            </div>
        `).join('');
    }

    async function selectChat(id) {
        currentId = id;
        const chat = conversations.find(c => c.id == id);
        
        if (window.innerWidth < 1024) {
            document.getElementById('chat-main').classList.remove('translate-x-full');
        }

        document.getElementById('empty-state').style.display = 'none';
        document.getElementById('active-chat-thread').classList.remove('hidden');
        document.getElementById('guest-details')?.classList.remove('hidden');
        document.getElementById('current-guest-token').innerText = chat.guest_token;

        // Details Panel setup
        const detailStatusBadge = document.getElementById('detail-status');
        if (detailStatusBadge) {
            detailStatusBadge.innerText = chat.status;
            detailStatusBadge.className = `px-2 py-0.5 rounded text-[9px] font-black uppercase ${getStatusClass(chat.status)}`;
        }
        document.getElementById('detail-token').innerText = chat.guest_token;
        document.getElementById('detail-date').innerText = new Date(chat.created_at).toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' });

        const res = await fetch(`/api/v1/chat/messages/${id}`);
        const data = await res.json();
        const container = document.getElementById('messages-container');
        container.innerHTML = data.data.reverse().map(msg => renderMessage(msg)).join('');
        container.scrollTop = container.scrollHeight;

        await fetch(`/portal/chat-api/read/${id}`, { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } });
        chat.messages_count = 0;
        renderConversations();
    }

    async function markResolved() {
        if (!currentId) return;
        if (!confirm('Mark this active conversation as resolved?')) return;
        try {
            await fetch(`/portal/chat-api/resolve/${currentId}`, { 
                method: 'POST', 
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } 
            });
            
            const chat = conversations.find(c => c.id == currentId);
            if (chat) {
                chat.status = 'resolved';
            }
            
            const detailStatusBadge = document.getElementById('detail-status');
            if (detailStatusBadge) {
                detailStatusBadge.innerText = 'resolved';
                detailStatusBadge.className = 'px-2 py-0.5 rounded text-[9px] font-black uppercase bg-gray-100 text-gray-500';
            }
            
            renderConversations();
            alert('Conversation marked as resolved successfully.');
        } catch (err) {
            console.error('Failed to resolve conversation:', err);
        }
    }

    async function deleteConversation() {
        if (!currentId) return;
        if (!confirm('Are you sure you want to permanently delete this conversation and all of its messages? This action cannot be undone.')) return;
        
        try {
            const res = await fetch(`/portal/chat-api/delete/${currentId}`, { 
                method: 'DELETE', 
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } 
            });
            const data = await res.json();
            
            if (data.success) {
                // Clear the active chat details and thread
                currentId = null;
                document.getElementById('empty-state').style.display = 'flex';
                document.getElementById('active-chat-thread').classList.add('hidden');
                document.getElementById('guest-details')?.classList.add('hidden');
                
                // Reload conversations and update counts
                await fetchConversations();
                alert('Conversation deleted successfully.');
            } else {
                alert('Failed to delete conversation.');
            }
        } catch (err) {
            console.error('Failed to delete conversation:', err);
            alert('Failed to delete conversation.');
        }
    }

    function closeChat() {
        document.getElementById('chat-main').classList.add('translate-x-full');
    }

    function linkify(text) {
        if (!text) return '';
        const urlRegex = /(https?:\/\/[^\s]+)/g;
        const escaped = text
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
        
        return escaped.replace(urlRegex, (url) => {
            return `<a href="${url}" target="_blank" class="underline font-semibold text-blue-500 hover:text-blue-700" rel="noopener noreferrer">${url}</a>`;
        });
    }

    function renderMessage(msg) {
        if (msg.sender_type === 'system') return '';
        const isMe = msg.sender_type === 'admin';
        return `
            <div class="flex ${isMe ? 'justify-end' : 'justify-start'}" data-msg-id="${msg.id || 'temp-' + Date.now()}">
                <div class="max-w-[85%] rounded-2xl overflow-hidden shadow-sm ${isMe ? 'bg-[#66001F] text-white' : 'bg-white border border-gray-100 text-gray-800'}">
                    ${msg.image_path ? `<img src="/storage/${msg.image_path}" class="w-full h-auto max-h-64 object-cover cursor-pointer" onclick="window.open('/storage/${msg.image_path}', '_blank')">` : ''}
                    <div class="px-4 py-2.5 text-[13px] leading-relaxed">${linkify(msg.body)}</div>
                </div>
            </div>
        `;
    }

    function appendMessage(msg) {
        const container = document.getElementById('messages-container');
        if (!container) return;
        
        if (msg.id && container.querySelector(`[data-msg-id="${msg.id}"]`)) return;

        const html = renderMessage(msg);
        if (html) {
            container.insertAdjacentHTML('beforeend', html);
            scrollToBottom();
        }
    }

    function scrollToBottom() {
        const container = document.getElementById('messages-container');
        if (container) container.scrollTop = container.scrollHeight;
    }

    function formatTime(date) {
        if (!date) return '';
        return new Date(date).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    }

    function getStatusClass(status) {
        if (status === 'open') return 'bg-green-50 text-green-700';
        if (status === 'pending') return 'bg-orange-50 text-orange-700';
        return 'bg-gray-100 text-gray-500';
    }

    async function handleReply(e) {
        e.preventDefault();
        const input = document.getElementById('reply-input');
        if (!input.value.trim() && !selectedFile) return;

        const formData = new FormData();
        formData.append('conversation_id', currentId);
        if (input.value.trim()) formData.append('body', input.value.trim());
        
        const hasFile = !!selectedFile;
        if (selectedFile) formData.append('image', selectedFile);

        input.value = '';
        removeSelectedImage();
        
        if(!hasFile) {
            appendMessage({ id: 'temp-' + Date.now(), sender_type: 'admin', body: formData.get('body'), created_at: new Date().toISOString() });
        }

        try {
            const res = await fetch('/portal/chat-api/reply', { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }, body: formData });
            const savedMessage = await res.json();
            
            if (hasFile) {
                appendMessage(savedMessage);
            }
        } catch (err) {
            console.error('Failed to send reply:', err);
        }
    }

    let selectedFile = null;
    function onAdminFileChange(e) {
        const file = e.target.files[0];
        if (!file) return;
        selectedFile = file;
        const reader = new FileReader();
        reader.onload = (ex) => {
            document.getElementById('image-preview').src = ex.target.result;
            document.getElementById('image-preview-container').classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }
    function removeSelectedImage() {
        selectedFile = null;
        document.getElementById('image-preview-container').classList.add('hidden');
        document.getElementById('admin-file-input').value = '';
    }
</script>
@endsection
