<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router, Link } from '@inertiajs/vue3';
import { ref, watch, onMounted, onUnmounted } from 'vue';
import { 
    Search, 
    Plus, 
    Filter, 
    MoreHorizontal,
    Mail,
    Phone,
    Building2,
    Tag,
    ChevronLeft,
    ChevronRight,
    X,
    Trash2,
    MessageSquare,
    Edit2,
    CheckCircle2
} from 'lucide-vue-next';

const debounce = (fn, delay) => {
    let timeoutId;
    return (...args) => {
        clearTimeout(timeoutId);
        timeoutId = setTimeout(() => fn(...args), delay);
    };
};

const props = defineProps({
    contacts: Object,
    filters: Object,
});

const search = ref(props.filters.search || '');
const statusFilter = ref(props.filters.status || 'All');
const isModalOpen = ref(false);

const form = useForm({
    name: '',
    phone: '',
    email: '',
    company: '',
    status: 'Interested',
    tags: [],
});

const isEditing = ref(false);
const currentContactId = ref(null);
const activeStatusMenu = ref(null);

const toggleStatusMenu = (id) => {
    if (activeStatusMenu.value === id) {
        activeStatusMenu.value = null;
    } else {
        activeStatusMenu.value = id;
    }
};

const closeStatusMenu = (e) => {
    if (!e.target.closest('.status-menu-container')) {
        activeStatusMenu.value = null;
    }
};

onMounted(() => {
    window.addEventListener('click', closeStatusMenu);
});

onUnmounted(() => {
    window.removeEventListener('click', closeStatusMenu);
});

const openAddModal = () => {
    isEditing.value = false;
    currentContactId.value = null;
    form.reset();
    isModalOpen.value = true;
};

const openEditModal = (contact) => {
    isEditing.value = true;
    currentContactId.value = contact.id;
    form.name = contact.name;
    form.phone = contact.phone;
    form.email = contact.email;
    form.company = contact.company;
    form.status = contact.status;
    form.tags = contact.tags || [];
    isModalOpen.value = true;
};

const submit = () => {
    if (isEditing.value) {
        form.patch(route('contacts.update', currentContactId.value), {
            preserveScroll: true,
            onSuccess: () => {
                isModalOpen.value = false;
                form.reset();
            },
        });
    } else {
        form.post(route('contacts.store'), {
            preserveScroll: true,
            onSuccess: () => {
                isModalOpen.value = false;
                form.reset();
            },
        });
    }
};

const updateStatus = (contact, newStatus) => {
    router.patch(route('contacts.update', contact.id), {
        status: newStatus
    }, {
        preserveScroll: true
    });
};

const deleteContact = (id) => {
    if (confirm('Are you sure you want to delete this contact?')) {
        router.delete(route('contacts.destroy', id), {
            preserveScroll: true
        });
    }
};

const updateFilters = debounce(() => {
    router.get(route('contacts.index'), { 
        search: search.value, 
        status: statusFilter.value 
    }, { 
        preserveState: true, 
        replace: true 
    });
}, 300);

watch([search, statusFilter], () => {
    updateFilters();
});

const statusColors = {
    'New': 'bg-gray-100 text-gray-700',
    'Interested': 'bg-blue-100 text-blue-700',
    'Follow-up': 'bg-purple-100 text-purple-700',
    'Negotiation': 'bg-orange-100 text-orange-700',
    'Won': 'bg-green-100 text-green-700',
    'Lost': 'bg-red-100 text-red-700',
};

const statuses = ['All', 'New', 'Interested', 'Follow-up', 'Negotiation', 'Won', 'Lost'];

</script>

