<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import VideoPlayer from '@/Components/VideoPlayer.vue';
import { ref } from 'vue';

const props = defineProps({
    course: Object,
    isEnrolled: Boolean,
});

const formatCurrency = (value) => {
    if (value == 0) return 'Free';
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
    }).format(value);
};

const formatDuration = (seconds) => {
    if (!seconds) return '0m';
    const mins = Math.floor(seconds / 60);
    return `${mins}m`;
};

// Calculate total duration/lessons
const totalLessons = props.course.sections.reduce((acc, section) => acc + section.lessons.length, 0);
const totalDuration = props.course.sections.reduce((acc, section) => 
    acc + section.lessons.reduce((lAcc, lesson) => lAcc + lesson.duration, 0), 0
);
const durationHours = Math.floor(totalDuration / 3600);
const durationMins = Math.floor((totalDuration % 3600) / 60);

const activeTab = ref('curriculum'); // 'description', 'curriculum', 'reviews'

// Video Preview Logic
const showPreviewModal = ref(false);
const previewVideoUrl = ref(null);
const previewTitle = ref('');
const showFullDescription = ref(false);

const openPreview = (lesson) => {
    if (lesson.type === 'video') {
        if (lesson.id === 'trailer') {
             previewVideoUrl.value = route('courses.stream-trailer', props.course.id);
        } else {
             previewVideoUrl.value = route('lessons.stream', lesson.id);
        }
        previewTitle.value = lesson.title;
        showPreviewModal.value = true;
    }
};

const closePreview = () => {
    showPreviewModal.value = false;
    previewVideoUrl.value = null;
    previewTitle.value = '';
};
</script>

