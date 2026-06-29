<script setup>
import { ref, computed, watch } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';
import { 
    LayoutDashboard, 
    MessageSquare, 
    Users, 
    FileText, 
    BarChart3, 
    Settings, 
    LogOut, 
    Menu, 
    X,
    Bell,
    Search,
    ChevronDown,
    CheckCircle2,
    User as UserIcon,
    Settings as SettingsIcon,
    Users as UsersIcon
} from 'lucide-vue-next';
const debounce = (fn, delay) => {
    let timeoutId;
    return (...args) => {
        clearTimeout(timeoutId);
        timeoutId = setTimeout(() => fn(...args), delay);
    };
};

const page = usePage();
const user = computed(() => page.props.auth?.user || {});

const isSidebarOpen = ref(false);
const isUserMenuOpen = ref(false);
const isNotificationOpen = ref(false);
const searchQuery = ref('');

const navigation = computed(() => {
    const base = [
        { name: 'Dashboard', href: route('dashboard'), icon: LayoutDashboard },
        { name: 'Conversations', href: route('chat.index'), icon: MessageSquare },
        { name: 'Contacts', href: route('contacts.index'), icon: Users },
        { name: 'Templates', href: route('templates.index'), icon: FileText },
    ];

    if (user.value.role?.slug !== 'sales_agent') {
        base.push({ name: 'Analytics', href: route('analytics.index'), icon: BarChart3 });
    }

    return base;
});

const adminNavigation = computed(() => {
    if (user.value.role?.slug === 'sales_agent') return [];
    
    return [
        { name: 'Settings', href: route('settings.index'), icon: Settings },
        { name: 'Team', href: route('users.index'), icon: UsersIcon },
    ];
});

const handleSearch = debounce(() => {
    if (!searchQuery.value) return;
    router.get(route('contacts.index'), { search: searchQuery.value });
}, 500);

const unreadCount = computed(() => user.value.unread_notifications_count || 0);
const notificationList = computed(() => user.value.notifications || []);

const markAllAsRead = () => {
    router.post(route('notifications.markAllRead'), {}, {
        preserveScroll: true,
        onSuccess: () => {
            isNotificationOpen.value = false;
        }
    });
};
</script>

