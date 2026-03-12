<script setup>
import { Head, Link } from '@inertiajs/vue3';
import Layout from '@/Layouts/AppLayout.vue'; // Standard layout for student

const props = defineProps({
    enrolledCourses: Array,
});
</script>

<template>
    <Head title="My Learning" />

    <div class="min-h-screen bg-[#0a0f1d] text-slate-200 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="flex items-center justify-between mb-10">
                <div>
                    <h1 class="text-3xl font-extrabold text-white tracking-tight">My Learning</h1>
                    <p class="mt-2 text-slate-400">Pick up where you left off.</p>
                </div>
                <Link 
                    :href="route('courses.index')" 
                    class="bg-blue-600 hover:bg-blue-500 text-white px-5 py-2.5 rounded-xl font-semibold transition-all shadow-lg shadow-blue-500/20"
                >
                    Browse Courses
                </Link>
            </div>

            <div v-if="enrolledCourses.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div v-for="enrollment in enrolledCourses" :key="enrollment.id" class="group bg-[#161d2e] border border-white/5 rounded-2xl overflow-hidden hover:border-blue-500/30 transition-all duration-300 transform hover:-translate-y-1 shadow-xl">
                    <!-- Thumbnail -->
                    <div class="relative aspect-video overflow-hidden">
                        <img 
                            :src="enrollment.course.thumbnail_url" 
                            :alt="enrollment.course.title"
                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-60 group-hover:opacity-40 transition-opacity"></div>
                        
                        <!-- Play Icon Overlay -->
                        <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity bg-black/20">
                            <div class="w-14 h-14 bg-blue-600 rounded-full flex items-center justify-center text-white shadow-2xl scale-75 group-hover:scale-100 transition-transform">
                                <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            </div>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="p-6">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="text-[10px] uppercase tracking-wider font-bold text-blue-400 bg-blue-400/10 px-2 py-0.5 rounded-md">
                                {{ enrollment.course.category?.name || 'Education' }}
                            </span>
                        </div>
                        
                        <h3 class="text-lg font-bold text-white group-hover:text-blue-400 transition-colors line-clamp-1 mb-2">
                            {{ enrollment.course.title }}
                        </h3>
                        
                        <p class="text-sm text-slate-400 mb-4 line-clamp-1 italic">
                            By {{ enrollment.course.instructor?.name }}
                        </p>

                        <!-- Progress Section -->
                        <div class="space-y-2 mb-6">
                            <div class="flex items-center justify-between text-xs font-semibold">
                                <span class="text-slate-500">Progress</span>
                                <span class="text-blue-400">{{ enrollment.progress_percentage }}%</span>
                            </div>
                            <div class="w-full bg-[#0a0e1a] rounded-full h-1.5 overflow-hidden border border-white/5">
                                <div 
                                    class="bg-blue-500 h-full rounded-full transition-all duration-1000 shadow-[0_0_10px_rgba(59,130,246,0.5)]" 
                                    :style="{ width: enrollment.progress_percentage + '%' }"
                                ></div>
                            </div>
                        </div>

                        <Link 
                            :href="route('courses.learn', enrollment.course.slug)" 
                            class="block w-full text-center py-3 bg-white/5 hover:bg-white/10 text-white rounded-xl text-sm font-bold transition-colors border border-white/10"
                        >
                            Continue Learning
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-else class="text-center py-20 bg-[#161d2e] rounded-3xl border border-white/5 shadow-2xl">
                <div class="w-20 h-20 bg-blue-500/10 rounded-full flex items-center justify-center text-4xl mx-auto mb-6">🎓</div>
                <h2 class="text-2xl font-bold text-white mb-3">No courses yet</h2>
                <p class="text-slate-400 mb-8 max-w-md mx-auto">You haven't enrolled in any courses yet. Start your learning journey today by browsing our top-rated content.</p>
                <Link 
                    :href="route('courses.index')" 
                    class="inline-block bg-blue-600 hover:bg-blue-500 text-white px-8 py-3 rounded-xl font-bold transition-all shadow-xl shadow-blue-500/20"
                >
                    Explore Courses
                </Link>
            </div>
        </div>
    </div>
</template>
