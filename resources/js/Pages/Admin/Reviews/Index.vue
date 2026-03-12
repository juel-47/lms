<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({
    reviews: Object,
    filters: Object,
});

const searchParams = ref(props.filters || {});

const validLinks = computed(() => {
    return props.reviews?.links?.filter(link => link.url) || [];
});

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
};

const getRatingStars = (rating) => {
    return '★'.repeat(rating) + '☆'.repeat(5 - rating);
};

const getStatusBadge = (status) => {
    if (status === 'approved') return 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20';
    if (status === 'rejected') return 'bg-rose-500/10 text-rose-500 border border-rose-500/20';
    return 'bg-amber-500/10 text-amber-500 border border-amber-500/20';
};

const applyFilters = () => {
    router.get(route('admin.reviews.index'), searchParams.value, {
        preserveState: true,
        preserveScroll: true
    });
};
</script>

<template>
    <AdminLayout>
        <Head title="Reviews" />

        <template #header>
            <h2 class="text-[18px] font-bold text-slate-100">Reviews Management</h2>
        </template>
        <template #sub-header>
            <div class="text-[12px] text-slate-500 mt-px">Moderate feedback from your students</div>
        </template>

        <!-- Filters -->
        <div class="bg-[#161d2e] border border-white/5 rounded-2xl p-5 mb-6 shadow-sm">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <div class="relative">
                        <input 
                            type="text" 
                            v-model="searchParams.search" 
                            @change="applyFilters"
                            @keyup.enter="applyFilters"
                            placeholder="Search by course or student name..."
                            class="w-full bg-[#0a0e1a]/50 border border-white/10 rounded-lg pl-10 pr-4 py-2.5 text-slate-300 text-[13px] focus:outline-none focus:border-blue-500/50"
                        >
                        <svg class="absolute left-3.5 top-3 w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    </div>
                </div>
                <div>
                    <div class="relative">
                        <select 
                            v-model="searchParams.status" 
                            @change="applyFilters"
                            class="w-full bg-[#0a0e1a]/50 border border-white/10 rounded-lg px-4 py-2.5 text-slate-300 text-[13px] focus:outline-none focus:border-blue-500/50 appearance-none"
                        >
                            <option value="">All Statuses</option>
                            <option value="pending">Pending Review</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reviews Table -->
        <div class="bg-[#161d2e] border border-white/5 rounded-2xl overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#0a0e1a]/50 border-b border-white/5 text-[11px] uppercase tracking-wider text-slate-500 font-semibold">
                            <th class="px-5 py-4">Student</th>
                            <th class="px-5 py-4">Course</th>
                            <th class="px-5 py-4">Rating</th>
                            <th class="px-5 py-4">Comment</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-5 py-4 text-center">Date</th>
                            <th class="px-5 py-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="review in reviews?.data || reviews" :key="review.id" class="border-b border-white/5 hover:bg-[#1c2540] transition-colors last:border-0 group">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 bg-purple-500/10 border border-purple-500/20 rounded-full flex items-center justify-center text-purple-400 font-bold text-[13px] shrink-0">
                                        {{ review.user?.name?.charAt(0).toUpperCase() || 'U' }}
                                    </div>
                                    <div class="text-[13px] font-semibold text-slate-200">{{ review.user?.name || 'Unknown' }}</div>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="text-[13px] text-slate-300 font-medium line-clamp-2" :title="review.course?.title">{{ review.course?.title || 'Unknown' }}</div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="text-amber-400 text-[15px] tracking-widest">{{ getRatingStars(review.rating) }}</div>
                                <div class="text-[11px] font-mono text-slate-500 mt-0.5">{{ review.rating }}/5</div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="text-[12px] text-slate-400 max-w-xs break-words line-clamp-2" :title="review.comment">{{ review.comment || 'No comment provided' }}</div>
                            </td>
                            <td class="px-5 py-4">
                                <span :class="getStatusBadge(review.status)" class="px-2.5 py-1 text-[10px] font-bold rounded-full uppercase tracking-wider">
                                    {{ review.status || 'pending' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-center text-[12px] text-slate-400 font-mono">
                                {{ formatDate(review.created_at) }}
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-1.5">
                                    <Link 
                                        v-if="review.status === 'pending'"
                                        :href="route('admin.reviews.approve', review.id)"
                                        method="patch"
                                        as="button"
                                        preserve-scroll
                                        class="px-2.5 py-1.5 bg-emerald-500/10 text-emerald-500 hover:bg-emerald-500 hover:text-white rounded border border-emerald-500/20 text-[11px] font-bold transition-colors uppercase tracking-wide"
                                    >
                                        Approve
                                    </Link>
                                    <Link 
                                        v-if="review.status === 'pending'"
                                        :href="route('admin.reviews.reject', review.id)"
                                        method="patch"
                                        as="button"
                                        preserve-scroll
                                        class="px-2.5 py-1.5 bg-rose-500/10 text-rose-500 hover:bg-rose-500 hover:text-white rounded border border-rose-500/20 text-[11px] font-bold transition-colors uppercase tracking-wide"
                                    >
                                        Reject
                                    </Link>
                                    <Link 
                                        :href="route('admin.reviews.destroy', review.id)"
                                        method="delete"
                                        as="button"
                                        preserve-scroll
                                        class="px-2.5 py-1.5 bg-slate-500/10 text-slate-400 hover:bg-slate-500 hover:text-white rounded border border-white/10 text-[11px] font-bold transition-colors uppercase tracking-wide"
                                        title="Delete Permanently"
                                    >
                                        Del
                                    </Link>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!reviews?.data || reviews.data.length === 0">
                            <td colspan="7" class="px-5 py-8 text-center text-slate-500 text-[13px]">
                                No reviews found.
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
