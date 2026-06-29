<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { 
    Plus, 
    Search, 
    Copy, 
    Edit2, 
    Trash2,
    CheckCircle2,
    Clock,
    X,
    FileText,
    MessageSquare,
    ChevronDown,
    User,
    Mail,
    Phone as PhoneIcon,
    Tag
} from 'lucide-vue-next';

const props = defineProps({
    templates: Array,
    categories: Array,
    selectedCategoryId: [String, Number],
});

const isModalOpen = ref(false);
const isEditing = ref(false);
const editingId = ref(null);
const showVariablesDropdown = ref(false);
const activeCategory = ref(props.selectedCategoryId);

const form = useForm({
    name: '',
    category_id: props.selectedCategoryId,
    content: '',
});

watch(() => props.selectedCategoryId, (newVal) => {
    activeCategory.value = newVal;
    form.category_id = newVal;
});

const selectCategory = (id) => {
    activeCategory.value = id;
    form.category_id = id;
    router.get(route('templates.index'), { category_id: id }, { preserveState: true });
};

const openCreateModal = () => {
    isEditing.value = false;
    editingId.value = null;
    form.reset();
    form.category_id = activeCategory.value === 'all' ? (props.categories[0]?.id || null) : activeCategory.value;
    isModalOpen.value = true;
};

const openEditModal = (template) => {
    isEditing.value = true;
    editingId.value = template.id;
    form.name = template.name;
    form.category_id = template.category_id;
    form.content = template.content;
    isModalOpen.value = true;
};

const submit = () => {
    console.log('Submitting template...', form.data());
    const method = isEditing.value ? 'put' : 'post';
    const url = isEditing.value ? route('templates.update', editingId.value) : route('templates.store');

    form[method](url, {
        onSuccess: () => {
            console.log('Template saved successfully');
            isModalOpen.value = false;
            form.reset();
            showVariablesDropdown.value = false;
        },
        onError: (errors) => {
            console.error('Template submission error:', errors);
            alert('Failed to save template. Please check the fields and try again.');
        },
    });
};

const deleteTemplate = (id) => {
    if (confirm('Are you sure you want to delete this template?')) {
        router.delete(route('templates.destroy', id));
    }
};

const copyToClipboard = (text) => {
    navigator.clipboard.writeText(text);
    alert('Content copied to clipboard!');
};

const insertVariable = (variable) => {
    const textarea = document.getElementById('template-content');
    if (!textarea) return;

    const start = textarea.selectionStart;
    const end = textarea.selectionEnd;
    const text = form.content;
    const before = text.substring(0, start);
    const after = text.substring(end);
    
    form.content = before + `{{${variable}}}` + after;
    
    // Reset focus and cursor position after next tick
    setTimeout(() => {
        textarea.focus();
        const newPos = start + variable.length + 4;
        textarea.setSelectionRange(newPos, newPos);
    }, 0);
};

const availableVariables = [
    { label: 'Contact Name', value: 'name', icon: User },
    { label: 'Contact Email', value: 'email', icon: Mail },
    { label: 'Contact Phone', value: 'phone', icon: PhoneIcon },
    { label: 'Contact Status', value: 'status', icon: Tag },
];

</script>

