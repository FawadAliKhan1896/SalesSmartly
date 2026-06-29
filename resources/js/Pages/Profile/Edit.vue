<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { 
    User, 
    Mail, 
    Lock,
    Save
} from 'lucide-vue-next';

const props = defineProps({
    user: Object,
});

const form = useForm({
    name: props.user.name,
    email: props.user.email,
    current_password: '',
    new_password: '',
    new_password_confirmation: '',
});

const updateProfile = () => {
    form.patch(route('profile.update'), {
        preserveScroll: true,
        onSuccess: () => form.reset('current_password', 'new_password', 'new_password_confirmation'),
    });
};
</script>

<template>
    <Head title="Profile" />

    <AuthenticatedLayout>
        <div class="p-6 lg:p-8">
            <h1 class="text-2xl font-display font-bold text-gray-900 mb-8">Your Profile</h1>

            <div class="max-w-2xl">
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 lg:p-8">
                    <form @submit.prevent="updateProfile" class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Full Name</label>
                            <div class="relative">
                                <User class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" />
                                <input 
                                    v-model="form.name"
                                    type="text" 
                                    class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 outline-none transition-all"
                                >
                            </div>
                            <p v-if="form.errors.name" class="mt-1 text-xs text-red-600">{{ form.errors.name }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Address</label>
                            <div class="relative">
                                <Mail class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" />
                                <input 
                                    v-model="form.email"
                                    type="email" 
                                    class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 outline-none transition-all"
                                >
                            </div>
                            <p v-if="form.errors.email" class="mt-1 text-xs text-red-600">{{ form.errors.email }}</p>
                        </div>

                        <div class="pt-6 border-t border-gray-50">
                            <h3 class="text-sm font-bold text-gray-900 mb-4">Change Password</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Current Password</label>
                                    <input 
                                        v-model="form.current_password"
                                        type="password" 
                                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 outline-none transition-all"
                                    >
                                    <p v-if="form.errors.current_password" class="mt-1 text-xs text-red-600">{{ form.errors.current_password }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">New Password</label>
                                    <input 
                                        v-model="form.new_password"
                                        type="password" 
                                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 outline-none transition-all"
                                    >
                                    <p v-if="form.errors.new_password" class="mt-1 text-xs text-red-600">{{ form.errors.new_password }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Confirm New Password</label>
                                    <input 
                                        v-model="form.new_password_confirmation"
                                        type="password" 
                                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 outline-none transition-all"
                                    >
                                </div>
                            </div>
                        </div>

                        <div class="pt-4">
                            <button 
                                type="submit"
                                :disabled="form.processing"
                                class="inline-flex items-center gap-2 bg-primary text-white px-6 py-2.5 rounded-xl font-bold shadow-lg shadow-primary/20 hover:bg-primary-dark transition-all disabled:opacity-50"
                            >
                                <Save class="w-5 h-5" />
                                {{ form.processing ? 'Saving...' : 'Save Changes' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
