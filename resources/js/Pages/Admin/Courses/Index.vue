<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    courses: Object,
    filters: Object,
});

const filters = ref({
    status: props.filters?.status || '',
});

const handleFilter = () => {
    router.get(route('admin.courses.index'), { status: filters.value.status }, {
        preserveState: true,
        preserveScroll: true,
        replace: true
    });
};

const deleteCourse = (id) => {
    if (confirm('Are you sure you want to delete this course?')) {
        router.delete(route('admin.courses.destroy', id), { preserveScroll: true });
    }
};

const getStatusBadge = (status) => {
    if (status === 'published') return 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20';
    if (status === 'pending') return 'bg-amber-500/10 text-amber-500 border border-amber-500/20';
    if (status === 'draft') return 'bg-slate-500/10 text-slate-400 border border-slate-500/20';
    return 'bg-rose-500/10 text-rose-500 border border-rose-500/20';
};
</script>

<template>
    <AdminLayout>
        <Head title="Manage Courses" />

        <template #header>
            <h2 class="text-[18px] font-bold text-slate-100">Manage Courses</h2>
        </template>
        <template #sub-header>
            <div class="text-[12px] text-slate-500 mt-px">View, edit or create new courses</div>
        </template>

        <template #actions>
            <div class="flex items-center gap-3">
                <!-- Filters -->
                <div class="flex items-center gap-2 mr-4 bg-[#161d2e] border border-white/5 rounded-lg px-2 overflow-hidden">
                    <select 
                        v-model="filters.status" 
                        @change="handleFilter"
                        class="bg-transparent border-0 text-[12px] text-slate-400 focus:ring-0 cursor-pointer py-2 pl-2 pr-8"
                    >
                        <option value="">All Status</option>
                        <option value="draft">Draft</option>
                        <option value="pending">Pending</option>
                        <option value="published">Published</option>
                    </select>
                </div>

                <Link 
                    :href="route('admin.courses.create')" 
                    class="flex items-center gap-2 bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded-lg text-[13px] font-semibold transition-colors shadow-lg shadow-blue-500/20"
                >
                    <span class="text-lg">➕</span> Create Course
                </Link>
            </div>
        </template>

        <div class="bg-[#161d2e] border border-white/5 rounded-2xl overflow-hidden shadow-sm mt-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#0a0e1a]/50 border-b border-white/5 text-[11px] uppercase tracking-wider text-slate-500 font-semibold">
                            <th class="px-5 py-4">Course</th>
                            <th class="px-5 py-4">Instructor</th>
                            <th class="px-5 py-4">Category</th>
                            <th class="px-5 py-4 text-right">Price</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-5 py-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="course in courses?.data || courses" :key="course.id" class="border-b border-white/5 hover:bg-[#1c2540] transition-colors last:border-0 group">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <img 
                                        v-if="course.thumbnail_url" 
                                        :src="course.thumbnail_url" 
                                        :alt="course.title"
                                        class="w-12 h-10 rounded-lg object-cover shadow-inner shrink-0"
                                    >
                                    <div v-else class="w-12 h-10 bg-slate-800 rounded-lg flex items-center justify-center shrink-0 border border-white/5">
                                        <span class="text-xl">📚</span>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-[14px] text-slate-200 font-semibold truncate group-hover:text-blue-400 transition-colors">{{ course.title }}</p>
                                        <p class="text-[12px] text-slate-500 truncate mt-0.5">{{ course.slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-[13px] text-slate-400 font-medium">
                                {{ course.instructor?.name || 'N/A' }}
                            </td>
                            <td class="px-5 py-4">
                                <span class="bg-gray-800 border border-white/5 px-2.5 py-1 rounded-md text-[11px] text-slate-300">
                                    {{ course.category?.name || 'Uncategorized' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <span class="text-[14px] font-bold font-mono text-emerald-400">${{ Number(course.price).toFixed(2) }}</span>
                            </td>
                            <td class="px-5 py-4">
                                <span :class="getStatusBadge(course.status)" class="px-2.5 py-1 text-[10px] font-bold rounded-full uppercase tracking-wider">
                                    {{ course.status || 'draft' }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <Link 
                                        :href="route('admin.courses.curriculum', course.id)" 
                                        class="w-8 h-8 rounded-lg bg-purple-500/10 text-purple-400 hover:bg-purple-500 hover:text-white flex items-center justify-center transition-colors border border-purple-500/20"
                                        title="Curriculum"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    </Link>
                                    <Link 
                                        :href="route('admin.courses.edit', course.id)" 
                                        class="w-8 h-8 rounded-lg bg-blue-500/10 text-blue-400 hover:bg-blue-500 hover:text-white flex items-center justify-center transition-colors border border-blue-500/20"
                                        title="Edit"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                    </Link>
                                    <button 
                                        @click="deleteCourse(course.id)" 
                                        class="w-8 h-8 rounded-lg bg-rose-500/10 text-rose-500 hover:bg-rose-500 hover:text-white flex items-center justify-center transition-colors border border-rose-500/20"
                                        title="Delete"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!courses || (courses.data && courses.data.length === 0) || courses.length === 0">
                            <td colspan="6" class="px-5 py-8 text-center text-slate-500 text-[13px]">
                                No courses found. Click on "Create Course" to add one.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination (if links exist) -->
            <div v-if="courses?.links?.length > 3" class="px-5 py-4 border-t border-white/5 bg-[#0a0e1a]/30 flex items-center justify-between">
                <!-- Add pagination component here if needed based on Inertia link objects -->
            </div>
        </div>
    </AdminLayout>
</template>
