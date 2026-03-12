<script setup>
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

defineProps({
    courses: Object,
    canLogin: Boolean,
    canRegister: Boolean,
});

const page = usePage();

const formatCurrency = (value) => {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
    }).format(value);
};

const addToCart = (courseId) => {
    useForm({}).post(`/cart/add/${courseId}`, {
        preserveScroll: true,
    });
};

const isInCart = (courseId) => {
    return page.props.cartItems?.some(item => item.id === courseId);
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
            <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                <Link 
                    v-for="course in courses.data" 
                    :key="course.id" 
                    :href="route('courses.show', course.slug)"
                    class="group block"
                >
                    <!-- Card - Dark Modern -->
                    <div class="bg-gray-800 rounded-xl overflow-hidden border border-gray-700 hover:border-blue-500 hover:shadow-lg hover:shadow-blue-500/10 transition-all duration-300">
                        <!-- Thumbnail -->
                        <div class="relative aspect-video overflow-hidden">
                            <img 
                                :src="course.thumbnail_url || 'https://via.placeholder.com/640x360.png?text=No+Image'" 
                                :alt="course.title" 
                                class="w-full h-full object-cover transform group-hover:scale-105 transition duration-500"
                            >
                            <!-- Level Badge -->
                            <div class="absolute top-2 left-2">
                                <span class="bg-gray-900/80 backdrop-blur-sm px-2 py-1 rounded text-[10px] font-bold text-white uppercase tracking-wider">
                                    {{ course.level }}
                                </span>
                            </div>
                            <!-- Cart Button -->
                            <button 
                                @click.prevent="addToCart(course.id)"
                                :disabled="isInCart(course.id)"
                                class="absolute bottom-2 right-2 p-2 rounded-lg transition-all hover:scale-105"
                                :class="isInCart(course.id) ? 'bg-green-500 text-white' : 'bg-white text-gray-900 hover:bg-gray-100'"
                                :title="isInCart(course.id) ? 'In Cart' : 'Add to Cart'"
                            >
                                <svg v-if="isInCart(course.id)" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <svg v-else class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </button>
                        </div>

                        <!-- Content -->
                        <div class="p-4">
                            <!-- Title -->
                            <h3 class="text-white font-semibold text-sm leading-snug line-clamp-2 mb-2 group-hover:text-blue-400 transition-colors">
                                {{ course.title }}
                            </h3>
                            
                            <!-- Author -->
                            <p class="text-gray-400 text-xs mb-2">
                                {{ course.instructor?.name || 'Instructor' }}
                            </p>
                            
                            <!-- Rating -->
                            <div class="flex items-center gap-2 mb-3">
                                <div class="flex items-center">
                                    <svg class="w-3.5 h-3.5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                    <span class="text-white text-xs font-bold ml-1">{{ course.rating.toFixed(1) }}</span>
                                </div>
                                <span class="text-gray-500 text-xs">({{ course.reviews_count || 0 }})</span>
                            </div>
                            
                            <!-- Price -->
                            <div class="flex items-center gap-2">
                                <span class="text-white font-bold text-lg">
                                    {{ course.price > 0 ? formatCurrency(course.price) : 'Free' }}
                                </span>
                                <!-- <span v-if="course.price > 0" class="text-gray-500 text-xs line-through">
                                    {{ formatCurrency(course.price * 1.5) }}
                                </span> -->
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
