<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

defineProps({
    courses: Object,
    canLogin: Boolean,
    canRegister: Boolean,
});

const formatCurrency = (value) => {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
    }).format(value);
};
</script>

<template>
    <AppLayout>
        <Head title="Welcome" />

        <!-- Hero Section -->
        <div class="relative bg-gray-900 overflow-hidden">
             <div class="absolute inset-0">
                <img class="w-full h-full object-cover opacity-30" src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80" alt="Code">
                <div class="absolute inset-0 bg-gradient-to-r from-gray-900 via-gray-900/90 to-transparent"></div>
            </div>
            
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative py-24 sm:py-32">
                <div class="md:w-2/3 lg:w-1/2">
                    <h1 class="text-4xl tracking-tight font-extrabold text-white sm:text-5xl md:text-6xl">
                        <span class="block">Master New Skills</span>
                        <span class="block text-blue-500">Advance Your Career</span>
                    </h1>
                    <p class="mt-3 text-base text-gray-300 sm:mt-5 sm:text-lg sm:max-w-xl md:mt-5 md:text-xl">
                        Join thousands of learners in our professional LMS. Access high-quality courses taught by industry experts. Start learning today.
                    </p>
                    <div class="mt-8 sm:mt-10 flex">
                        <Link :href="route('courses.index')" class="px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 md:py-4 md:text-lg md:px-10 transition shadow-lg shadow-blue-500/30">
                            Browse Courses
                        </Link>
                    </div>
                </div>
            </div>
        </div>

        <!-- Course Grid -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <h2 class="text-3xl font-bold text-white mb-8 border-l-4 border-blue-500 pl-4">Latest Courses</h2>
            
            <!-- Empty State -->
            <div v-if="courses.data.length === 0" class="text-center py-12 bg-gray-800 rounded-lg border border-gray-700">
                <p class="text-gray-400 text-lg">No courses available yet. Check back soon!</p>
            </div>

            <!-- Grid -->
            <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <Link 
                    v-for="course in courses.data" 
                    :key="course.id" 
                    :href="route('courses.show', course.slug)"
                    class="group bg-gray-800 rounded-xl overflow-hidden border border-gray-700 hover:border-blue-500 hover:shadow-2xl hover:shadow-blue-500/10 transition-all duration-300 transform hover:-translate-y-1 block"
                >
                    <!-- Thumbnail -->
                    <div class="relative h-48 overflow-hidden">
                        <img 
                            :src="course.thumbnail ? '/storage/' + course.thumbnail : 'https://via.placeholder.com/640x360.png?text=No+Image'" 
                            :alt="course.title" 
                            class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500"
                        >
                        <div class="absolute top-2 right-2 bg-black/70 backdrop-blur-sm px-2 py-1 rounded text-xs font-bold text-white uppercase tracking-wider">
                            {{ course.level }}
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-semibold text-blue-400 uppercase tracking-wide">
                                {{ course.category?.name || 'Uncategorized' }}
                            </span>
                            <div class="flex items-center text-yellow-400 text-xs font-bold">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                {{ course.rating.toFixed(1) }}
                            </div>
                        </div>

                        <h3 class="text-xl font-bold text-white mb-2 line-clamp-2 group-hover:text-blue-400 transition-colors">
                            {{ course.title }}
                        </h3>
                        
                        <p class="text-gray-400 text-sm line-clamp-2 mb-4">
                            {{ course.subtitle || 'Start mastering this skill today.' }}
                        </p>
                        
                        <div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-700">
                             <div class="flex items-center">
                                <div class="w-8 h-8 rounded-full bg-gray-600 flex items-center justify-center text-xs font-bold text-white mr-2">
                                    {{ course.instructor?.name?.charAt(0) || 'I' }}
                                </div>
                                <span class="text-sm text-gray-400 truncate max-w-[100px]">
                                    {{ course.instructor?.name || 'Instructor' }}
                                </span>
                            </div>
                            <div class="text-lg font-bold text-white">
                                {{ course.price > 0 ? formatCurrency(course.price) : 'Free' }}
                            </div>
                        </div>
                    </div>
                </Link>
            </div>
            
             <!-- Pagination (Simple) -->
            <div v-if="courses.links" class="mt-12 flex justify-center">
                 <div class="flex space-x-2">
                    <Link 
                        v-for="link in courses.links" 
                        :key="link.label" 
                        :href="link.url || '#'" 
                        class="px-4 py-2 rounded-md text-sm font-medium transition"
                        :class="[
                            link.active ? 'bg-blue-600 text-white' : 'bg-gray-800 text-gray-300 hover:bg-gray-700',
                            !link.url ? 'opacity-50 cursor-not-allowed' : ''
                        ]"
                        v-html="link.label"
                    />
                 </div>
            </div>
        </div>
    </AppLayout>
</template>