<template>
    <div v-if="user.id" class="min-h-screen bg-gray-50 flex">
        <!-- Mobile Sidebar Backdrop -->
        <div 
            v-if="isSidebarOpen" 
            @click="isSidebarOpen = false"
            class="fixed inset-0 z-40 bg-black/50 lg:hidden"
        ></div>

        <!-- Sidebar -->
        <aside 
            :class="[
                'fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-gray-200 transition-transform duration-300 transform lg:translate-x-0 lg:static lg:inset-0',
                isSidebarOpen ? 'translate-x-0' : '-translate-x-full'
            ]"
        >
            <div class="h-full flex flex-col">
                <div class="h-16 flex items-center px-6 border-b border-gray-100">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-white rounded-lg flex items-center justify-center overflow-hidden border border-gray-100">
                            <img src="/logo-icon.png" class="w-full h-full object-contain" alt="SaleSmartly Logo">
                        </div>
                        <span class="font-display font-bold text-lg text-gray-900">SaleSmartly</span>
                    </div>
                </div>

                <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
                    <Link 
                        v-for="item in navigation" 
                        :key="item.name"
                        :href="item.href"
                        :class="[
                            'flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors',
                            $page.url.startsWith(item.href) 
                                ? 'bg-primary/10 text-primary' 
                                : 'text-gray-600 hover:bg-gray-100'
                        ]"
                    >
                        <component :is="item.icon" class="w-5 h-5" />
                        {{ item.name }}
                    </Link>

                    <div v-if="adminNavigation.length > 0" class="pt-6">
                        <div class="px-3 mb-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                            Administration
                        </div>
                        <Link 
                            v-for="item in adminNavigation" 
                            :key="item.name"
                            :href="item.href"
                            :class="[
                                'flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors',
                                $page.url.startsWith(item.href) 
                                    ? 'bg-primary/10 text-primary' 
                                    : 'text-gray-600 hover:bg-gray-100'
                            ]"
                        >
                            <component :is="item.icon" class="w-5 h-5" />
                            {{ item.name }}
                        </Link>
                    </div>
                </nav>

                <div class="p-4 border-t border-gray-100">
                    <Link 
                        method="post" 
                        :href="route('logout')" 
                        as="button"
                        class="flex w-full items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium text-red-600 hover:bg-red-50 transition-colors"
                    >
                        <LogOut class="w-5 h-5" />
                        Sign Out
                    </Link>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Header -->
            <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-4 lg:px-8 sticky top-0 z-30">
                <div class="flex items-center gap-4">
                    <button @click="isSidebarOpen = true" class="p-2 text-gray-500 lg:hidden hover:bg-gray-100 rounded-lg">
                        <Menu class="w-6 h-6" />
                    </button>
                    
                    <div class="hidden md:flex items-center relative group">
                        <Search class="w-4 h-4 absolute left-3 text-gray-400 group-focus-within:text-primary transition-colors" />
                        <input 
                            v-model="searchQuery"
                            @input="handleSearch"
                            type="text" 
                            placeholder="Search contacts..."
                            class="pl-10 pr-4 py-2 bg-gray-50 border-none rounded-full text-sm w-64 focus:ring-2 focus:ring-primary/20 transition-all outline-none"
                        >
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <!-- Notifications -->
                    <div class="relative">
                        <button 
                            @click="isNotificationOpen = !isNotificationOpen"
                            class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-xl relative transition-all group active:scale-95"
                        >
                            <Bell class="w-5 h-5 transition-transform group-hover:rotate-12" />
                            <span v-if="unreadCount > 0" class="absolute top-1.5 right-1.5 w-4 h-4 bg-red-500 text-white text-[9px] font-bold flex items-center justify-center rounded-full border-2 border-white shadow-sm ring-1 ring-red-500/20">
                                {{ unreadCount }}
                            </span>
                        </button>

                        <div v-if="isNotificationOpen" @click="isNotificationOpen = false" class="fixed inset-0 z-10"></div>
                        
                        <div v-if="isNotificationOpen" class="absolute right-0 mt-2 w-80 bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden z-20">
                            <div class="p-4 bg-gray-50 border-b border-gray-100 flex items-center justify-between">
                                <h3 class="font-bold text-gray-900 text-sm">Notifications</h3>
                                <button @click="markAllAsRead" class="text-[10px] font-bold text-primary hover:underline uppercase">Mark all as read</button>
                            </div>
                            <div class="max-h-96 overflow-y-auto">
                                <div v-for="notif in notificationList" :key="notif.id" class="p-4 border-b border-gray-50 hover:bg-gray-50 transition-colors cursor-pointer bg-primary/5">
                                    <h4 class="text-xs font-bold text-gray-900 mb-0.5">{{ notif.data.title || 'New Notification' }}</h4>
                                    <p class="text-[11px] text-gray-500 line-clamp-2 mb-1">{{ notif.data.message }}</p>
                                    <span class="text-[9px] text-gray-400 font-medium">{{ new Date(notif.created_at).toLocaleString() }}</span>
                                </div>
                                <div v-if="notificationList.length === 0" class="p-8 text-center text-gray-400 text-xs italic">
                                    No new notifications.
                                </div>
                            </div>
                            <div class="p-3 text-center border-t border-gray-100">
                                <button class="text-xs font-bold text-primary hover:underline">View All Notifications</button>
                            </div>
                        </div>
                    </div>

                    <div class="h-8 w-[1px] bg-gray-200 mx-2"></div>

                    <div class="relative">
                        <button 
                            @click="isUserMenuOpen = !isUserMenuOpen"
                            class="flex items-center gap-3 p-1 rounded-full hover:bg-gray-100 transition-colors"
                        >
                            <div class="w-8 h-8 bg-primary/20 rounded-full flex items-center justify-center text-primary font-semibold text-xs">
                                {{ user.name?.charAt(0) }}
                            </div>
                            <div class="hidden sm:block text-left">
                                <p class="text-sm font-medium text-gray-900 leading-tight">{{ user.name }}</p>
                                <p class="text-xs text-gray-500 leading-tight">{{ user.role?.name || 'Agent' }}</p>
                            </div>
                            <ChevronDown class="w-4 h-4 text-gray-400 hidden sm:block" />
                        </button>

                        <div v-if="isUserMenuOpen" @click="isUserMenuOpen = false" class="fixed inset-0 z-10"></div>

                        <div v-if="isUserMenuOpen" class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-1 z-20">
                            <Link href="/profile" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Your Profile</Link>
                            <Link v-if="user.role?.slug !== 'sales_agent'" href="/settings" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Settings</Link>
                            <div class="border-t border-gray-100 my-1"></div>
                            <Link method="post" :href="route('logout')" as="button" class="flex w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50">Sign out</Link>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto relative">
                <slot />

                <!-- Flash Message Toast (SweetAlert style) -->
                <Transition
                    enter-active-class="transform ease-out duration-300 transition"
                    enter-from-class="translate-y-[-20px] opacity-0 sm:translate-y-0 sm:translate-x-4"
                    enter-to-class="translate-y-0 opacity-100 sm:translate-x-0"
                    leave-active-class="transition ease-in duration-200"
                    leave-from-class="opacity-100"
                    leave-to-class="opacity-0"
                >
                    <div v-if="$page.props.flash.success" class="fixed top-20 right-8 z-[60] max-w-sm w-full bg-white rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.1)] border border-green-50 p-4 flex items-center gap-4 animate-in slide-in-from-right-4">
                        <div class="w-12 h-12 bg-green-50 rounded-2xl flex items-center justify-center text-green-500 shrink-0">
                            <CheckCircle2 class="w-7 h-7" />
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-bold text-gray-900">Success!</p>
                            <p class="text-[11px] text-gray-500 leading-relaxed">{{ $page.props.flash.success }}</p>
                        </div>
                        <button @click="$page.props.flash.success = null" class="p-1 hover:bg-gray-50 rounded-lg transition-colors">
                            <X class="w-4 h-4 text-gray-400" />
                        </button>
                    </div>
                </Transition>
            </main>
        </div>
    </div>
</template>
