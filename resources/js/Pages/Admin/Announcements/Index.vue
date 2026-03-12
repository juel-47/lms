<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({
    announcements: Object,
    filters: Object,
});

const searchParams = ref(props.filters || {});

const validLinks = computed(() => {
    return props.announcements?.links?.filter(link => link.url) || [];
});

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
};

const getTypeClass = (type) => {
    if (type === 'general') return 'bg-blue-500/10 text-blue-400 border border-blue-500/20';
    if (type === 'course') return 'bg-purple-500/10 text-purple-400 border border-purple-500/20';
    if (type === 'promotion') return 'bg-amber-500/10 text-amber-500 border border-amber-500/20';
    return 'bg-slate-500/10 text-slate-400 border border-slate-500/20';
};

const handleFilterChange = () => {
    router.get(route('admin.announcements.index'), searchParams.value, {
        preserveState: true,
        preserveScroll: true
    });
};
</script>

<template>
    <AdminLayout>
        <Head title="Announcements" />

        <template #header>
            <h2 class="text-[18px] font-bold text-slate-100">Announcements</h2>
        </template>
        <template #sub-header>
            <div class="text-[12px] text-slate-500 mt-px">Send system-wide or course-specific updates</div>
        </template>
        <template #actions>
            <Link 
                :href="route('admin.announcements.create')"
                class="flex items-center gap-2 bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded-lg text-[13px] font-semibold transition-colors shadow-lg shadow-blue-500/20"
            >
                <span class="text-lg">📢</span> New Announcement
            </Link>
        </template>

        <!-- Filters -->
        <div class="bg-[#161d2e] border border-white/5 rounded-2xl p-5 mb-6 shadow-sm">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="relative">
                    <select 
                        v-model="searchParams.type" 
                        @change="handleFilterChange"
                        class="w-full bg-[#0a0e1a]/50 border border-white/10 rounded-lg px-4 py-2.5 text-slate-300 text-[13px] focus:outline-none focus:border-blue-500/50 appearance-none"
                    >
                        <option value="">All Types</option>
                        <option value="general">General</option>
                        <option value="course">Course</option>
                        <option value="promotion">Promotion</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </div>
                </div>
                <div class="relative">
                    <select 
                        v-model="searchParams.status" 
                        @change="handleFilterChange"
                        class="w-full bg-[#0a0e1a]/50 border border-white/10 rounded-lg px-4 py-2.5 text-slate-300 text-[13px] focus:outline-none focus:border-blue-500/50 appearance-none"
                    >
                        <option value="">All Statuses</option>
                        <option value="published">Published</option>
                        <option value="draft">Draft</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Announcements Table -->
        <div class="bg-[#161d2e] border border-white/5 rounded-2xl overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#0a0e1a]/50 border-b border-white/5 text-[11px] uppercase tracking-wider text-slate-500 font-semibold">
                            <th class="px-5 py-4">Title</th>
                            <th class="px-5 py-4">Type</th>
                            <th class="px-5 py-4">Course</th>
                            <th class="px-5 py-4">Author</th>
                            <th class="px-5 py-4 text-center">Status</th>
                            <th class="px-5 py-4 text-center">Date</th>
                            <th class="px-5 py-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="announcement in announcements?.data || announcements" :key="announcement.id" class="border-b border-white/5 hover:bg-[#1c2540] transition-colors last:border-0 group">
                            <td class="px-5 py-4">
                                <div class="text-[14px] font-semibold text-slate-200 group-hover:text-blue-400 transition-colors">{{ announcement.title }}</div>
                                <div class="text-[12px] text-slate-500 mt-0.5 max-w-xs break-words line-clamp-1">{{ announcement.content }}</div>
                            </td>
                            <td class="px-5 py-4">
                                <span :class="getTypeClass(announcement.type)" class="px-2.5 py-1 text-[10px] font-bold rounded-full uppercase tracking-wider">
                                    {{ announcement.type }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-[13px] text-slate-300 font-medium truncate max-w-[150px]">
                                {{ announcement.course?.title || 'System Wide' }}
                            </td>
                            <td class="px-5 py-4 text-[13px] text-slate-400 font-medium">
                                {{ announcement.user?.name || 'Admin' }}
                            </td>
                            <td class="px-5 py-4 text-center">
                                <span :class="{'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20': announcement.is_published, 'bg-slate-500/10 text-slate-400 border border-slate-500/20': !announcement.is_published}" class="px-2.5 py-1 text-[10px] font-bold rounded-full uppercase tracking-wider">
                                    {{ announcement.is_published ? 'Published' : 'Draft' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-center text-[12px] text-slate-400 font-mono">
                                {{ formatDate(announcement.created_at) }}
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-1.5">
                                    <Link 
                                        :href="route('admin.announcements.edit', announcement.id)"
                                        class="px-2.5 py-1.5 bg-blue-500/10 text-blue-400 hover:bg-blue-500 hover:text-white rounded border border-blue-500/20 text-[11px] font-bold transition-colors uppercase tracking-wide"
                                    >
                                        Edit
                                    </Link>
                                    <Link 
                                        v-if="!announcement.is_published"
                                        :href="route('admin.announcements.toggle', announcement.id)"
                                        method="patch"
                                        as="button"
                                        preserve-scroll
                                        class="px-2.5 py-1.5 bg-emerald-500/10 text-emerald-500 hover:bg-emerald-500 hover:text-white rounded border border-emerald-500/20 text-[11px] font-bold transition-colors uppercase tracking-wide"
                                    >
                                        PUB
                                    </Link>
                                    <Link 
                                        v-else
                                        :href="route('admin.announcements.toggle', announcement.id)"
                                        method="patch"
                                        as="button"
                                        preserve-scroll
                                        class="px-2.5 py-1.5 bg-amber-500/10 text-amber-500 hover:bg-amber-500 hover:text-white rounded border border-amber-500/20 text-[11px] font-bold transition-colors uppercase tracking-wide"
                                    >
                                        UNP
                                    </Link>
                                    <Link 
                                        :href="route('admin.announcements.destroy', announcement.id)"
                                        method="delete"
                                        as="button"
                                        preserve-scroll
                                        class="px-2.5 py-1.5 bg-rose-500/10 text-rose-500 hover:bg-rose-500 hover:text-white rounded border border-rose-500/20 text-[11px] font-bold transition-colors uppercase tracking-wide"
                                        title="Delete"
                                    >
                                        Del
                                    </Link>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!announcements?.data || announcements.data.length === 0">
                            <td colspan="7" class="px-5 py-8 text-center text-slate-500 text-[13px]">
                                No announcements found.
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