<template>
    <Head title="Message Templates" />

    <AuthenticatedLayout>
        <div class="p-6 lg:p-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-2xl font-display font-bold text-gray-900">Message Templates</h1>
                    <p class="text-gray-500">Create and manage standardized messages for your team.</p>
                </div>
                <button 
                    @click="openCreateModal"
                    class="inline-flex items-center gap-2 bg-primary hover:bg-primary-dark text-white px-4 py-2.5 rounded-xl font-semibold shadow-lg shadow-primary/20 transition-all active:scale-95"
                >
                    <Plus class="w-5 h-5" />
                    New Template
                </button>
            </div>

            <!-- Categories Tabs -->
            <div class="flex items-center gap-2 mb-8 overflow-x-auto pb-2 scrollbar-hide">
                <button 
                    @click="selectCategory('all')"
                    :class="[
                        'px-4 py-2 rounded-xl text-sm font-semibold transition-all whitespace-nowrap border',
                        activeCategory === 'all' 
                            ? 'bg-primary text-white border-primary shadow-lg shadow-primary/20' 
                            : 'bg-white text-gray-500 border-gray-100 hover:border-gray-200'
                    ]"
                >
                    All Templates
                </button>
                <button 
                    v-for="category in categories" 
                    :key="category.id"
                    @click="selectCategory(category.id)"
                    :class="[
                        'px-4 py-2 rounded-xl text-sm font-semibold transition-all whitespace-nowrap border',
                        activeCategory == category.id 
                            ? 'bg-primary text-white border-primary shadow-lg shadow-primary/20' 
                            : 'bg-white text-gray-500 border-gray-100 hover:border-gray-200'
                    ]"
                >
                    {{ category.name }}
                </button>
            </div>

            <!-- Templates Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div v-for="template in templates" :key="template.id" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 flex flex-col hover:shadow-md transition-shadow">
                    <div class="flex items-start justify-between mb-4">
                        <div class="p-2 bg-primary/10 rounded-lg text-primary">
                            <FileText class="w-5 h-5" />
                        </div>
                        <div class="flex items-center gap-1">
                            <span v-if="template.status === 'approved'" class="inline-flex items-center gap-1 text-[10px] font-bold text-green-600 bg-green-50 px-2 py-0.5 rounded-full uppercase">
                                <CheckCircle2 class="w-3 h-3" /> Approved
                            </span>
                            <span v-else class="inline-flex items-center gap-1 text-[10px] font-bold text-orange-600 bg-orange-50 px-2 py-0.5 rounded-full uppercase">
                                <Clock class="w-3 h-3" /> Pending
                            </span>
                        </div>
                    </div>
                    
                    <h3 class="font-bold text-gray-900 mb-2">{{ template.name }}</h3>
                    <p class="text-sm text-gray-500 line-clamp-4 flex-1 mb-6 leading-relaxed">
                        {{ template.content }}
                    </p>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-50 mt-auto">
                        <div class="flex items-center gap-2">
                            <button @click="copyToClipboard(template.content)" class="p-2 text-gray-400 hover:text-primary hover:bg-primary/5 rounded-lg transition-colors" title="Copy Content">
                                <Copy class="w-4 h-4" />
                            </button>
                            <button @click="openEditModal(template)" class="p-2 text-gray-400 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-colors">
                                <Edit2 class="w-4 h-4" />
                            </button>
                        </div>
                        <button 
                            @click="deleteTemplate(template.id)"
                            class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all"
                        >
                            <Trash2 class="w-4 h-4" />
                        </button>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-if="templates.length === 0" class="col-span-full bg-gray-50 rounded-3xl border-2 border-dashed border-gray-200 p-12 text-center">
                    <div class="w-16 h-16 bg-white rounded-2xl shadow-sm border border-gray-100 flex items-center justify-center mx-auto mb-4">
                        <MessageSquare class="w-8 h-8 text-gray-300" />
                    </div>
                    <h3 class="text-sm font-bold text-gray-900">No templates here yet</h3>
                    <p class="text-xs text-gray-500 mt-1 max-w-xs mx-auto">Start by creating a new template for this category to speed up your communication.</p>
                </div>
            </div>
        </div>

        <!-- Create Template Modal -->
        <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
            <div class="bg-white rounded-3xl w-full max-w-xl p-8 shadow-2xl animate-in zoom-in duration-200">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-900">{{ isEditing ? 'Edit Template' : 'Create New Template' }}</h2>
                    <button @click="isModalOpen = false" class="text-gray-400 hover:text-gray-600">
                        <X class="w-6 h-6" />
                    </button>
                </div>

                <form @submit.prevent="submit" class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2 sm:col-span-1">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Template Name</label>
                            <input v-model="form.name" type="text" placeholder="e.g. Welcome Message" class="w-full px-4 py-2 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-primary/20 outline-none transition-all" :class="{ 'border-red-500': form.errors.name }">
                            <p v-if="form.errors.name" class="text-red-500 text-[10px] mt-1">{{ form.errors.name }}</p>
                        </div>
                        <div class="col-span-2 sm:col-span-1">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                            <select v-model="form.category_id" class="w-full px-4 py-2 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-primary/20 outline-none transition-all" :class="{ 'border-red-500': form.errors.category_id }">
                                <option :value="null">Select a category</option>
                                <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                            </select>
                            <p v-if="form.errors.category_id" class="text-red-500 text-[10px] mt-1">{{ form.errors.category_id }}</p>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-sm font-medium text-gray-700">Template Content</label>
                            
                            <!-- Variables Dropdown -->
                            <div class="relative">
                                <button 
                                    type="button" 
                                    @click="showVariablesDropdown = !showVariablesDropdown"
                                    class="inline-flex items-center gap-1 text-[10px] font-bold text-primary bg-primary/5 hover:bg-primary/10 px-2.5 py-1.5 rounded-lg uppercase transition-all"
                                >
                                    <Plus class="w-3 h-3" /> Insert Variable
                                </button>
                                <div 
                                    v-if="showVariablesDropdown" 
                                    class="absolute right-0 bottom-full mb-2 w-48 bg-white rounded-xl shadow-xl border border-gray-100 p-1 z-50 animate-in fade-in slide-in-from-bottom-2 duration-200"
                                >
                                    <button 
                                        v-for="v in availableVariables" 
                                        :key="v.value"
                                        type="button"
                                        @click="insertVariable(v.value); showVariablesDropdown = false"
                                        class="w-full text-left px-3 py-2 text-xs text-gray-700 hover:bg-gray-50 rounded-lg flex items-center gap-2 transition-colors"
                                    >
                                        <component :is="v.icon" class="w-3.5 h-3.5 text-gray-400" />
                                        {{ v.label }}
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="relative group">
                            <textarea 
                                id="template-content"
                                v-model="form.content" 
                                rows="8" 
                                placeholder="Hi {{name}}, we have an update regarding your status..."
                                class="w-full px-4 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-primary/20 outline-none transition-all resize-none text-sm leading-relaxed"
                                :class="{ 'border-red-500': form.errors.content }"
                            ></textarea>
                            <p v-if="form.errors.content" class="text-red-500 text-[10px] mt-1">{{ form.errors.content }}</p>
                            <div class="absolute bottom-3 right-3 text-[10px] text-gray-400 font-medium">
                                {{ form.content.length }} characters
                            </div>
                        </div>
                        <p class="mt-2 text-[10px] text-gray-400 italic">
                            Pro-tip: Variables in <span class="text-primary font-bold">&lcub;&lcub; &rcub;&rcub;</span> will be automatically replaced with actual contact data.
                        </p>
                    </div>

                    <div class="pt-4 flex gap-3">
                        <button 
                            type="button"
                            @click="isModalOpen = false"
                            class="flex-1 bg-gray-50 text-gray-600 py-3 rounded-xl font-bold hover:bg-gray-100 transition-all"
                        >
                            Cancel
                        </button>
                        <button 
                            type="submit" 
                            :disabled="form.processing"
                            class="flex-[2] bg-primary text-white py-3 rounded-xl font-bold shadow-lg shadow-primary/20 hover:bg-primary-dark transition-all disabled:opacity-50"
                        >
                            {{ form.processing ? (isEditing ? 'Updating...' : 'Creating...') : (isEditing ? 'Update Template' : 'Create Template') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
