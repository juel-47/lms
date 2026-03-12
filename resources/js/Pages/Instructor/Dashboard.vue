<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { ref } from 'vue';

const props = defineProps({
    stats: Object,
    recentEnrollments: Array,
    coursePerformance: Array
});

const todayStr = new Intl.DateTimeFormat('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }).format(new Date());

const formatMoney = (amount) => {
    return new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' }).format(amount || 0);
};
</script>

<template>
    <AdminLayout>
        <Head title="Instructor Dashboard" />

        <template #header>
            <h2 class="text-[18px] font-bold text-slate-100">Instructor Dashboard</h2>
        </template>
        <template #sub-header>
            <div class="text-[12px] text-slate-500 mt-px">{{ todayStr }}</div>
        </template>

        <!-- Welcome Banner -->
        <div class="mb-6">
            <div class="text-[22px] font-bold text-slate-100">
                Welcome back, <span class="text-blue-500">{{ $page.props.auth.user.name.split(' ')[0] }}</span> 🎓
            </div>
            <div class="text-[12px] text-slate-500 mt-1">Manage your courses and track your students' progress.</div>
        </div>

        <!-- STAT CARDS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            
            <!-- Courses Card -->
            <div class="bg-[#161d2e] border border-white/5 rounded-2xl p-5 relative overflow-hidden transition-all duration-300 hover:border-blue-400/30 group">
                <div class="flex items-start justify-between mb-4">
                    <div class="w-[42px] h-[42px] rounded-xl bg-blue-500/15 flex items-center justify-center text-lg shadow-inner">📚</div>
                </div>
                <div class="text-[28px] font-bold font-mono tracking-tighter mb-1 text-slate-100">{{ stats.total_courses || 0 }}</div>
                <div class="text-[12px] text-slate-500 font-medium">My Courses</div>
            </div>

            <!-- Students Card -->
            <div class="bg-[#161d2e] border border-white/5 rounded-2xl p-5 relative overflow-hidden transition-all duration-300 hover:border-purple-400/30 group">
                <div class="flex items-start justify-between mb-4">
                    <div class="w-[42px] h-[42px] rounded-xl bg-purple-500/15 flex items-center justify-center text-lg shadow-inner">👥</div>
                </div>
                <div class="text-[28px] font-bold font-mono tracking-tighter mb-1 text-slate-100">{{ stats.total_students || 0 }}</div>
                <div class="text-[12px] text-slate-500 font-medium">Total Students</div>
            </div>

            <!-- Rating Card -->
            <div class="bg-[#161d2e] border border-white/5 rounded-2xl p-5 relative overflow-hidden transition-all duration-300 hover:border-emerald-400/30 group">
                <div class="flex items-start justify-between mb-4">
                    <div class="w-[42px] h-[42px] rounded-xl bg-emerald-500/15 flex items-center justify-center text-lg shadow-inner">⭐</div>
                </div>
                <div class="text-[28px] font-bold font-mono tracking-tighter mb-1 text-slate-100">{{ stats.average_rating ? stats.average_rating.toFixed(1) : '0.0' }}</div>
                <div class="text-[12px] text-slate-500 font-medium">Average Rating</div>
            </div>

            <!-- Earnings Card -->
            <div class="bg-[#161d2e] border border-white/5 rounded-2xl p-5 relative overflow-hidden transition-all duration-300 hover:border-amber-400/30 group">
                <div class="flex items-start justify-between mb-4">
                    <div class="w-[42px] h-[42px] rounded-xl bg-amber-500/15 flex items-center justify-center text-lg shadow-inner">💰</div>
                </div>
                <div class="text-[28px] font-bold font-mono tracking-tighter mb-1 text-slate-100">{{ formatMoney(stats.total_earnings) }}</div>
                <div class="text-[12px] text-slate-500 font-medium">Total Earnings</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Course Performance -->
            <div class="bg-[#161d2e] border border-white/5 rounded-2xl overflow-hidden">
                <div class="px-5 py-4 border-b border-white/5">
                    <div class="text-[14px] font-bold text-slate-100">Course Performance</div>
                </div>
                <div class="p-0">
                    <div v-for="course in coursePerformance" :key="course.id" class="flex items-center gap-3 px-5 py-4 border-b border-white/5 hover:bg-[#1c2540] transition-colors last:border-0">
                        <div class="flex-1 min-w-0">
                            <div class="text-[13px] font-semibold text-slate-200 truncate">{{ course.title }}</div>
                            <div class="text-[11px] text-slate-500 mt-0.5">{{ course.enrollments_count }} Enrollments</div>
                        </div>
                        <div class="text-right shrink-0">
                            <Link :href="route('instructor.courses.edit', course.id)" class="text-[11px] text-blue-400 font-semibold hover:underline">Edit</Link>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Enrollments -->
            <div class="bg-[#161d2e] border border-white/5 rounded-2xl overflow-hidden">
                <div class="px-5 py-4 border-b border-white/5">
                    <div class="text-[14px] font-bold text-slate-100">Recent Student Enrollments</div>
                </div>
                <div class="p-0">
                    <div v-for="enrollment in recentEnrollments" :key="enrollment.id" class="flex items-center gap-3 px-5 py-4 border-b border-white/5 hover:bg-[#1c2540] transition-colors last:border-0">
                        <div class="w-8 h-8 rounded-lg bg-blue-500/20 text-blue-400 flex items-center justify-center text-sm font-bold">
                            {{ enrollment.user.name.charAt(0) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-[13px] font-semibold text-slate-200 truncate">{{ enrollment.user.name }}</div>
                            <div class="text-[11px] text-slate-500 mt-0.5">Enrolled in: {{ enrollment.course.title }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