<template>
    <Head title="Contacts" />

    <AuthenticatedLayout>
        <div class="p-6 lg:p-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-2xl font-display font-bold text-gray-900">Contacts</h1>
                    <p class="text-gray-500">Manage your leads and customer relationships.</p>
                </div>
                <button 
                    @click="openAddModal"
                    class="inline-flex items-center gap-2 bg-primary hover:bg-primary-dark text-white px-4 py-2.5 rounded-xl font-semibold shadow-lg shadow-primary/20 transition-all active:scale-95"
                >
                    <Plus class="w-5 h-5" />
                    Add Contact
                </button>
            </div>

            <!-- Filters & Search -->
            <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm mb-6 flex flex-col md:flex-row gap-4 items-center justify-between">
                <div class="relative w-full md:w-96">
                    <Search class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" />
                    <input 
                        v-model="search"
                        type="text" 
                        placeholder="Search by name, email or phone..."
                        class="w-full pl-10 pr-4 py-2 bg-gray-50 border border-gray-100 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 outline-none transition-all"
                    >
                </div>
                <div class="flex items-center gap-2 w-full md:w-auto overflow-x-auto pb-2 md:pb-0 scrollbar-hide">
                    <button 
                        v-for="status in statuses" 
                        :key="status"
                        @click="statusFilter = status"
                        :class="[
                            'px-3 py-1.5 rounded-lg text-xs font-medium transition-all whitespace-nowrap',
                            statusFilter === status 
                                ? 'bg-primary text-white shadow-sm' 
                                : 'bg-gray-50 text-gray-600 hover:bg-gray-100 border border-transparent hover:border-gray-200'
                        ]"
                    >
                        {{ status }}
                    </button>
                </div>
            </div>

            <!-- Table Section -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm">
                <div class="overflow-visible">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Contact</th>
                                <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Company</th>
                                <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            <tr v-for="contact in contacts.data" :key="contact.id" class="hover:bg-gray-50/50 transition-colors group">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center text-primary font-bold text-sm">
                                            {{ contact.name.charAt(0) }}
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-gray-900">{{ contact.name }}</p>
                                            <div class="flex items-center gap-2 mt-0.5">
                                                <span class="text-[10px] text-gray-400 flex items-center gap-1">
                                                    <Mail class="w-3 h-3" /> {{ contact.email || 'No email' }}
                                                </span>
                                                <span class="text-[10px] text-gray-400 flex items-center gap-1">
                                                    <Phone class="w-3 h-3" /> {{ contact.phone }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-2 text-xs text-gray-600">
                                        <Building2 class="w-3.5 h-3.5 text-gray-400" />
                                        {{ contact.company || 'N/A' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span :class="['inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider', statusColors[contact.status]]">
                                        {{ contact.status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <Link 
                                            :href="route('chat.index', { contact: contact.id })"
                                            class="p-2 text-gray-400 hover:text-primary hover:bg-primary/5 rounded-lg transition-all"
                                            title="Message"
                                        >
                                            <MessageSquare class="w-4 h-4" />
                                        </Link>

                                        <div class="relative status-menu-container">
                                            <button 
                                                @click.stop="toggleStatusMenu(contact.id)"
                                                class="p-2 rounded-xl transition-all duration-300"
                                                :class="[
                                                    activeStatusMenu === contact.id 
                                                        ? 'bg-amber-100 text-amber-700 shadow-inner' 
                                                        : 'text-gray-400 hover:text-amber-600 hover:bg-amber-50'
                                                ]"
                                                title="Update Status"
                                            >
                                                <CheckCircle2 class="w-4.5 h-4.5" />
                                            </button>
                                            
                                            <!-- Status Dropdown -->
                                            <div v-if="activeStatusMenu === contact.id" 
                                                 class="absolute right-0 top-full mt-2 z-[100] min-w-[180px] origin-top-right"
                                            >
                                                <div class="bg-white/95 backdrop-blur-xl border border-gray-100 rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.1)] p-2 grid gap-1 animate-in fade-in zoom-in-95 duration-200">
                                                    <div class="px-3 py-2 flex items-center justify-between border-b border-gray-50 mb-1">
                                                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Select Status</span>
                                                        <div class="w-1 h-1 rounded-full bg-amber-400 animate-pulse"></div>
                                                    </div>
                                                    <button 
                                                        v-for="s in statuses.filter(s => s !== 'All')" 
                                                        :key="s"
                                                        @click="updateStatus(contact, s); activeStatusMenu = null"
                                                        class="group flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200"
                                                        :class="[
                                                            contact.status === s 
                                                                ? 'bg-primary/10 text-primary' 
                                                                : 'hover:bg-gray-50 text-gray-600 hover:translate-x-1'
                                                        ]"
                                                    >
                                                        <div 
                                                            class="w-2 h-2 rounded-full transition-all duration-300"
                                                            :class="[
                                                                contact.status === s ? 'bg-primary scale-125 shadow-[0_0_10px_rgba(var(--primary-rgb),0.6)]' : 'bg-gray-200 group-hover:bg-gray-300'
                                                            ]"
                                                        ></div>
                                                        <span class="text-xs font-bold tracking-tight uppercase">{{ s }}</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <button 
                                            @click="openEditModal(contact)"
                                            class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all"
                                            title="Edit"
                                        >
                                            <Edit2 class="w-4 h-4" />
                                        </button>

                                        <button 
                                            @click="deleteContact(contact.id)"
                                            class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all"
                                            title="Delete"
                                        >
                                            <Trash2 class="w-4 h-4" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Empty State -->
                <div v-if="contacts.data.length === 0" class="p-12 text-center">
                    <div class="w-16 h-16 bg-gray-50 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-gray-100">
                        <Search class="w-8 h-8 text-gray-300" />
                    </div>
                    <h3 class="text-sm font-bold text-gray-900">No contacts found</h3>
                    <p class="text-xs text-gray-500 mt-1">Try adjusting your filters or search terms.</p>
                </div>

                <!-- Pagination -->
                <div v-if="contacts.total > 0" class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex items-center justify-between">
                    <p class="text-xs text-gray-500">Showing {{ contacts.from }} to {{ contacts.to }} of {{ contacts.total }} results</p>
                    <div class="flex items-center gap-2">
                        <component 
                            :is="link.url ? 'Link' : 'span'"
                            v-for="(link, i) in contacts.links" 
                            :key="i"
                            :href="link.url"
                            v-html="link.label"
                            :class="[
                                'px-3 py-1.5 text-xs font-medium rounded-lg border transition-all',
                                link.active ? 'bg-primary text-white border-primary shadow-sm' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50',
                                !link.url && 'opacity-50 cursor-not-allowed'
                            ]"
                        />
                    </div>
                </div>
            </div>
        </div>

        <!-- Comprehensive Add Contact Modal -->
        <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
            <div class="bg-white rounded-3xl w-full max-w-lg p-8 shadow-2xl animate-in zoom-in duration-200">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-900">{{ isEditing ? 'Edit Contact' : 'Add New Contact' }}</h2>
                    <button @click="isModalOpen = false" class="text-gray-400 hover:text-gray-600 p-1 hover:bg-gray-100 rounded-lg transition-all">
                        <X class="w-6 h-6" />
                    </button>
                </div>

                <form @submit.prevent="submit" class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Full Name</label>
                            <input v-model="form.name" type="text" required placeholder="John Doe" :class="['w-full px-4 py-2.5 bg-gray-50 border rounded-xl focus:ring-2 focus:ring-primary/20 outline-none transition-all', form.errors.name ? 'border-red-500' : 'border-gray-100']">
                            <p v-if="form.errors.name" class="mt-1 text-xs text-red-500">{{ form.errors.name }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Phone Number</label>
                            <input v-model="form.phone" type="text" required placeholder="+1 234 567 890" :class="['w-full px-4 py-2.5 bg-gray-50 border rounded-xl focus:ring-2 focus:ring-primary/20 outline-none transition-all', form.errors.phone ? 'border-red-500' : 'border-gray-100']">
                            <p v-if="form.errors.phone" class="mt-1 text-xs text-red-500">{{ form.errors.phone }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Status</label>
                            <select v-model="form.status" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                                <option v-for="s in statuses.filter(s => s !== 'All')" :key="s" :value="s">{{ s }}</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Address <span class="text-gray-400 font-normal">(optional)</span></label>
                            <input v-model="form.email" type="email" placeholder="john@example.com" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Company <span class="text-gray-400 font-normal">(optional)</span></label>
                            <input v-model="form.company" type="text" placeholder="Acme Inc." class="w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                        </div>
                    </div>

                    <div class="pt-4">
                        <button 
                            type="submit" 
                            :disabled="form.processing"
                            class="w-full bg-primary text-white py-3 rounded-xl font-bold shadow-lg shadow-primary/20 hover:bg-primary-dark transition-all disabled:opacity-50"
                        >
                            {{ form.processing ? 'Saving...' : (isEditing ? 'Update Contact' : 'Add Contact') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
