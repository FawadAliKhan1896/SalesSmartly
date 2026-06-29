<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { 
    MessageSquare, 
    Users, 
    TrendingUp, 
    Clock,
    ArrowUpRight,
    ArrowDownRight,
    Plus,
    X
} from 'lucide-vue-next';

const props = defineProps({
    stats: Array,
    recentConversations: Array,
});

const iconMap = {
    MessageSquare,
    Users,
    TrendingUp,
    Clock
};

const isAddContactModalOpen = ref(false);

const contactForm = useForm({
    name: '',
    phone: '',
    email: '',
    company: '',
    status: 'Interested',
});

const submitContact = () => {
    contactForm.post(route('contacts.store'), {
        preserveScroll: true,
        onSuccess: () => {
            isAddContactModalOpen.value = false;
            contactForm.reset();
        },
    });
};

const statuses = ['New', 'Interested', 'Follow-up', 'Negotiation', 'Won', 'Lost'];
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <div class="p-6 lg:p-8">
            <div class="mb-8">
                <h1 class="text-2xl font-display font-bold text-gray-900">Welcome back, {{ $page.props.auth.user.name }}!</h1>
                <p class="text-gray-500">Here's what's happening with your sales today.</p>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div v-for="stat in stats" :key="stat.name" class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-2 bg-primary/10 rounded-lg text-primary">
                            <component :is="iconMap[stat.icon]" class="w-6 h-6" />
                        </div>
                        <div :class="[
                            'flex items-center gap-1 text-xs font-semibold px-2 py-1 rounded-full',
                            stat.trend === 'up' ? 'text-green-600 bg-green-50' : 'text-red-600 bg-red-50'
                        ]">
                            <component :is="stat.trend === 'up' ? ArrowUpRight : ArrowDownRight" class="w-3 h-3" />
                            {{ stat.change }}
                        </div>
                    </div>
                    <p class="text-sm font-medium text-gray-500 mb-1">{{ stat.name }}</p>
                    <h3 class="text-2xl font-bold text-gray-900">{{ stat.value }}</h3>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Recent Conversations -->
                <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-gray-50 flex items-center justify-between">
                        <h3 class="font-display font-bold text-gray-900">Recent Conversations</h3>
                        <Link :href="route('chat.index')" class="text-sm font-medium text-primary hover:underline">View all</Link>
                    </div>
                    <div class="divide-y divide-gray-50">
                        <div v-for="conv in recentConversations" :key="conv.id" class="p-4 hover:bg-gray-50 transition-colors flex items-center gap-4 cursor-pointer">
                            <div class="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center text-primary font-bold">
                                {{ conv.name.charAt(0) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-gray-900 truncate">{{ conv.name }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ conv.lastMessage }}</p>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <p class="text-xs text-gray-400">{{ conv.time }}</p>
                                <div v-if="conv.unread > 0" class="mt-1 w-5 h-5 bg-primary text-white text-[10px] font-bold rounded-full flex items-center justify-center ml-auto">
                                    {{ conv.unread }}
                                </div>
                            </div>
                        </div>
                        <div v-if="recentConversations.length === 0" class="p-8 text-center text-gray-400 text-sm">
                            No recent conversations found.
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                        <h3 class="font-display font-bold text-gray-900 mb-6">Quick Actions</h3>
                        <div class="grid grid-cols-1 gap-4">
                            <button @click="isAddContactModalOpen = true" class="flex items-center gap-4 p-4 bg-gray-50 rounded-2xl hover:bg-primary hover:text-white transition-all group text-left w-full">
                                <div class="p-2 bg-white rounded-lg text-primary group-hover:bg-primary-dark group-hover:text-white transition-colors">
                                    <Users class="w-5 h-5" />
                                </div>
                                <div>
                                    <p class="font-bold">Add New Contact</p>
                                    <p class="text-xs opacity-70">Create a new lead instantly</p>
                                </div>
                            </button>
                            <Link :href="route('chat.index')" class="flex items-center gap-4 p-4 bg-gray-50 rounded-2xl hover:bg-primary hover:text-white transition-all group text-left w-full">
                                <div class="p-2 bg-white rounded-lg text-primary group-hover:bg-primary-dark group-hover:text-white transition-colors">
                                    <MessageSquare class="w-5 h-5" />
                                </div>
                                <div>
                                    <p class="font-bold">Send New Message</p>
                                    <p class="text-xs opacity-70">Start a new conversation</p>
                                </div>
                            </Link>
                        </div>
                    </div>

                    <!-- Promo Card -->
                    <div class="bg-gradient-to-br from-primary to-primary-dark p-6 rounded-3xl text-white shadow-lg shadow-primary/20">
                        <h4 class="font-bold mb-2">Pro Tip!</h4>
                        <p class="text-xs text-white/80 leading-relaxed mb-4">Use Message Templates to reply 3x faster to common customer inquiries.</p>
                        <Link :href="route('templates.index')" class="inline-block text-xs font-bold bg-white text-primary px-4 py-2 rounded-xl hover:bg-gray-50 transition-all">Explore Templates</Link>
                    </div>
                </div>
            </div>
        </div>

        <!-- Comprehensive Add Contact Modal -->
        <div v-if="isAddContactModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
            <div class="bg-white rounded-3xl w-full max-w-lg p-8 shadow-2xl animate-in zoom-in duration-200">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-900">Add New Contact</h2>
                    <button @click="isAddContactModalOpen = false" class="text-gray-400 hover:text-gray-600 p-1 hover:bg-gray-100 rounded-lg transition-all">
                        <X class="w-6 h-6" />
                    </button>
                </div>

                <form @submit.prevent="submitContact" class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Full Name</label>
                            <input v-model="contactForm.name" type="text" required placeholder="John Doe" :class="['w-full px-4 py-2.5 bg-gray-50 border rounded-xl focus:ring-2 focus:ring-primary/20 outline-none transition-all', contactForm.errors.name ? 'border-red-500' : 'border-gray-100']">
                            <p v-if="contactForm.errors.name" class="mt-1 text-xs text-red-500">{{ contactForm.errors.name }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Phone Number</label>
                            <input v-model="contactForm.phone" type="text" required placeholder="+1 234 567 890" :class="['w-full px-4 py-2.5 bg-gray-50 border rounded-xl focus:ring-2 focus:ring-primary/20 outline-none transition-all', contactForm.errors.phone ? 'border-red-500' : 'border-gray-100']">
                            <p v-if="contactForm.errors.phone" class="mt-1 text-xs text-red-500">{{ contactForm.errors.phone }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Status</label>
                            <select v-model="contactForm.status" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                                <option v-for="s in statuses" :key="s" :value="s">{{ s }}</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Address <span class="text-gray-400 font-normal">(optional)</span></label>
                            <input v-model="contactForm.email" type="email" placeholder="john@example.com" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Company <span class="text-gray-400 font-normal">(optional)</span></label>
                            <input v-model="contactForm.company" type="text" placeholder="Acme Inc." class="w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                        </div>
                    </div>

                    <div class="pt-4">
                        <button 
                            type="submit" 
                            :disabled="contactForm.processing"
                            class="w-full bg-primary text-white py-3 rounded-xl font-bold shadow-lg shadow-primary/20 hover:bg-primary-dark transition-all disabled:opacity-50"
                        >
                            {{ contactForm.processing ? 'Saving...' : 'Add Contact' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
