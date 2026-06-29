<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { 
    Settings, 
    Bell, 
    Shield, 
    Database, 
    Smartphone,
    MessageSquare,
    Users,
    ChevronRight,
    Globe,
    Lock,
    Webhook,
    Plus,
    X,
    Trash2,
    RefreshCw
} from 'lucide-vue-next';

const props = defineProps({
    accounts: Array,
    settings: Object,
});

const isAccountModalOpen = ref(false);
const isGeneralModalOpen = ref(false);
const isSecurityModalOpen = ref(false);
const isNotificationModalOpen = ref(false);
const isWebhookModalOpen = ref(false);

const accountForm = useForm({
    name: '',
    provider: 'official',
    credentials: {
        api_key: '',
        phone_number_id: '',
        waba_id: '',
    }
});

const settingsForm = useForm({
    settings: {
        app_name: props.settings.app_name || 'SaleSmartly',
        timezone: props.settings.timezone || 'UTC',
        maintenance_mode: props.settings.maintenance_mode || 'off',
        notify_email: props.settings.notify_email || 'on',
        notify_whatsapp: props.settings.notify_whatsapp || 'on',
        notify_browser: props.settings.notify_browser || 'on',
        webhook_url: props.settings.webhook_url || '',
    }
});

const securityForm = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const menuItems = [
    { name: 'Team Management', description: 'Manage sales agents and access roles.', icon: Users, href: route('users.index') },
    { name: 'WhatsApp Accounts', description: 'Connect and manage WhatsApp Business APIs.', icon: MessageSquare, action: () => isAccountModalOpen.value = true },
    { name: 'General Settings', description: 'Update platform name and global preferences.', icon: Settings, action: () => isGeneralModalOpen.value = true },
    { name: 'Security', description: 'Update your password and security keys.', icon: Shield, action: () => isSecurityModalOpen.value = true },
    { name: 'Notifications', description: 'Configure email and desktop alerts.', icon: Bell, action: () => isNotificationModalOpen.value = true },
    { name: 'Webhooks', description: 'Manage outgoing webhook integration.', icon: Webhook, action: () => isWebhookModalOpen.value = true },
];

const submitAccount = () => {
    accountForm.post(route('accounts.store'), {
        onSuccess: () => {
            isAccountModalOpen.value = false;
            accountForm.reset();
        }
    });
};

const submitSettings = () => {
    settingsForm.post(route('settings.update'), {
        onSuccess: () => {
            isGeneralModalOpen.value = false;
            isNotificationModalOpen.value = false;
            isWebhookModalOpen.value = false;
        }
    });
};

const submitSecurity = () => {
    securityForm.put(route('password.update'), {
        onSuccess: () => {
            isSecurityModalOpen.value = false;
            securityForm.reset();
        }
    });
};

const deleteAccount = (id) => {
    if (confirm('Are you sure you want to remove this account?')) {
        router.delete(route('accounts.destroy', id));
    }
};

</script>

