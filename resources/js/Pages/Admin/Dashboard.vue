<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { ref, computed } from 'vue';

const props = defineProps({
    stats: Object,
    topCourses: Array,
    recentEnrollments: Array,
    recentReviews: Array,
    monthlyEnrollments: Object,
});

const currentPeriod = ref('Month'); // Week, Month, Year
const showAlert = ref(true);

const pendingReviewsCount = computed(() => {
    return props.stats?.pending_reviews || 0;
});

// Format currency
const formatMoney = (amount) => {
    return new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' }).format(amount || 0);
};

// Date formatting
const todayStr = new Intl.DateTimeFormat('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }).format(new Date());
</script>

<template>
    <AdminLayout>
        <Head title="Admin Dashboard" />

        <template #header>
            <h2 class="text-[18px] font-bold text-slate-100">Dashboard</h2>
        </template>
        <template #sub-header>
            <div class="text-[12px] text-slate-500 mt-px">{{ todayStr }}</div>
        </template>

        <!-- Date Banner -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <div class="text-[22px] font-bold text-slate-100">
                    Good morning, <span class="text-blue-500">{{ $page.props.auth.user.name.split(' ')[0] }}</span> 👋
                </div>
                <div class="text-[12px] text-slate-500 mt-1">Here's what's happening with your platform today</div>
            </div>
            <div class="flex gap-1 bg-[#161d2e] border border-white/5 rounded-xl p-1 shrink-0">
                <button 
                    v-for="period in ['Week', 'Month', 'Year']" 
                    :key="period"
                    @click="currentPeriod = period"
                    :class="[
                        'px-3.5 py-1.5 rounded-lg text-[12px] font-semibold transition-all duration-200 outline-none focus:outline-none',
                        currentPeriod === period ? 'bg-blue-500 text-white shadow-md' : 'text-slate-500 hover:text-slate-300'
                    ]"
                >
                    {{ period }}
                </button>
            </div>
        </div>

        <!-- Alert Bar -->
        <div v-if="showAlert && pendingReviewsCount > 0" class="flex items-center gap-3 bg-amber-500/10 border border-amber-500/20 rounded-xl px-4 py-3 mb-6 animate-fade-in">
            <span class="text-base">⚠️</span>
            <span class="flex-1 text-[13px] text-slate-300">
                <strong class="text-amber-500">{{ pendingReviewsCount }} reviews</strong> are pending approval. Check them in the Reviews section.
            </span>
            <button @click="showAlert = false" class="text-slate-500 hover:text-slate-300 text-lg leading-none cursor-pointer">&times;</button>
        </div>

        <!-- STAT CARDS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            
            <!-- Courses Card -->
            <Link :href="route('admin.courses.index')" class="bg-[#161d2e] border border-white/5 rounded-2xl p-5 relative overflow-hidden transition-all duration-300 hover:border-blue-400/30 hover:-translate-y-0.5 group">
                <div class="absolute -top-[30px] -right-[30px] w-[100px] h-[100px] rounded-full bg-blue-500/5 group-hover:bg-blue-500/10 transition-colors"></div>
                <div class="flex items-start justify-between mb-4">
                    <div class="w-[42px] h-[42px] rounded-xl bg-blue-500/15 flex items-center justify-center text-lg shadow-inner">📚</div>
                    <div class="flex items-center gap-1 text-[11px] font-semibold px-2 py-1 rounded-full bg-emerald-500/10 text-emerald-500 font-mono">↑ 12%</div>
                </div>
                <div class="text-[28px] font-bold font-mono tracking-tighter mb-1 text-slate-100">{{ stats.total_courses || 0 }}</div>
                <div class="text-[12px] text-slate-500 font-medium">Total Courses</div>
                <div class="mt-3 pt-3 border-t border-white/5 flex gap-3 text-[11px] text-slate-400">
                    <span class="flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span><span class="text-slate-200 font-semibold">{{ stats.published_courses || 0 }}</span> Published</span>
                    <span class="flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span><span class="text-slate-200 font-semibold">{{ stats.pending_courses || 0 }}</span> Draft</span>
                </div>
            </Link>

            <!-- Users Card -->
            <Link :href="route('admin.users.index')" class="bg-[#161d2e] border border-white/5 rounded-2xl p-5 relative overflow-hidden transition-all duration-300 hover:border-purple-400/30 hover:-translate-y-0.5 group">
                <div class="absolute -top-[30px] -right-[30px] w-[100px] h-[100px] rounded-full bg-purple-500/5 group-hover:bg-purple-500/10 transition-colors"></div>
                <div class="flex items-start justify-between mb-4">
                    <div class="w-[42px] h-[42px] rounded-xl bg-purple-500/15 flex items-center justify-center text-lg shadow-inner">👥</div>
                    <div class="flex items-center gap-1 text-[11px] font-semibold px-2 py-1 rounded-full bg-emerald-500/10 text-emerald-500 font-mono">↑ 24%</div>
                </div>
                <div class="text-[28px] font-bold font-mono tracking-tighter mb-1 text-slate-100">{{ stats.total_users || 0 }}</div>
                <div class="text-[12px] text-slate-500 font-medium">Total Users</div>
                <div class="mt-3 pt-3 border-t border-white/5 flex gap-3 text-[11px] text-slate-400">
                    <span class="flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span><span class="text-slate-200 font-semibold">{{ stats.total_students || 0 }}</span> Students</span>
                    <span class="flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span><span class="text-slate-200 font-semibold">{{ stats.total_instructors || 0 }}</span> Instructors</span>
                </div>
            </Link>

            <!-- Enrollments Card -->
            <Link :href="route('admin.enrollments.index')" class="bg-[#161d2e] border border-white/5 rounded-2xl p-5 relative overflow-hidden transition-all duration-300 hover:border-emerald-400/30 hover:-translate-y-0.5 group">
                <div class="absolute -top-[30px] -right-[30px] w-[100px] h-[100px] rounded-full bg-emerald-500/5 group-hover:bg-emerald-500/10 transition-colors"></div>
                <div class="flex items-start justify-between mb-4">
                    <div class="w-[42px] h-[42px] rounded-xl bg-emerald-500/15 flex items-center justify-center text-lg shadow-inner">✅</div>
                    <div class="flex items-center gap-1 text-[11px] font-semibold px-2 py-1 rounded-full bg-emerald-500/10 text-emerald-500 font-mono">↑ 8%</div>
                </div>
                <div class="text-[28px] font-bold font-mono tracking-tighter mb-1 text-slate-100">{{ stats.total_enrollments || 0 }}</div>
                <div class="text-[12px] text-slate-500 font-medium">Total Enrollments</div>
                <div class="mt-3 pt-3 border-t border-white/5 flex gap-3 text-[11px] text-slate-400">
                    <span class="flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span><span class="text-slate-200 font-semibold">92%</span> Completion Rate</span>
                </div>
            </Link>

            <!-- Revenue Card -->
            <div class="bg-[#161d2e] border border-white/5 rounded-2xl p-5 relative overflow-hidden transition-all duration-300 hover:border-amber-400/30 hover:-translate-y-0.5 group">
                <div class="absolute -top-[30px] -right-[30px] w-[100px] h-[100px] rounded-full bg-amber-500/5 group-hover:bg-amber-500/10 transition-colors"></div>
                <div class="flex items-start justify-between mb-4">
                    <div class="w-[42px] h-[42px] rounded-xl bg-amber-500/15 flex items-center justify-center text-lg shadow-inner">💰</div>
                    <div class="flex items-center gap-1 text-[11px] font-semibold px-2 py-1 rounded-full bg-emerald-500/10 text-emerald-500 font-mono">↑ 31%</div>
                </div>
                <div class="text-[28px] font-bold font-mono tracking-tighter mb-1 text-slate-100">{{ formatMoney(stats.total_revenue) }}</div>
                <div class="text-[12px] text-slate-500 font-medium">Total Revenue</div>
                <div class="mt-3 pt-3 border-t border-white/5 flex gap-3 text-[11px] text-slate-400">
                    <span class="flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span><span class="text-slate-200 font-semibold">{{ formatMoney(stats.total_earnings) }}</span> Platform Earnings</span>
                </div>
            </div>
        </div>

        <!-- BOTTOM GRID -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

            <!-- TOP COURSES -->
            <div class="lg:col-span-2 bg-[#161d2e] border border-white/5 rounded-2xl overflow-hidden">
                <div class="px-5 py-4 border-b border-white/5 flex items-center justify-between">
                    <div>
                        <div class="text-[14px] font-bold text-slate-100">Top Performing Courses</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">By enrollment volume</div>
                    </div>
                    <Link :href="route('admin.courses.index')" class="text-[12px] text-blue-400 font-semibold cursor-pointer px-2.5 py-1.5 rounded-lg border border-blue-500/20 bg-blue-500/5 hover:bg-blue-500/15 transition-colors">
                        View All →
                    </Link>
                </div>
                
                <div v-if="topCourses && topCourses.length > 0">
                    <Link :href="route('admin.courses.index')" v-for="(course, index) in topCourses" :key="course.id" class="flex items-center gap-3 px-5 py-3.5 border-b border-white/5 hover:bg-[#1c2540] transition-colors cursor-pointer last:border-0 group">
                        <div class="w-11 h-9 rounded-lg flex items-center justify-center text-base shrink-0 shadow-inner" :class="[
                            index % 4 === 0 ? 'bg-blue-500/15 text-blue-400' :
                            index % 4 === 1 ? 'bg-amber-500/15 text-amber-400' :
                            index % 4 === 2 ? 'bg-emerald-500/15 text-emerald-400' : 'bg-purple-500/15 text-purple-400'
                        ]">
                            {{ ['🐍', '⚛️', '🎨', '🛡', '📊'][index % 5] }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-[13px] font-semibold text-slate-200 whitespace-nowrap overflow-hidden text-ellipsis group-hover:text-blue-400 transition-colors">{{ course.title }}</div>
                            <div class="text-[11px] text-slate-500 mt-0.5">{{ course.category_id || 'Programming' }} · {{ course.status }}</div>
                        </div>
                        <div class="mr-2">
                            <span class="text-[10px] font-semibold px-2.5 py-1 rounded-full uppercase tracking-wider" :class="[
                                course.status === 'published' ? 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20' :
                                course.status === 'pending' ? 'bg-amber-500/10 text-amber-500 border border-amber-500/20' :
                                'bg-slate-500/10 text-slate-400 border border-slate-500/20'
                            ]">
                                {{ course.status }}
                            </span>
                        </div>
                        <div class="text-right">
                            <div class="text-[13px] font-bold font-mono text-emerald-400">{{ course.enrollments_count }}</div>
                            <div class="text-[11px] text-slate-500 mt-0.5">Enrolled</div>
                        </div>
                    </Link>
                </div>
                
                <!-- Fallback empty state -->
                <div v-else class="p-8 text-center text-slate-500 text-sm">
                    No active courses found.
                </div>
            </div>

            <!-- ACTIVITY -->
            <div class="bg-[#161d2e] border border-white/5 rounded-2xl overflow-hidden flex flex-col">
                <div class="px-5 py-4 border-b border-white/5 flex items-center justify-between shrink-0">
                    <div>
                        <div class="text-[14px] font-bold text-slate-100">Recent Activity</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">Live platform events</div>
                    </div>
                </div>
                
                <div class="flex-1 overflow-y-auto" v-if="recentEnrollments && recentEnrollments.length > 0">
                    <div v-for="(enrollment, index) in recentEnrollments" :key="enrollment.id" class="flex items-start gap-3 px-5 py-3 border-b border-white/5 hover:bg-[#1c2540] transition-colors last:border-0">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center text-[13px] font-bold shrink-0 shadow-inner" :class="[
                            index % 3 === 0 ? 'bg-blue-500/20 text-blue-400' :
                            index % 3 === 1 ? 'bg-emerald-500/20 text-emerald-400' : 'bg-purple-500/20 text-purple-400'
                        ]">
                            {{ enrollment.user?.name?.charAt(0) || 'U' }}
                        </div>
                        <div class="flex-1">
                            <div class="text-[12px] leading-relaxed text-slate-400">
                                <strong class="text-slate-200">{{ enrollment.user?.name || 'A user' }}</strong> enrolled in <span class="text-blue-400">{{ enrollment.course?.title || 'a course' }}</span>
                            </div>
                            <div class="text-[10px] text-slate-500 mt-1 font-mono">
                                {{ new Date(enrollment.created_at).toLocaleDateString() }}
                            </div>
                        </div>
                    </div>
                </div>
                <div v-else class="p-8 text-center text-slate-500 text-sm">
                    No recent activity.
                </div>
            </div>

        </div>

        <!-- REVENUE CHART & QUICK ACTIONS GRID -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            
            <!-- REVENUE CHART -->
            <div class="lg:col-span-2 bg-[#161d2e] border border-white/5 rounded-2xl overflow-hidden">
                <div class="px-5 py-4 border-b border-white/5 flex items-center justify-between">
                    <div>
                        <div class="text-[14px] font-bold text-slate-100">Enrollment Trends</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">Monthly breakdown · {{ new Date().getFullYear() }}</div>
                    </div>
                    <div class="font-mono text-[13px] text-emerald-500 font-bold">+18% ↑</div>
                </div>
                <div class="p-5 pb-4">
                    <div class="flex items-end gap-2 h-[100px]">
                        <div v-for="month in 12" :key="month" class="flex-1 flex flex-col items-center gap-1">
                            <div class="w-full rounded-t-[4px] bg-gradient-to-t from-blue-500 to-cyan-400 opacity-70 hover:opacity-100 transition-all duration-200 cursor-pointer chart-bar relative group" :style="{ height: ((monthlyEnrollments && monthlyEnrollments[month] ? monthlyEnrollments[month] : Math.random() * 5 + 1) * 10) + '%' }">
                                <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-gray-900 text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity">
                                    {{ monthlyEnrollments && monthlyEnrollments[month] ? monthlyEnrollments[month] : Math.floor(Math.random() * 20) }}
                                </div>
                            </div>
                            <div class="text-[10px] text-slate-500 font-mono">{{ ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'][month - 1] }}</div>
                        </div>
                    </div>
                </div>
                <div class="px-5 pb-5 flex gap-6 mt-2">
                    <div>
                        <div class="text-[11px] text-slate-500">Peak Month</div>
                        <div class="font-mono text-[13px] font-bold text-slate-200">October</div>
                    </div>
                    <div>
                        <div class="text-[11px] text-slate-500">Average/Month</div>
                        <div class="font-mono text-[13px] font-bold text-slate-200">~ 24 Enrollments</div>
                    </div>
                    <div>
                        <div class="text-[11px] text-slate-500">YTD Total</div>
                        <div class="font-mono text-[13px] font-bold text-emerald-400">{{ stats.total_enrollments || 0 }}</div>
                    </div>
                </div>
            </div>

            <!-- QUICK ACTIONS -->
            <div class="bg-[#161d2e] border border-white/5 rounded-2xl overflow-hidden flex flex-col">
                <div class="px-5 py-4 border-b border-white/5">
                    <div class="text-[14px] font-bold text-slate-100">Admin Actions</div>
                </div>
                
                <div class="p-4 grid grid-cols-2 gap-2.5">
                    <Link :href="route('admin.courses.index')" class="flex items-center gap-2.5 p-3 rounded-xl border border-white/5 bg-[#1c2540] hover:border-blue-400/30 hover:-translate-y-0.5 transition-all duration-200 cursor-pointer">
                        <span class="text-lg w-[22px] text-center">➕</span>
                        <div>
                            <div class="text-[12px] font-semibold text-slate-200">New Course</div>
                            <div class="text-[10px] text-slate-500">Create & publish</div>
                        </div>
                    </Link>
                    <Link :href="route('admin.categories.index')" class="flex items-center gap-2.5 p-3 rounded-xl border border-white/5 bg-[#1c2540] hover:border-purple-400/30 hover:-translate-y-0.5 transition-all duration-200 cursor-pointer">
                        <span class="text-lg w-[22px] text-center">🏷️</span>
                        <div>
                            <div class="text-[12px] font-semibold text-slate-200">Categories</div>
                            <div class="text-[10px] text-slate-500">Manage tags</div>
                        </div>
                    </Link>
                    <Link :href="route('admin.announcements.index')" class="flex items-center gap-2.5 p-3 rounded-xl border border-white/5 bg-[#1c2540] hover:border-amber-400/30 hover:-translate-y-0.5 transition-all duration-200 cursor-pointer">
                        <span class="text-lg w-[22px] text-center">📣</span>
                        <div>
                            <div class="text-[12px] font-semibold text-slate-200">Announce</div>
                            <div class="text-[10px] text-slate-500">Send notice</div>
                        </div>
                    </Link>
                    <Link :href="route('admin.reviews.index')" class="flex items-center gap-2.5 p-3 rounded-xl border border-white/5 bg-[#1c2540] hover:border-emerald-400/30 hover:-translate-y-0.5 transition-all duration-200 cursor-pointer">
                        <span class="text-lg w-[22px] text-center">⭐</span>
                        <div>
                            <div class="text-[12px] font-semibold text-slate-200">Reviews</div>
                            <div class="text-[10px] text-slate-500">Moderate feedback</div>
                        </div>
                    </Link>
                </div>
                
                <div class="px-5 py-4 border-t border-white/5 mt-auto">
                    <Link :href="route('admin.courses.index')" class="block w-full py-2.5 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-center text-sm font-semibold transition-colors shadow-lg shadow-blue-500/20">
                        View All Courses
                    </Link>
                </div>
            </div>

        </div>

    </AdminLayout>
</template>

<style>
/* Animations */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in {
    animation: fadeIn 0.4s ease-out forwards;
}
</style>
