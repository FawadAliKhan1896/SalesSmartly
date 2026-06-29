<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { ref, computed, watch, onMounted, nextTick } from 'vue';
import { 
    Search, 
    MoreVertical, 
    Paperclip, 
    Send, 
    Smile, 
    Image as ImageIcon,
    FileText,
    Check,
    CheckCheck,
    Clock,
    Phone,
    Video,
    Info,
    ChevronLeft,
    MessageSquare
} from 'lucide-vue-next';
import axios from 'axios';

const props = defineProps({
    initialConversations: Array,
    allContacts: Array,
    activeConv: Object,
    templates: Array,
});

const activeTab = ref('chats'); // 'chats' or 'contacts'
const showMoreMenu = ref(false);

const conversations = ref(props.initialConversations);
const activeConversation = ref(props.activeConv);
const newMessage = ref('');
const showContactInfo = ref(false);
const showTemplatesMenu = ref(false);
const messagesContainer = ref(null);
const searchQuery = ref('');

const scrollToBottom = async () => {
    await nextTick();
    if (messagesContainer.value) {
        messagesContainer.value.scrollTop = messagesContainer.value.scrollHeight;
    }
};

onMounted(() => {
    if (activeConversation.value) {
        scrollToBottom();
    }
});

watch(() => props.activeConv, (newVal) => {
    activeConversation.value = newVal;
    if (newVal) {
        scrollToBottom();
    }
}, { deep: true });

watch(() => props.initialConversations, (newVal) => {
    conversations.value = newVal;
}, { deep: true });

const selectConversation = (id) => {
    router.get(route('chat.index'), { id }, { 
        preserveState: true,
        onSuccess: () => {
            scrollToBottom();
        }
    });
};

const sendMessage = async () => {
    if (!newMessage.value.trim() || !activeConversation.value) return;
    
    const content = newMessage.value;
    newMessage.value = '';

    try {
        let conversationId = activeConversation.value.id;

        // If it's a placeholder, we might need to create the conversation first
        // or the backend sendMessage might handle it if we pass the contact_id.
        // For now, let's assume we need an ID. 
        // If the backend doesn't handle contact_id in sendMessage, we should adjust it.
        
        const response = await axios.post(route('chat.sendMessage', conversationId || 'new'), {
            content: content,
            contact_id: activeConversation.value.contact_id // Pass contact_id in case it's new
        });
        
        // Update conversation ID if it was a placeholder
        if (!activeConversation.value.id) {
            activeConversation.value.id = response.data.conversation_id;
        }

        // Use spread to ensure reactivity
        activeConversation.value.messages = [...(activeConversation.value.messages || []), response.data.message];

        scrollToBottom();
        
        // Update sidebar last message
        const convIndex = conversations.value.findIndex(c => c.id === activeConversation.value.id);
        if (convIndex !== -1) {
            conversations.value[convIndex].lastMessage = content;
            conversations.value[convIndex].time = 'Just now';
        }
    } catch (error) {
        console.error('Failed to send message:', error);
        alert('Failed to send message. Please check your connection or WhatsApp account status.');
    }
};

const handleFileUpload = (e) => {
    const file = e.target.files[0];
    if (file) {
        alert(`File selected: ${file.name}. (File upload feature coming soon)`);
    }
};

const startCall = (type) => {
    alert(`Starting ${type} call with ${activeConversation.value.contact.name}... (Feature coming soon)`);
};

const filteredItems = computed(() => {
    const items = activeTab.value === 'chats' ? conversations.value : props.allContacts;
    if (!searchQuery.value) return items;
    return items.filter(i => i.name.toLowerCase().includes(searchQuery.value.toLowerCase()));
});

const selectContact = (contactId) => {
    router.get(route('chat.index'), { contact: contactId }, { 
        preserveState: true,
        onSuccess: () => {
            scrollToBottom();
            if (window.innerWidth < 1024) activeConversation.value = true; // For mobile
        }
    });
};

const applyTemplate = (template) => {
    if (!activeConversation.value) return;
    
    let content = template.content;
    const contact = activeConversation.value.contact;
    
    // Replace variables
    content = content.replace(/{{name}}/g, contact.name || '');
    content = content.replace(/{{phone}}/g, contact.phone || '');
    content = content.replace(/{{email}}/g, contact.email || '');
    content = content.replace(/{{status}}/g, contact.status || '');
    
    newMessage.value = content;
    showTemplatesMenu.value = false;
    
    // Focus textarea
    nextTick(() => {
        const textarea = document.querySelector('textarea');
        if (textarea) textarea.focus();
    });
};

</script>