<template>

    <AppLayout>
        <Head :title="course.title" />

        <!-- Hero / Header Section -->
        <div class="bg-gray-900 text-white border-b border-gray-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-10">
                <div class="lg:flex lg:space-x-8">
                    <!-- Left Column: Course Info (Width 2/3) -->
                    <div class="lg:w-2/3 lg:pr-8">
                        <!-- Breadcrumb -->
                        <div class="flex items-center space-x-2 text-sm text-blue-400 font-bold mb-4">
                            <Link :href="route('courses.index')" class="hover:underline">Courses</Link>
                            <span>&gt;</span>
                            <span class="text-blue-300">{{ course.category?.name || 'General' }}</span>
                        </div>

                        <h1 class="text-3xl sm:text-4xl font-bold mb-4 leading-tight">
                            {{ course.title }}
                        </h1>
                        <p class="text-lg text-gray-300 mb-6 leading-relaxed">
                            {{ course.subtitle }}
                        </p>

                        <div class="flex items-center space-x-4 mb-4 text-sm">
                            <div class="flex items-center text-yellow-400">
                                <span class="font-bold mr-1">{{ course.rating.toFixed(1) }}</span>
                                <div class="flex">
                                    <svg v-for="i in 5" :key="i" class="w-4 h-4" :class="i <= Math.round(course.rating) ? 'fill-current' : 'text-gray-600 fill-current'" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                </div>
                                <span class="ml-2 text-blue-300">({{ course.review_count }} ratings)</span>
                            </div>
                            <div class="text-gray-400">
                                {{ course.enrollments_count || 0 }} students
                            </div>
                        </div>

                        <div class="flex items-center space-x-2 text-sm mb-6 text-gray-300">
                            <span>Created by</span>
                            <a href="#" class="text-blue-400 hover:text-blue-300 underline">{{ course.instructor?.name }}</a>
                        </div>

                         <!-- Preview Video / Media (Moving to LEFT as requested) -->

                    </div>
                    
                </div>
            </div>
        </div>

        <!-- Main Content (Dark Theme) -->
        <div class="bg-gray-900 border-t border-gray-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 lg:py-6">
                <div class="lg:flex lg:space-x-8">
                     <!-- LEFT CONTENT -->
                    <div class="lg:w-2/3">
                    
                    <!-- What you'll learn Box (Dark) -->
                    <div class="bg-gray-800 border border-gray-700 p-6 rounded-md mb-8">
                        <h2 class="text-xl font-bold text-white mb-4">What you'll learn</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-2">
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-gray-400 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                <span class="text-sm text-gray-300">Master the basics of {{ course.category?.name || 'this topic' }}</span>
                            </div>
                            <!-- ... (Repeated items logic same as before but dark) ... -->
                             <div class="flex items-start">
                                <svg class="w-5 h-5 text-gray-400 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                <span class="text-sm text-gray-300">Advanced techniques and strategies</span>
                            </div>
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-gray-400 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                <span class="text-sm text-gray-300">Real-world projects and examples</span>
                            </div>
                        </div>
                    </div>

                    <!-- Course Content (Dark) -->
                    <div class="mb-8">
                         <h2 class="text-2xl font-bold text-white mb-4">Course content</h2>
                         <div class="flex items-center text-sm text-gray-400 mb-4">
                             <span>{{ course.sections.length }} sections • {{ totalLessons }} lectures • {{ durationHours }}h {{ durationMins }}m total length</span>
                         </div>
                         
                         <div class="border border-gray-700 rounded-sm">
                            <div v-for="(section, index) in course.sections" :key="section.id" class="border-b border-gray-700 last:border-0">
                                <details class="group bg-gray-800" :open="index === 0">
                                    <summary class="flex items-center justify-between p-4 cursor-pointer hover:bg-gray-700 transition focus:outline-none">
                                        <span class="font-bold text-gray-200 flex items-center">
                                            <svg class="w-4 h-4 mr-3 text-gray-400 transform group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                                            {{ section.title }}
                                        </span>
                                        <span class="text-xs text-gray-400">{{ section.lessons.length }} lectures</span>
                                    </summary>
                                    <div class="bg-gray-900 px-4 py-2 border-t border-gray-700">
                                        <div v-for="lesson in section.lessons" :key="lesson.id" class="flex items-center justify-between py-2 pl-7 pr-2 text-sm hover:bg-gray-800/50">
                                            <div class="flex items-center">
                                                <svg v-if="lesson.type === 'video'" class="w-3 h-3 mr-3 text-gray-500" fill="currentColor" viewBox="0 0 20 20"><path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z" /></svg>
                                                <svg v-else class="w-3 h-3 mr-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                                
                                                <span class="text-blue-400 hover:underline cursor-pointer" v-if="lesson.is_preview" @click="openPreview(lesson)">{{ lesson.title }}</span>
                                                <span class="text-gray-400" v-else>{{ lesson.title }}</span>
                                                
                                                <span 
                                                    v-if="lesson.is_preview" 
                                                    class="ml-3 text-xs text-blue-400 hover:text-blue-300 cursor-pointer underline"
                                                    @click="openPreview(lesson)"
                                                >
                                                    Preview
                                                </span>
                                            </div>
                                            <span class="text-gray-500 text-xs">{{ formatDuration(lesson.duration) }}</span>
                                        </div>
                                    </div>
                                </details>
                            </div>
                         </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-8">
                         <h2 class="text-2xl font-bold text-white mb-4">Description</h2>
                         <div class="prose prose-invert max-w-none text-sm text-gray-300 relative" :class="{'max-h-48 overflow-hidden': !showFullDescription}">
                             <div v-html="course.description || 'No description available.'" ></div>
                             <div v-if="!showFullDescription" class="absolute bottom-0 left-0 right-0 h-12 bg-gradient-to-t from-gray-900 to-transparent"></div>
                         </div>
                         <button 
                            @click="showFullDescription = !showFullDescription" 
                            class="mt-3 text-blue-400 font-bold hover:underline text-sm flex items-center"
                        >
                            {{ showFullDescription ? 'Show less' : 'Show more' }}
                            <svg class="w-4 h-4 ml-1 transform transition-transform" :class="{'rotate-180': showFullDescription}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                         </button>
                    </div>

                    <!-- Instructor -->
                     <div class="mb-8">
                         <h2 class="text-2xl font-bold text-white mb-4">Instructor</h2>
                         <div class="flex items-start">
                             <div class="mr-4">
                                <div class="w-24 h-24 rounded-full bg-gray-800 flex items-center justify-center text-3xl font-bold text-gray-600 border border-gray-700">
                                    {{ course.instructor?.name?.charAt(0) || 'I' }}
                                </div>
                             </div>
                             <div>
                                 <h3 class="text-lg font-bold text-blue-400 underline">{{ course.instructor?.name }}</h3>
                                 <p class="text-gray-400 text-sm mb-4">Instructor & Developer</p>
                                 <div class="flex items-center space-x-4 text-sm text-gray-400 mb-4">
                                     <div class="flex items-center"><svg class="w-4 h-4 mr-1 text-gray-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg> {{ course.rating.toFixed(1) }} Rating</div>
                                     <div class="flex items-center"><svg class="w-4 h-4 mr-1 text-gray-500" fill="currentColor" viewBox="0 0 20 20"><path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z" /></svg> {{ course.review_count }} Reviews</div>
                                     <div class="flex items-center"><svg class="w-4 h-4 mr-1 text-gray-500" fill="currentColor" viewBox="0 0 20 20"><path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z" /></svg> {{ course.enrollments_count || 0 }} Students</div>
                                 </div>
                                 <p class="text-sm text-gray-400">Detailed bio of the instructor goes here.</p>
                             </div>
                         </div>
                    </div>
                </div>

                <!-- RIGHT CONTENT (Sticky Sidebar, pulled up) -->
                <div class="hidden lg:block lg:w-1/3 relative">
                     <!-- Negative margin to pull up into Hero section -->
                    <div class="sticky top-24 z-10 -mt-96">
                         <div class="bg-gray-800 rounded-lg shadow-2xl border border-gray-700 overflow-hidden">
                            <!-- Preview Media -->
                            <div class="relative cursor-pointer group" @click="openPreview({ type: 'video', is_preview: true, title: 'Course Trailer', id: 'trailer' })">
                                <div class="aspect-w-16 aspect-h-9 bg-black border-b border-gray-700">
                                    <img :src="course.thumbnail_url || '/images/placeholder.jpg'" alt="Preview" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-black bg-opacity-40 group-hover:bg-opacity-30 transition flex items-center justify-center">
                                        <div class="bg-white/20 backdrop-blur-sm rounded-full p-4 shadow-lg ring-1 ring-white/50 group-hover:scale-110 transition-transform">
                                            <svg class="w-10 h-10 text-white ml-1" fill="currentColor" viewBox="0 0 20 20"><path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z" /></svg>
                                        </div>
                                    </div>
                                    <div class="absolute bottom-4 left-0 right-0 text-center text-white font-bold drop-shadow-md text-sm">
                                        Preview this course
                                    </div>
                                </div>
                            </div>

                            <div class="p-6">
                                <div class="flex items-end mb-4">
                                    <span class="text-3xl font-bold text-white mr-2">{{ formatCurrency(course.price) }}</span>
                                    <span v-if="course.discounted_price" class="text-lg text-gray-400 line-through mb-1">{{ formatCurrency(course.discounted_price) }}</span>
                                </div>

                                <div class="space-y-3 mb-6">
                                    <Link 
                                        v-if="isEnrolled" 
                                        :href="route('courses.learn', course.slug)"
                                        class="w-full py-3 px-4 bg-green-600 hover:bg-green-700 text-white font-bold rounded-md transition duration-200 block text-center"
                                    >
                                        Continue Learning
                                    </Link>
                                    <div v-else class="space-y-3">
                                        <Link 
                                            :href="route('cart.add', course.id)" 
                                            method="post" 
                                            as="button"
                                            class="w-full py-3 px-4 bg-purple-600 hover:bg-purple-700 text-white font-bold rounded-md transition duration-200 shadow-lg shadow-purple-900/50"
                                        >
                                            Buy Now
                                        </Link>
                                        <Link 
                                            :href="route('cart.add', course.id)" 
                                            method="post" 
                                            as="button"
                                            class="w-full py-3 px-4 bg-transparent border border-gray-500 text-white hover:border-gray-400 font-bold rounded-md transition duration-200"
                                        >
                                            Add to Cart
                                        </Link>
                                    </div>
                                </div>

                                <p class="text-center text-xs text-gray-400 mb-6">30-Day Money-Back Guarantee</p>

                                <div class="border-t border-gray-700 pt-6">
                                    <h4 class="text-sm font-bold text-white mb-3">This course includes:</h4>
                                    <ul class="space-y-2 text-sm text-gray-400">
                                        <li class="flex items-center">
                                            <svg class="w-4 h-4 mr-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                            {{ durationHours }} hours on-demand video
                                        </li>
                                        <li class="flex items-center">
                                            <svg class="w-4 h-4 mr-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                                            {{ totalLessons }} Lessions
                                        </li>
                                        <li class="flex items-center">
                                            <svg class="w-4 h-4 mr-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                                            Access on mobile and TV
                                        </li>
                                        <li class="flex items-center">
                                            <svg class="w-4 h-4 mr-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" /></svg>
                                            Full lifetime access
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                </div>
            </div>
        </div>

        <!-- Video Preview Modal (Reusing existing logic) -->
        <div v-if="showPreviewModal" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" aria-hidden="true" @click="closePreview"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div class="inline-block align-bottom bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                    <div class="bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg leading-6 font-medium text-white" id="modal-title">
                                Preview: {{ previewTitle }}
                            </h3>
                            <button @click="closePreview" class="text-gray-400 hover:text-white">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                        <div class="aspect-w-16 aspect-h-9 bg-black rounded-lg overflow-hidden">
                             <VideoPlayer 
                                v-if="previewVideoUrl" 
                                :source="previewVideoUrl" 
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