<template>
    <Head title="Settings" />

    <AuthenticatedLayout>
        <div class="p-6 lg:p-8">
            <h1 class="text-2xl font-display font-bold text-gray-900 mb-8">Platform Settings</h1>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left: Quick Links -->
                <div class="lg:col-span-2 space-y-4">
                    <component 
                        :is="item.href ? Link : 'button'"
                        v-for="item in menuItems" 
                        :key="item.name"
                        :href="item.href"
                        @click="item.action ? item.action() : null"
                        class="w-full bg-white p-5 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md hover:border-primary/20 transition-all flex items-center justify-between group text-left"
                    >
                        <div class="flex items-center gap-4">
                            <div class="p-3 bg-primary/5 rounded-xl text-primary group-hover:bg-primary group-hover:text-white transition-colors">
                                <component :is="item.icon" class="w-6 h-6" />
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900">{{ item.name }}</h3>
                                <p class="text-xs text-gray-500">{{ item.description }}</p>
                            </div>
                        </div>
                        <ChevronRight class="w-5 h-5 text-gray-300 group-hover:text-primary transition-colors" />
                    </component>
                </div>

                <!-- Right: Active Accounts -->
                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm">
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="font-bold text-gray-900">Active Accounts</h2>
                            <span class="text-[10px] font-bold text-primary uppercase bg-primary/10 px-2 py-0.5 rounded-full">
                                {{ accounts.length }} Connected
                            </span>
                        </div>
                        
                        <div class="space-y-4">
                            <div v-for="account in accounts" :key="account.id" class="flex items-center justify-between p-3 bg-gray-50 rounded-xl group/item">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center text-white">
                                        <Smartphone class="w-4 h-4" />
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-gray-900 truncate">{{ account.name }}</p>
                                        <p class="text-[10px] text-gray-500 capitalize">{{ account.provider }} API</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button @click="deleteAccount(account.id)" class="opacity-0 group-hover/item:opacity-100 p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all">
                                        <Trash2 class="w-4 h-4" />
                                    </button>
                                    <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                </div>
                            </div>
                            
                            <div v-if="accounts.length === 0" class="text-center py-4 text-gray-400 text-xs italic">
                                No WhatsApp accounts connected.
                            </div>

                            <button 
                                @click="isAccountModalOpen = true"
                                class="w-full mt-2 py-2.5 bg-gray-900 text-white rounded-xl text-xs font-bold hover:bg-gray-800 transition-all flex items-center justify-center gap-2"
                            >
                                <Plus class="w-4 h-4" />
                                Connect New Account
                            </button>
                        </div>
                    </div>

                    <div class="bg-primary/5 p-6 rounded-3xl border border-primary/10">
                        <h3 class="font-bold text-primary text-sm mb-2">Need Help?</h3>
                        <p class="text-xs text-primary/70 mb-4 leading-relaxed">
                            Check our documentation for advanced API integrations and team permissions.
                        </p>
                        <a href="https://developers.facebook.com/docs/whatsapp" target="_blank" class="text-xs font-bold text-primary hover:underline inline-flex items-center gap-1">
                            View Documentation <ChevronRight class="w-3 h-3" />
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add Account Modal -->
        <div v-if="isAccountModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
            <div class="bg-white rounded-3xl w-full max-w-md p-8 shadow-2xl animate-in zoom-in duration-200">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-900">Connect WhatsApp API</h2>
                    <button @click="isAccountModalOpen = false" class="text-gray-400 hover:text-gray-600">
                        <X class="w-6 h-6" />
                    </button>
                </div>

                <form @submit.prevent="submitAccount" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Account Name</label>
                        <input v-model="accountForm.name" type="text" placeholder="e.g. Sales Department" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">API Provider</label>
                        <select v-model="accountForm.provider" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                            <option value="official">Official Cloud API</option>
                            <option value="twilio">Twilio WhatsApp</option>
                            <option value="gupshup">Gupshup API</option>
                        </select>
                    </div>
                    <div class="space-y-4 pt-2">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">API Token / Key</label>
                            <input v-model="accountForm.credentials.api_key" type="password" placeholder="••••••••••••••••" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Phone Number ID</label>
                            <input v-model="accountForm.credentials.phone_number_id" type="text" placeholder="1058293..." class="w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                        </div>
                    </div>

                    <div class="pt-4 flex gap-3">
                        <button type="button" @click="isAccountModalOpen = false" class="flex-1 py-3 bg-gray-50 text-gray-600 rounded-xl font-bold hover:bg-gray-100 transition-all">Cancel</button>
                        <button type="submit" :disabled="accountForm.processing" class="flex-[2] py-3 bg-primary text-white rounded-xl font-bold shadow-lg shadow-primary/20 hover:bg-primary-dark transition-all disabled:opacity-50">
                            {{ accountForm.processing ? 'Connecting...' : 'Connect Account' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- General Settings Modal -->
        <div v-if="isGeneralModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
            <div class="bg-white rounded-3xl w-full max-w-md p-8 shadow-2xl animate-in zoom-in duration-200">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-900">General Settings</h2>
                    <button @click="isGeneralModalOpen = false" class="text-gray-400 hover:text-gray-600">
                        <X class="w-6 h-6" />
                    </button>
                </div>

                <form @submit.prevent="submitSettings()" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Platform Name</label>
                        <input v-model="settingsForm.settings.app_name" type="text" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Default Timezone</label>
                        <select v-model="settingsForm.settings.timezone" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                            <option value="UTC">UTC (Universal Time)</option>
                            <option value="Asia/Karachi">Asia/Karachi (+05:00)</option>
                            <option value="America/New_York">America/New_York (-05:00)</option>
                        </select>
                    </div>
                    <div class="pt-2">
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input type="checkbox" v-model="settingsForm.settings.maintenance_mode" true-value="on" false-value="off" class="w-5 h-5 rounded border-gray-300 text-primary focus:ring-primary/20">
                            <div>
                                <p class="text-sm font-bold text-gray-900">Maintenance Mode</p>
                                <p class="text-[10px] text-gray-500">Temporarily disable access for non-admin users.</p>
                            </div>
                        </label>
                    </div>

                    <div class="pt-6 flex gap-3">
                        <button type="button" @click="isGeneralModalOpen = false" class="flex-1 py-3 bg-gray-50 text-gray-600 rounded-xl font-bold hover:bg-gray-100 transition-all">Cancel</button>
                        <button type="submit" :disabled="settingsForm.processing" class="flex-[2] py-3 bg-primary text-white rounded-xl font-bold shadow-lg shadow-primary/20 hover:bg-primary-dark transition-all disabled:opacity-50">
                            {{ settingsForm.processing ? 'Saving...' : 'Save Changes' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Security Modal -->
        <div v-if="isSecurityModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
            <div class="bg-white rounded-3xl w-full max-w-md p-8 shadow-2xl animate-in zoom-in duration-200">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-900">Security Settings</h2>
                    <button @click="isSecurityModalOpen = false" class="text-gray-400 hover:text-gray-600">
                        <X class="w-6 h-6" />
                    </button>
                </div>

                <form @submit.prevent="submitSecurity" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Current Password</label>
                        <input v-model="securityForm.current_password" type="password" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                        <p v-if="securityForm.errors.current_password" class="text-red-500 text-[10px] mt-1">{{ securityForm.errors.current_password }}</p>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">New Password</label>
                        <input v-model="securityForm.password" type="password" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                        <p v-if="securityForm.errors.password" class="text-red-500 text-[10px] mt-1">{{ securityForm.errors.password }}</p>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Confirm Password</label>
                        <input v-model="securityForm.password_confirmation" type="password" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                    </div>

                    <div class="pt-6 flex gap-3">
                        <button type="button" @click="isSecurityModalOpen = false" class="flex-1 py-3 bg-gray-50 text-gray-600 rounded-xl font-bold hover:bg-gray-100 transition-all">Cancel</button>
                        <button type="submit" :disabled="securityForm.processing" class="flex-[2] py-3 bg-primary text-white rounded-xl font-bold shadow-lg shadow-primary/20 hover:bg-primary-dark transition-all disabled:opacity-50">
                            {{ securityForm.processing ? 'Updating...' : 'Update Password' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Notifications Modal -->
        <div v-if="isNotificationModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
            <div class="bg-white rounded-3xl w-full max-w-md p-8 shadow-2xl animate-in zoom-in duration-200">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-900">Notifications</h2>
                    <button @click="isNotificationModalOpen = false" class="text-gray-400 hover:text-gray-600">
                        <X class="w-6 h-6" />
                    </button>
                </div>

                <form @submit.prevent="submitSettings" class="space-y-6">
                    <div class="space-y-4">
                        <label class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl cursor-pointer group">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-blue-50 text-blue-600 rounded-lg group-hover:bg-blue-600 group-hover:text-white transition-all">
                                    <Globe class="w-4 h-4" />
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-900">Email Notifications</p>
                                    <p class="text-[10px] text-gray-500">Receive lead summaries via email.</p>
                                </div>
                            </div>
                            <input type="checkbox" v-model="settingsForm.settings.notify_email" true-value="on" false-value="off" class="w-5 h-5 rounded border-gray-300 text-primary focus:ring-primary/20">
                        </label>

                        <label class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl cursor-pointer group">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-green-50 text-green-600 rounded-lg group-hover:bg-green-600 group-hover:text-white transition-all">
                                    <MessageSquare class="w-4 h-4" />
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-900">WhatsApp Alerts</p>
                                    <p class="text-[10px] text-gray-500">Get instant alerts on your WhatsApp.</p>
                                </div>
                            </div>
                            <input type="checkbox" v-model="settingsForm.settings.notify_whatsapp" true-value="on" false-value="off" class="w-5 h-5 rounded border-gray-300 text-primary focus:ring-primary/20">
                        </label>

                        <label class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl cursor-pointer group">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-purple-50 text-purple-600 rounded-lg group-hover:bg-purple-600 group-hover:text-white transition-all">
                                    <Bell class="w-4 h-4" />
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-900">Browser Notifications</p>
                                    <p class="text-[10px] text-gray-500">Real-time desktop push alerts.</p>
                                </div>
                            </div>
                            <input type="checkbox" v-model="settingsForm.settings.notify_browser" true-value="on" false-value="off" class="w-5 h-5 rounded border-gray-300 text-primary focus:ring-primary/20">
                        </label>
                    </div>

                    <div class="pt-2 flex gap-3">
                        <button type="button" @click="isNotificationModalOpen = false" class="flex-1 py-3 bg-gray-50 text-gray-600 rounded-xl font-bold hover:bg-gray-100 transition-all">Cancel</button>
                        <button type="submit" :disabled="settingsForm.processing" class="flex-[2] py-3 bg-primary text-white rounded-xl font-bold shadow-lg shadow-primary/20 hover:bg-primary-dark transition-all disabled:opacity-50">
                            {{ settingsForm.processing ? 'Saving...' : 'Save Preferences' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Webhooks Modal -->
        <div v-if="isWebhookModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
            <div class="bg-white rounded-3xl w-full max-w-md p-8 shadow-2xl animate-in zoom-in duration-200">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-900">Outgoing Webhooks</h2>
                    <button @click="isWebhookModalOpen = false" class="text-gray-400 hover:text-gray-600">
                        <X class="w-6 h-6" />
                    </button>
                </div>

                <form @submit.prevent="submitSettings" class="space-y-4">
                    <div class="p-4 bg-primary/5 rounded-2xl border border-primary/10 mb-4">
                        <div class="flex items-center gap-3 text-primary mb-2">
                            <Webhook class="w-5 h-5" />
                            <p class="text-xs font-bold uppercase tracking-wider">How it works</p>
                        </div>
                        <p class="text-[10px] text-primary/70 leading-relaxed">
                            We will send a POST request with lead data to this URL whenever a new lead is captured or a status changes.
                        </p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Webhook URL</label>
                        <input v-model="settingsForm.settings.webhook_url" type="url" placeholder="https://your-api.com/webhook" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                    </div>

                    <div class="pt-6 flex gap-3">
                        <button type="button" @click="isWebhookModalOpen = false" class="flex-1 py-3 bg-gray-50 text-gray-600 rounded-xl font-bold hover:bg-gray-100 transition-all">Cancel</button>
                        <button type="submit" :disabled="settingsForm.processing" class="flex-[2] py-3 bg-primary text-white rounded-xl font-bold shadow-lg shadow-primary/20 hover:bg-primary-dark transition-all disabled:opacity-50">
                            {{ settingsForm.processing ? 'Updating...' : 'Enable Webhook' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