<template>
    <Head title="Conversations" />

    <AuthenticatedLayout>
        <div class="h-[calc(100vh-64px)] flex overflow-hidden bg-white">
            <!-- Conversations Sidebar -->
            <aside 
                class="w-full lg:w-80 border-r border-gray-100 flex flex-col flex-shrink-0"
                :class="{ 'hidden lg:flex': activeConversation }"
            >
                <div class="p-4 border-b border-gray-50 bg-white sticky top-0 z-10">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-bold text-gray-900">{{ activeTab === 'chats' ? 'Chats' : 'Contacts' }}</h2>
                        <div class="relative">
                            <button @click="showMoreMenu = !showMoreMenu" class="p-2 hover:bg-gray-100 rounded-full transition-colors">
                                <MoreVertical class="w-5 h-5 text-gray-500" />
                            </button>
                            <div v-if="showMoreMenu" class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-gray-100 z-50 p-1 animate-in fade-in zoom-in-95 duration-200">
                                <button @click="showMoreMenu = false; activeTab = 'chats'" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-lg flex items-center gap-2">
                                    <MessageSquare class="w-4 h-4" /> View Chats
                                </button>
                                <button @click="showMoreMenu = false; activeTab = 'contacts'" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-lg flex items-center gap-2">
                                    <Search class="w-4 h-4" /> View Contacts
                                </button>
                                <div class="border-t border-gray-50 my-1"></div>
                                <button @click="showMoreMenu = false" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-lg">
                                    Settings
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Tab Switcher -->
                    <div class="flex p-1 bg-gray-50 rounded-xl mb-4">
                        <button 
                            @click="activeTab = 'chats'"
                            :class="['flex-1 py-2 text-xs font-bold rounded-lg transition-all', activeTab === 'chats' ? 'bg-white shadow-sm text-primary' : 'text-gray-500 hover:text-gray-700']"
                        >
                            Chats
                        </button>
                        <button 
                            @click="activeTab = 'contacts'"
                            :class="['flex-1 py-2 text-xs font-bold rounded-lg transition-all', activeTab === 'contacts' ? 'bg-white shadow-sm text-primary' : 'text-gray-500 hover:text-gray-700']"
                        >
                            Contacts
                        </button>
                    </div>

                    <div class="relative group">
                        <Search class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-primary transition-colors" />
                        <input 
                            v-model="searchQuery"
                            type="text" 
                            :placeholder="activeTab === 'chats' ? 'Search chats...' : 'Search contacts...'"
                            class="w-full pl-10 pr-4 py-2 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-primary/20 transition-all outline-none"
                        >
                    </div>
                </div>

                <div class="flex-1 overflow-y-auto">
                    <div 
                        v-for="item in filteredItems" 
                        :key="item.id"
                        @click="activeTab === 'chats' ? selectConversation(item.id) : selectContact(item.id)"
                        :class="[
                            'p-4 flex items-center gap-3 cursor-pointer hover:bg-gray-50 transition-colors border-l-4',
                            (activeConversation?.id === item.id || (activeTab === 'contacts' && activeConversation?.contact_id === item.id)) ? 'bg-primary/5 border-primary' : 'border-transparent'
                        ]"
                    >
                        <div class="relative flex-shrink-0">
                            <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center text-primary font-bold">
                                {{ item.name.charAt(0) }}
                            </div>
                            <span v-if="item.online" class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-white rounded-full"></span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between mb-1">
                                <h3 class="text-sm font-semibold text-gray-900 truncate">{{ item.name }}</h3>
                                <span class="text-[10px] text-gray-400">{{ item.time }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <p class="text-xs text-gray-500 truncate">{{ item.lastMessage }}</p>
                                <span v-if="item.unread > 0" class="bg-primary text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full">
                                    {{ item.unread }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- Main Chat Area & Info Sidebar -->
            <template v-if="activeConversation">
                <section class="flex-1 flex flex-col min-w-0 bg-[#F8F9FB] relative">
                    <header class="h-16 bg-white border-b border-gray-100 flex items-center justify-between px-4 lg:px-6 sticky top-0 z-10">
                        <div class="flex items-center gap-3">
                            <button @click="activeConversation = null" class="p-2 text-gray-500 lg:hidden hover:bg-gray-100 rounded-lg">
                                <ChevronLeft class="w-6 h-6" />
                            </button>
                            <div class="relative flex-shrink-0">
                                <div class="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center text-primary font-bold text-sm">
                                    {{ activeConversation.contact.name.charAt(0) }}
                                </div>
                            </div>
                            <div class="min-w-0">
                                <h2 class="text-sm font-bold text-gray-900 truncate">{{ activeConversation.contact.name }}</h2>
                                <p class="text-[10px] text-gray-500">{{ activeConversation.contact.phone }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <button @click="showContactInfo = !showContactInfo" :class="['p-2 rounded-lg transition-all', showContactInfo ? 'text-primary bg-primary/5' : 'text-gray-400 hover:text-primary hover:bg-primary/5']">
                                <Info class="w-5 h-5" />
                            </button>
                        </div>
                    </header>

                    <!-- Messages -->
                    <div ref="messagesContainer" class="flex-1 overflow-y-auto p-4 lg:p-6 space-y-4">
                        <div 
                            v-for="msg in activeConversation.messages" 
                            :key="msg.id"
                            :class="['flex w-full', msg.direction === 'outbound' ? 'justify-end' : 'justify-start']"
                        >
                            <div :class="['max-w-[85%] md:max-w-[70%] px-4 py-2.5 shadow-sm', msg.direction === 'outbound' ? 'bg-primary text-white rounded-2xl rounded-tr-none' : 'bg-white text-gray-800 rounded-2xl rounded-tl-none border border-gray-100']">
                                <p class="text-sm leading-relaxed whitespace-pre-wrap">{{ msg.content }}</p>
                                <div class="flex items-center justify-end gap-1 mt-1">
                                    <span :class="['text-[9px]', msg.direction === 'outbound' ? 'text-white/70' : 'text-gray-400']">{{ new Date(msg.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }) }}</span>
                                    <template v-if="msg.direction === 'outbound'">
                                        <Clock v-if="msg.status === 'sent'" class="w-3 h-3 text-white/50" />
                                        <Check v-else-if="msg.status === 'delivered'" class="w-3 h-3 text-white/70" />
                                        <CheckCheck v-else-if="msg.status === 'read'" class="w-3 h-3 text-white" />
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Message Input -->
                    <footer class="p-4 bg-white border-t border-gray-100">
                        <div class="flex items-end gap-2 max-w-6xl mx-auto">
                            <div class="flex items-center gap-1 pb-1">
                                <button @click="alert('Emoji picker coming soon!')" class="p-2 text-gray-400 hover:text-primary hover:bg-primary/5 rounded-lg transition-all">
                                    <Smile class="w-6 h-6" />
                                </button>
                                <label class="p-2 text-gray-400 hover:text-primary hover:bg-primary/5 rounded-lg transition-all cursor-pointer">
                                    <Paperclip class="w-6 h-6" />
                                    <input type="file" class="hidden" @change="handleFileUpload">
                                </label>

                                <!-- Templates Trigger -->
                                <div class="relative">
                                    <button 
                                        @click="showTemplatesMenu = !showTemplatesMenu"
                                        class="p-2 text-gray-400 hover:text-primary hover:bg-primary/5 rounded-lg transition-all"
                                        title="Quick Templates"
                                    >
                                        <FileText class="w-6 h-6" />
                                    </button>
                                    
                                    <!-- Templates Dropdown -->
                                    <div v-if="showTemplatesMenu" class="absolute bottom-full left-0 mb-2 w-72 bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden z-50 animate-in fade-in slide-in-from-bottom-2 duration-200">
                                        <div class="p-3 bg-gray-50 border-b border-gray-100 flex items-center justify-between">
                                            <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Message Templates</h3>
                                            <button @click="showTemplatesMenu = false" class="text-gray-400 hover:text-gray-600">
                                                <X class="w-3 h-3" />
                                            </button>
                                        </div>
                                        <div class="max-h-64 overflow-y-auto">
                                            <button 
                                                v-for="template in templates" 
                                                :key="template.id"
                                                @click="applyTemplate(template)"
                                                class="w-full text-left p-3 hover:bg-primary/5 border-b border-gray-50 last:border-0 transition-colors group"
                                            >
                                                <div class="flex items-center justify-between mb-1">
                                                    <h4 class="text-xs font-bold text-gray-900 group-hover:text-primary transition-colors">{{ template.name }}</h4>
                                                    <span class="text-[8px] font-bold text-primary bg-primary/10 px-1.5 py-0.5 rounded uppercase">{{ template.category?.name }}</span>
                                                </div>
                                                <p class="text-[10px] text-gray-500 line-clamp-2 leading-relaxed italic">"{{ template.content }}"</p>
                                            </button>
                                            <div v-if="templates.length === 0" class="p-6 text-center text-gray-400 text-xs italic">
                                                No templates created yet.
                                            </div>
                                        </div>
                                        <div class="p-2 bg-gray-50 border-t border-gray-100">
                                            <Link href="/templates" class="block w-full py-2 text-center text-[10px] font-bold text-primary hover:bg-primary/10 rounded-lg transition-all">Manage Templates</Link>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex-1 relative">
                                <textarea 
                                    v-model="newMessage"
                                    @keydown.enter.prevent="sendMessage"
                                    placeholder="Type a message..."
                                    rows="1"
                                    class="w-full bg-gray-50 border-none rounded-2xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary/20 transition-all outline-none resize-none max-h-32"
                                ></textarea>
                            </div>

                            <button 
                                @click="sendMessage"
                                :disabled="!newMessage.trim()"
                                class="p-3 bg-primary text-white rounded-xl shadow-lg shadow-primary/20 hover:shadow-primary/30 transition-all active:scale-95 disabled:opacity-50 disabled:active:scale-100"
                            >
                                <Send class="w-5 h-5" />
                            </button>
                        </div>
                    </footer>
                </section>

                <!-- Contact Info Sidebar -->
                <transition
                    enter-active-class="transition-all duration-300 ease-in-out"
                    leave-active-class="transition-all duration-300 ease-in-out"
                    enter-from-class="translate-x-full opacity-0"
                    enter-to-class="translate-x-0 opacity-100"
                    leave-from-class="translate-x-0 opacity-100"
                    leave-to-class="translate-x-full opacity-0"
                >
                    <aside v-if="showContactInfo" class="w-80 border-l border-gray-100 bg-white flex flex-col flex-shrink-0 shadow-xl lg:shadow-none">
                        <div class="p-4 border-b border-gray-50 flex items-center justify-between h-16">
                            <h2 class="text-sm font-bold text-gray-900">Contact Details</h2>
                            <button @click="showContactInfo = false" class="p-2 hover:bg-gray-100 rounded-lg">
                                <X class="w-5 h-5" />
                            </button>
                        </div>
                        
                        <div class="flex-1 overflow-y-auto p-6 space-y-8 text-left">
                            <div class="text-center">
                                <div class="w-20 h-20 bg-primary/10 rounded-full flex items-center justify-center text-primary font-bold text-2xl mx-auto mb-4">
                                    {{ activeConversation.contact.name.charAt(0) }}
                                </div>
                                <h3 class="text-lg font-bold text-gray-900">{{ activeConversation.contact.name }}</h3>
                                <p class="text-xs text-gray-400 uppercase font-bold tracking-wider">{{ activeConversation.contact.status }}</p>
                            </div>

                            <div class="space-y-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 bg-gray-50 rounded-xl flex items-center justify-center text-gray-400 flex-shrink-0">
                                        <Phone class="w-5 h-5" />
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Phone</p>
                                        <p class="text-sm font-semibold text-gray-900 truncate">{{ activeConversation.contact.phone }}</p>
                                    </div>
                                </div>

                                <div v-if="activeConversation.contact.email" class="flex items-center gap-4">
                                    <div class="w-10 h-10 bg-gray-50 rounded-xl flex items-center justify-center text-gray-400 flex-shrink-0">
                                        <MessageSquare class="w-5 h-5" />
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Email</p>
                                        <p class="text-sm font-semibold text-gray-900 truncate">{{ activeConversation.contact.email }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-6 border-t border-gray-50">
                                <h4 class="text-xs font-bold text-gray-900 mb-4 uppercase tracking-widest">Actions</h4>
                                <div class="grid gap-2">
                                    <button class="w-full p-3 bg-gray-50 hover:bg-gray-100 rounded-xl text-xs font-bold text-gray-700 transition-all text-center">
                                        Block Contact
                                    </button>
                                    <button class="w-full p-3 bg-red-50 hover:bg-red-100 rounded-xl text-xs font-bold text-red-600 transition-all text-center">
                                        Delete Chat
                                    </button>
                                </div>
                            </div>
                        </div>
                    </aside>
                </transition>
            </template>

            <!-- No Active Chat -->
            <section v-else class="hidden lg:flex flex-1 flex-col items-center justify-center bg-gray-50 p-12 text-center">
                <div class="w-20 h-20 bg-white rounded-3xl shadow-sm border border-gray-100 flex items-center justify-center mb-6">
                    <MessageSquare class="w-10 h-10 text-primary/40" />
                </div>
                <h2 class="text-xl font-display font-bold text-gray-900 mb-2">Select a conversation</h2>
                <p class="text-sm text-gray-500 max-w-xs">Pick a contact from the sidebar to start messaging and manage your leads.</p>
            </section>
        </div>
    </AuthenticatedLayout>
</template>
