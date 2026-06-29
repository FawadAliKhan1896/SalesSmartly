<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { 
    BarChart3, 
    TrendingUp, 
    Users, 
    MessageSquare,
    ArrowUpRight,
    ArrowDownRight,
    Calendar,
    Download
} from 'lucide-vue-next';

const props = defineProps({
    dailyMessages: Array,
    stats: Object,
});

</script>

<template>
    <Head title="Analytics" />

    <AuthenticatedLayout>
        <div class="p-6 lg:p-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-2xl font-display font-bold text-gray-900">Analytics Overview</h1>
                    <p class="text-gray-500">Track your performance and sales communication metrics.</p>
                </div>
                <div class="flex items-center gap-2">
                    <button class="inline-flex items-center gap-2 bg-white border border-gray-100 px-4 py-2 rounded-xl text-sm font-semibold text-gray-600 hover:bg-gray-50 transition-all">
                        <Calendar class="w-4 h-4" />
                        Last 7 Days
                    </button>
                    <button class="inline-flex items-center gap-2 bg-primary text-white px-4 py-2 rounded-xl text-sm font-semibold shadow-lg shadow-primary/20 hover:bg-primary-dark transition-all">
                        <Download class="w-4 h-4" />
                        Export Report
                    </button>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Total Messages</p>
                    <div class="flex items-end justify-between">
                        <h3 class="text-2xl font-bold text-gray-900">{{ stats.total_messages }}</h3>
                        <span class="flex items-center text-xs font-bold text-green-600 bg-green-50 px-2 py-0.5 rounded-full">
                            <ArrowUpRight class="w-3 h-3" /> +12%
                        </span>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Total Contacts</p>
                    <div class="flex items-end justify-between">
                        <h3 class="text-2xl font-bold text-gray-900">{{ stats.total_contacts }}</h3>
                        <span class="flex items-center text-xs font-bold text-green-600 bg-green-50 px-2 py-0.5 rounded-full">
                            <ArrowUpRight class="w-3 h-3" /> +5%
                        </span>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Conversion Rate</p>
                    <div class="flex items-end justify-between">
                        <h3 class="text-2xl font-bold text-gray-900">{{ stats.conversion_rate }}%</h3>
                        <span class="flex items-center text-xs font-bold text-red-600 bg-red-50 px-2 py-0.5 rounded-full">
                            <ArrowDownRight class="w-3 h-3" /> -1%
                        </span>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Active Chats</p>
                    <div class="flex items-end justify-between">
                        <h3 class="text-2xl font-bold text-gray-900">{{ stats.active_conversations }}</h3>
                        <span class="flex items-center text-xs font-bold text-green-600 bg-green-50 px-2 py-0.5 rounded-full">
                            <ArrowUpRight class="w-3 h-3" /> +8%
                        </span>
                    </div>
                </div>
            </div>

            <!-- Simple Chart Visualization -->
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-lg font-bold text-gray-900">Message Volume</h2>
                    <div class="flex items-center gap-4">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 bg-primary rounded-full"></span>
                            <span class="text-xs text-gray-500">Inbound</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 bg-gray-200 rounded-full"></span>
                            <span class="text-xs text-gray-500">Outbound</span>
                        </div>
                    </div>
                </div>
                
                <div class="h-64 flex items-end gap-4 lg:gap-8">
                    <div v-for="day in dailyMessages" :key="day.name" class="flex-1 flex flex-col items-center gap-2">
                        <div class="w-full bg-primary/10 rounded-t-lg relative group transition-all" :style="{ height: (day.total * 5) + 'px' }">
                            <div class="absolute -top-10 left-1/2 -translate-x-1/2 bg-gray-900 text-white text-[10px] font-bold px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity">
                                {{ day.total }} msg
                            </div>
                            <div class="w-full bg-primary rounded-t-lg absolute bottom-0 transition-all" :style="{ height: '60%' }"></div>
                        </div>
                        <span class="text-[10px] font-bold text-gray-400 uppercase">{{ day.name }}</span>
                    </div>
                    <div v-if="dailyMessages.length === 0" class="w-full h-full flex flex-col items-center justify-center text-gray-400">
                        <BarChart3 class="w-12 h-12 mb-2 opacity-20" />
                        <p class="text-sm">No data available for the selected period.</p>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
