<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    enrolledCourses: Array,
});
</script>

<template>
    <AppLayout>
        <Head title="My Learning" />

        <div class="py-12 bg-gray-900 min-h-screen">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center mb-8">
                    <h1 class="text-3xl font-bold text-white">My Learning</h1>
                    <Link :href="route('courses.index')" class="text-blue-400 hover:underline">
                        Explore more courses
                    </Link>
                </div>

                <div v-if="enrolledCourses.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div v-for="enrollment in enrolledCourses" :key="enrollment.id" 
                         class="bg-gray-800 rounded-lg shadow-xl overflow-hidden border border-gray-700 flex flex-col h-full transform hover:scale-[1.02] transition duration-300">
                        <img :src="enrollment.course.thumbnail ? '/storage/' + enrollment.course.thumbnail : '/images/placeholder.jpg'" 
                             class="w-full h-48 object-cover">
                        
                        <div class="p-6 flex-1 flex flex-col">
                            <h3 class="text-xl font-bold text-white mb-2 line-clamp-2">{{ enrollment.course.title }}</h3>
                            <p class="text-gray-400 text-sm mb-4">By {{ enrollment.course.instructor?.name || 'Instructor' }}</p>
                            
                            <div class="mt-auto">
                                <div class="w-full bg-gray-700 rounded-full h-2 mb-4">
                                    <div class="bg-blue-600 h-2 rounded-full transition-all duration-500" :style="{ width: enrollment.progress_percentage + '%' }"></div>
                                </div>
                                <div class="flex justify-between text-xs text-gray-400 mb-4 px-1">
                                    <span>Progress</span>
                                    <span>{{ enrollment.progress_percentage }}%</span>
                                </div>
                                
                                <Link :href="route('courses.learn', enrollment.course.slug)" 
                                      class="w-full block text-center py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-md transition duration-200">
                                    Start Learning
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-else class="text-center py-20 bg-gray-800 rounded-lg border border-gray-700">
                    <svg class="w-16 h-16 text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    <h2 class="text-2xl font-bold text-white mb-2">No courses yet</h2>
                    <p class="text-gray-400 mb-8">Start your learning journey today by enrolling in a course.</p>
                    <Link :href="route('courses.index')" 
                          class="px-8 py-3 bg-purple-600 hover:bg-purple-700 text-white font-bold rounded-md transition duration-200">
                        Browser Courses
                    </Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
