<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({
    quizzes: Object,
    courses: Array,
    filters: Object,
});

const searchParams = ref(props.filters || {});

const validLinks = computed(() => {
    return props.quizzes?.links?.filter(link => link.url) || [];
});

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
};

const handleFilterChange = () => {
    router.get(route('admin.quizzes.index'), searchParams.value, {
        preserveState: true,
        preserveScroll: true
    });
};

const getStatusBadge = (status) => {
    if (status === 'published') return 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20';
    return 'bg-slate-500/10 text-slate-400 border border-slate-500/20';
};
</script>

<template>
    <AdminLayout>
        <Head title="Quizzes" />

        <template #header>
            <h2 class="text-[18px] font-bold text-slate-100">Quiz Management</h2>
        </template>
        <template #sub-header>
            <div class="text-[12px] text-slate-500 mt-px">Manage course assessments and track performance</div>
        </template>
        <template #actions>
            <Link 
                :href="route('admin.courses.index')"
                class="flex items-center gap-2 bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded-lg text-[13px] font-semibold transition-colors shadow-lg shadow-blue-500/20"
            >
                <span class="text-lg">➕</span> Add Quiz to Course
            </Link>
        </template>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-[#161d2e] border border-white/5 rounded-2xl p-5 relative overflow-hidden transition-all duration-300 hover:border-blue-400/30 group">
                <div class="absolute -top-[30px] -right-[30px] w-[100px] h-[100px] rounded-full bg-blue-500/5 group-hover:bg-blue-500/10 transition-colors"></div>
                <div class="flex items-start justify-between mb-4">
                    <div class="w-[42px] h-[42px] rounded-xl bg-blue-500/15 flex items-center justify-center text-lg shadow-inner">📝</div>
                </div>
                <div class="text-[28px] font-bold font-mono tracking-tighter mb-1 text-slate-100">{{ quizzes.total || 0 }}</div>
                <div class="text-[12px] text-slate-500 font-medium">Total Quizzes</div>
            </div>

            <div class="bg-[#161d2e] border border-white/5 rounded-2xl p-5 relative overflow-hidden transition-all duration-300 hover:border-emerald-400/30 group">
                <div class="flex items-start justify-between mb-4">
                    <div class="w-[42px] h-[42px] rounded-xl bg-emerald-500/15 flex items-center justify-center text-lg shadow-inner">✅</div>
                </div>
                <div class="text-[28px] font-bold font-mono tracking-tighter mb-1 text-emerald-400">{{ quizzes.data?.filter(q => q.is_published).length || 0 }}</div>
                <div class="text-[12px] text-slate-500 font-medium">Published Quizzes</div>
            </div>

            <div class="bg-[#161d2e] border border-white/5 rounded-2xl p-5 relative overflow-hidden transition-all duration-300 hover:border-purple-400/30 group">
                <div class="flex items-start justify-between mb-4">
                    <div class="w-[42px] h-[42px] rounded-xl bg-purple-500/15 flex items-center justify-center text-lg shadow-inner">❓</div>
                </div>
                <div class="text-[28px] font-bold font-mono tracking-tighter mb-1 text-slate-100">{{ quizzes.data?.reduce((sum, q) => sum + (q.questions_count || 0), 0) || 0 }}</div>
                <div class="text-[12px] text-slate-500 font-medium">Total Questions</div>
            </div>

            <div class="bg-[#161d2e] border border-white/5 rounded-2xl p-5 relative overflow-hidden transition-all duration-300 hover:border-amber-400/30 group">
                <div class="flex items-start justify-between mb-4">
                    <div class="w-[42px] h-[42px] rounded-xl bg-amber-500/15 flex items-center justify-center text-lg shadow-inner">🎓</div>
                </div>
                <div class="text-[28px] font-bold font-mono tracking-tighter mb-1 text-amber-400">{{ quizzes.data?.reduce((sum, q) => sum + (q.attempts_count || 0), 0) || 0 }}</div>
                <div class="text-[12px] text-slate-500 font-medium">Total Attempts</div>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-[#161d2e] border border-white/5 rounded-2xl p-5 mb-6 shadow-sm">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <input 
                        type="text" 
                        v-model="searchParams.search" 
                        @change="handleFilterChange"
                        @keyup.enter="handleFilterChange"
                        placeholder="Search quiz title..."
                        class="w-full bg-[#0a0e1a]/50 border border-white/10 rounded-lg px-4 py-2.5 text-slate-300 text-[13px] focus:outline-none focus:border-blue-500/50"
                    >
                </div>
                <div class="relative">
                    <select 
                        v-model="searchParams.course_id" 
                        @change="handleFilterChange"
                        class="w-full bg-[#0a0e1a]/50 border border-white/10 rounded-lg px-4 py-2.5 text-slate-300 text-[13px] focus:outline-none focus:border-blue-500/50 appearance-none"
                    >
                        <option value="">All Courses</option>
                        <option v-for="course in courses" :key="course.id" :value="course.id">
                            {{ course.title }}
                        </option>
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
                        <option value="">All Status</option>
                        <option value="published">Published</option>
                        <option value="draft">Draft</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quizzes Table -->
        <div class="bg-[#161d2e] border border-white/5 rounded-2xl overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#0a0e1a]/50 border-b border-white/5 text-[11px] uppercase tracking-wider text-slate-500 font-semibold">
                            <th class="px-5 py-4">Quiz Title</th>
                            <th class="px-5 py-4">Course</th>
                            <th class="px-5 py-4 text-center">Questions</th>
                            <th class="px-5 py-4 text-center">Pass Score</th>
                            <th class="px-5 py-4 text-center">Attempts</th>
                            <th class="px-5 py-4 text-center">Status</th>
                            <th class="px-5 py-4 text-center">Date</th>
                            <th class="px-5 py-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="quiz in quizzes?.data || quizzes" :key="quiz.id" class="border-b border-white/5 hover:bg-[#1c2540] transition-colors last:border-0 group">
                            <td class="px-5 py-4">
                                <div class="text-[14px] font-semibold text-slate-200 group-hover:text-amber-400 transition-colors">{{ quiz.title }}</div>
                                <div class="text-[12px] text-slate-500 mt-0.5 line-clamp-1">{{ quiz.description?.substring(0, 50) }}...</div>
                            </td>
                            <td class="px-5 py-4 text-[13px] text-slate-300 font-medium">
                                {{ quiz.course?.title || 'Unknown' }}
                            </td>
                            <td class="px-5 py-4 text-center">
                                <span class="bg-blue-500/10 text-blue-400 border border-blue-500/20 px-2.5 py-1 rounded-full text-[11px] font-bold">
                                    {{ quiz.questions_count || 0 }} Qs
                                </span>
                            </td>
                            <td class="px-5 py-4 text-center text-[13px] font-mono text-slate-200 font-bold">
                                {{ quiz.pass_score || 0 }}%
                            </td>
                            <td class="px-5 py-4 text-center text-[13px] text-slate-400 font-mono">
                                {{ quiz.attempts_count || 0 }}
                            </td>
                            <td class="px-5 py-4 text-center">
                                <span :class="getStatusBadge(quiz.is_published ? 'published' : 'draft')" class="px-2.5 py-1 text-[10px] font-bold rounded-full uppercase tracking-wider">
                                    {{ quiz.is_published ? 'Published' : 'Draft' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-center text-[12px] text-slate-400 font-mono">
                                {{ formatDate(quiz.created_at) }}
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-1.5">
                                    <Link 
                                        :href="route('admin.quizzes.edit', quiz.id)"
                                        class="px-2.5 py-1.5 bg-blue-500/10 text-blue-400 hover:bg-blue-500 hover:text-white rounded border border-blue-500/20 text-[11px] font-bold transition-colors uppercase tracking-wide"
                                    >
                                        Edit
                                    </Link>
                                    <Link 
                                        v-if="!quiz.is_published"
                                        :href="route('admin.quizzes.publish', quiz.id)"
                                        method="patch"
                                        as="button"
                                        preserve-scroll
                                        class="px-2.5 py-1.5 bg-emerald-500/10 text-emerald-500 hover:bg-emerald-500 hover:text-white rounded border border-emerald-500/20 text-[11px] font-bold transition-colors uppercase tracking-wide"
                                    >
                                        PUB
                                    </Link>
                                    <Link 
                                        v-else
                                        :href="route('admin.quizzes.unpublish', quiz.id)"
                                        method="patch"
                                        as="button"
                                        preserve-scroll
                                        class="px-2.5 py-1.5 bg-amber-500/10 text-amber-500 hover:bg-amber-500 hover:text-white rounded border border-amber-500/20 text-[11px] font-bold transition-colors uppercase tracking-wide"
                                    >
                                        UNP
                                    </Link>
                                    <Link 
                                        :href="route('admin.quizzes.destroy', quiz.id)"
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
                        <tr v-if="!quizzes?.data || quizzes.data.length === 0">
                            <td colspan="8" class="px-5 py-8 text-center text-slate-500 text-[13px]">
                                No quizzes found. Create a quiz from the course curriculum.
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
