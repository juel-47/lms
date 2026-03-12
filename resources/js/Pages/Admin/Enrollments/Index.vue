<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { ref, watch, computed } from 'vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({
    enrollments: Object,
    courses: Array,
    stats: Object,
    filters: Object,
});

const searchParams = ref(props.filters || {});

const validLinks = computed(() => {
    return props.enrollments?.links?.filter(link => link.url) || [];
});

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
    }).format(amount || 0);
};

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
};

const getStatusBadge = (status) => {
    if (status === 'active') return 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20';
    if (status === 'completed') return 'bg-blue-500/10 text-blue-400 border border-blue-500/20';
    return 'bg-rose-500/10 text-rose-500 border border-rose-500/20';
};

const applyFilters = () => {
    router.get(route('admin.enrollments.index'), searchParams.value, {
        preserveState: true,
        preserveScroll: true
    });
};

watch(searchParams, () => {
    applyFilters();
}, { deep: true });
</script>

<template>
    <AdminLayout>
        <Head title="Enrollments" />

        <template #header>
            <h2 class="text-[18px] font-bold text-slate-100">Enrollments</h2>
        </template>
        <template #sub-header>
            <div class="text-[12px] text-slate-500 mt-px">Monitor student enrollments and revenue</div>
        </template>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-[#161d2e] border border-white/5 rounded-2xl p-5 relative overflow-hidden transition-all duration-300 hover:border-emerald-400/30 group">
                <div class="absolute -top-[30px] -right-[30px] w-[100px] h-[100px] rounded-full bg-emerald-500/5 group-hover:bg-emerald-500/10 transition-colors"></div>
                <div class="flex items-start justify-between mb-4">
                    <div class="w-[42px] h-[42px] rounded-xl bg-emerald-500/15 flex items-center justify-center text-lg shadow-inner">✅</div>
                </div>
                <div class="text-[28px] font-bold font-mono tracking-tighter mb-1 text-slate-100">{{ stats.total_enrollments || 0 }}</div>
                <div class="text-[12px] text-slate-500 font-medium">Total Enrollments</div>
            </div>

            <div class="bg-[#161d2e] border border-white/5 rounded-2xl p-5 relative overflow-hidden transition-all duration-300 hover:border-amber-400/30 group">
                <div class="absolute -top-[30px] -right-[30px] w-[100px] h-[100px] rounded-full bg-amber-500/5 group-hover:bg-amber-500/10 transition-colors"></div>
                <div class="flex items-start justify-between mb-4">
                    <div class="w-[42px] h-[42px] rounded-xl bg-amber-500/15 flex items-center justify-center text-lg shadow-inner">💰</div>
                </div>
                <div class="text-[28px] font-bold font-mono tracking-tighter mb-1 text-emerald-400">{{ formatCurrency(stats.total_revenue) }}</div>
                <div class="text-[12px] text-slate-500 font-medium">Total Revenue</div>
            </div>

            <div class="bg-[#161d2e] border border-white/5 rounded-2xl p-5 relative overflow-hidden transition-all duration-300 hover:border-blue-400/30 group">
                <div class="flex items-start justify-between mb-4">
                    <div class="w-[42px] h-[42px] rounded-xl bg-blue-500/15 flex items-center justify-center text-lg shadow-inner">📅</div>
                </div>
                <div class="text-[28px] font-bold font-mono tracking-tighter mb-1 text-slate-100">{{ stats.this_month || 0 }}</div>
                <div class="text-[12px] text-slate-500 font-medium">This Month Enrollments</div>
            </div>

            <div class="bg-[#161d2e] border border-white/5 rounded-2xl p-5 relative overflow-hidden transition-all duration-300 hover:border-purple-400/30 group">
                <div class="flex items-start justify-between mb-4">
                    <div class="w-[42px] h-[42px] rounded-xl bg-purple-500/15 flex items-center justify-center text-lg shadow-inner">📈</div>
                </div>
                <div class="text-[28px] font-bold font-mono tracking-tighter mb-1 text-emerald-400">{{ formatCurrency(stats.this_month_revenue) }}</div>
                <div class="text-[12px] text-slate-500 font-medium">This Month Revenue</div>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-[#161d2e] border border-white/5 rounded-2xl p-5 mb-6 shadow-sm">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-2">Course</label>
                    <div class="relative">
                        <select v-model="searchParams.course_id" class="w-full bg-[#0a0e1a]/50 border border-white/10 rounded-lg px-4 py-2 text-slate-300 text-[13px] focus:outline-none focus:border-blue-500/50 appearance-none">
                            <option value="">All Courses</option>
                            <option v-for="course in courses" :key="course.id" :value="course.id">
                                {{ course.title }}
                            </option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-2">Status</label>
                    <div class="relative">
                        <select v-model="searchParams.status" class="w-full bg-[#0a0e1a]/50 border border-white/10 rounded-lg px-4 py-2 text-slate-300 text-[13px] focus:outline-none focus:border-blue-500/50 appearance-none">
                            <option value="">All Status</option>
                            <option value="active">Active</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-2">Date From</label>
                    <input type="date" v-model="searchParams.date_from" class="w-full bg-[#0a0e1a]/50 border border-white/10 rounded-lg px-4 py-2 text-slate-300 text-[13px] focus:outline-none focus:border-blue-500/50 [color-scheme:dark]">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-2">Date To</label>
                    <input type="date" v-model="searchParams.date_to" class="w-full bg-[#0a0e1a]/50 border border-white/10 rounded-lg px-4 py-2 text-slate-300 text-[13px] focus:outline-none focus:border-blue-500/50 [color-scheme:dark]">
                </div>
            </div>
        </div>

        <!-- Enrollments Table -->
        <div class="bg-[#161d2e] border border-white/5 rounded-2xl overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#0a0e1a]/50 border-b border-white/5 text-[11px] uppercase tracking-wider text-slate-500 font-semibold">
                            <th class="px-5 py-4">Student</th>
                            <th class="px-5 py-4">Course</th>
                            <th class="px-5 py-4 text-right">Amount</th>
                            <th class="px-5 py-4">Date</th>
                            <th class="px-5 py-4">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="enrollment in enrollments?.data || enrollments" :key="enrollment.id" class="border-b border-white/5 hover:bg-[#1c2540] transition-colors last:border-0 group">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500/20 to-cyan-500/20 border border-blue-500/30 rounded-xl flex items-center justify-center text-blue-400 font-bold text-sm shadow-inner shrink-0 group-hover:from-blue-500/40 transition-colors">
                                        {{ enrollment.user?.name?.charAt(0).toUpperCase() || 'U' }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-[14px] text-slate-200 font-semibold truncate">{{ enrollment.user?.name || 'Unknown' }}</div>
                                        <div class="text-[12px] text-slate-500 truncate">{{ enrollment.user?.email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="text-[13px] text-slate-300 font-medium group-hover:text-blue-400 transition-colors">{{ enrollment.course?.title || 'Unknown' }}</div>
                                <div class="text-[11px] text-slate-500">{{ enrollment.course?.instructor?.name }}</div>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <span class="text-[14px] font-bold font-mono text-emerald-400">{{ formatCurrency(enrollment.amount_paid) }}</span>
                            </td>
                            <td class="px-5 py-4 text-[12px] text-slate-400 font-mono">
                                {{ formatDate(enrollment.created_at) }}
                            </td>
                            <td class="px-5 py-4">
                                <span :class="getStatusBadge(enrollment.status)" class="px-2.5 py-1 text-[10px] font-bold rounded-full uppercase tracking-wider">
                                    {{ enrollment.status || 'active' }}
                                </span>
                            </td>
                        </tr>
                        <tr v-if="!enrollments?.data || enrollments.data.length === 0">
                            <td colspan="5" class="px-5 py-8 text-center text-slate-500 text-[13px]">
                                No enrollments found.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div v-if="validLinks.length > 0" class="px-5 py-4 border-t border-white/5 bg-[#0a0e1a]/30 flex justify-center">
                <div class="flex gap-1.5">
                    <Link 
                        v-for="link in validLinks" 
                        :key="link.label"
                        :href="link.url"
                        v-html="link.label"
                        :class="[
                            'px-3 py-1.5 rounded-lg text-[12px] font-semibold transition-colors duration-200',
                            link.active ? 'bg-blue-600 text-white shadow-md' : 'bg-white/5 text-slate-400 hover:bg-white/10 hover:text-white'
                        ]"
                    />
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
