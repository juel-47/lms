<script setup>
import { ref, computed, onMounted, onUnmounted, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import videojs from 'video.js';
import 'video.js/dist/video-js.css';
import axios from 'axios';

const props = defineProps({
    course: Object,
    currentLesson: Object,
    totalLessons: Number,
    completedLessons: Number,
    progressPercentage: Number,
});

const videoPlayer = ref(null);
const playerInstance = ref(null);
const activeSectionId = ref(props.currentLesson?.section_id);
const isVideoLoading = ref(false);
const videoBlobUrl = ref(null);
const downloadProgress = ref(0);

const toggleSection = (sectionId) => {
    if (activeSectionId.value === sectionId) {
        activeSectionId.value = null;
    } else {
        activeSectionId.value = sectionId;
    }
};

const toggleComplete = () => {
    router.post(route('lessons.progress', props.currentLesson.id), {}, {
        preserveScroll: true,
    });
};

const formatDuration = (seconds) => {
    if (!seconds) return '0min';
    const minutes = Math.floor(seconds / 60);
    return `${minutes}min`;
};

// Flatten all lessons for easier navigation
const allLessons = computed(() => {
    return props.course.sections.flatMap(section => section.lessons);
});

const currentLessonIndex = computed(() => {
    return allLessons.value.findIndex(lesson => lesson.id === props.currentLesson?.id);
});

const nextLesson = computed(() => {
    if (currentLessonIndex.value < allLessons.value.length - 1) {
        return allLessons.value[currentLessonIndex.value + 1];
    }
    return null;
});

const prevLesson = computed(() => {
    if (currentLessonIndex.value > 0) {
        return allLessons.value[currentLessonIndex.value - 1];
    }
    return null;
});

const markAsComplete = async () => {
    if (!props.currentLesson) return;
    
    // Only mark as complete if it's not already completed
    if (props.currentLesson.progress?.is_completed) {
        if (nextLesson.value) {
            router.get(route('courses.learn', { course: props.course.slug, lesson: nextLesson.value.slug }));
        }
        return;
    }

    router.post(route('lessons.progress', props.currentLesson.id), {}, {
        preserveScroll: true,
        onSuccess: () => {
            if (nextLesson.value) {
                router.get(route('courses.learn', { course: props.course.slug, lesson: nextLesson.value.slug }));
            }
        }
    });
};

const goToNext = () => {
    if (nextLesson.value) {
        router.get(route('courses.learn', { course: props.course.slug, lesson: nextLesson.value.slug }));
    }
};

const goToPrev = () => {
    if (prevLesson.value) {
        router.get(route('courses.learn', { course: props.course.slug, lesson: prevLesson.value.slug }));
    }
};

// Video Protection: Load Video as Blob to hide URL
const loadVideoAsBlob = async () => {
    if (!props.currentLesson?.video_path) return;
    
    isVideoLoading.value = true;
    downloadProgress.value = 0;
    
    // Revoke old blob URL
    if (videoBlobUrl.value) {
        URL.revokeObjectURL(videoBlobUrl.value);
        videoBlobUrl.value = null;
    }

    try {
        // Fetch as arraybuffer for XOR decoding
        const response = await axios.get(route('lessons.stream', props.currentLesson.id), {
            responseType: 'arraybuffer',
            onDownloadProgress: (progressEvent) => {
                if (progressEvent.total) {
                    downloadProgress.value = Math.round((progressEvent.loaded * 100) / progressEvent.total);
                }
            }
        });
        
        // Decode XORed data (Key: 66)
        const buffer = new Uint8Array(response.data);
        for (let i = 0; i < buffer.length; i++) {
            buffer[i] = buffer[i] ^ 66;
        }
        
        videoBlobUrl.value = URL.createObjectURL(new Blob([buffer], { type: 'video/mp4' }));
        
        if (playerInstance.value) {
            playerInstance.value.src({ src: videoBlobUrl.value, type: 'video/mp4' });
        }
    } catch (error) {
        console.error('Error loading video:', error);
    } finally {
        isVideoLoading.value = false;
    }
};

// UI Hardening: Prevent Right-Click and Shortcuts
const setupHardening = () => {
    const preventDefault = (e) => e.preventDefault();
    
    // Disable Right-Click
    document.addEventListener('contextmenu', preventDefault);
    
    // Disable Shortcuts: F12, Ctrl+Shift+I, Ctrl+Shift+J, Ctrl+U
    const handleKeydown = (e) => {
        if (
            e.keyCode === 123 || // F12
            (e.ctrlKey && e.shiftKey && (e.keyCode === 73 || e.keyCode === 74)) || // Ctrl+Shift+I/J
            (e.ctrlKey && e.keyCode === 85) // Ctrl+U
        ) {
            e.preventDefault();
            return false;
        }
    };
    window.addEventListener('keydown', handleKeydown);

    onUnmounted(() => {
        document.removeEventListener('contextmenu', preventDefault);
        window.removeEventListener('keydown', handleKeydown);
    });
};

onMounted(() => {
    if (props.currentLesson) {
        activeSectionId.value = props.currentLesson.section_id;
        
        // Initialize Video.js
        playerInstance.value = videojs('my-video', {
            autoplay: false,
            controls: true,
            responsive: true,
            fluid: true,
            playbackRates: [0.5, 1, 1.25, 1.5, 2],
            userActions: {
                doubleClick: true,
            }
        });

        playerInstance.value.on('ended', () => {
            markAsComplete();
        });

        loadVideoAsBlob();
        setupHardening();
    }
});

watch(() => props.currentLesson?.id, () => {
    loadVideoAsBlob();
});

onUnmounted(() => {
    if (playerInstance.value) {
        playerInstance.value.dispose();
    }
    if (videoBlobUrl.value) {
        URL.revokeObjectURL(videoBlobUrl.value);
    }
});
</script>

<template>
    <AppLayout>
        <Head :title="course.title + ' - Learning'" />

        <div class="flex flex-col lg:flex-row h-[calc(100vh-64px)] overflow-hidden bg-gray-900">
            <!-- Main Video Content Area -->
            <div class="flex-1 flex flex-col overflow-y-auto">
                <!-- Video Player Container (Video.js handles fluid aspect ratio) -->
                <div class="relative bg-black w-full shadow-2xl" @contextmenu.prevent>
                    <div v-if="currentLesson" class="w-full">
                        <!-- Video.js Player -->
                        <div v-show="!isVideoLoading && currentLesson.video_path" class="w-full h-full vjs-big-play-centered">
                            <video 
                                id="my-video"
                                class="video-js vjs-default-skin vjs-big-play-centered"
                                playsinline
                                webkit-playsinline
                                controlslist="nodownload"
                                disablePictureInPicture
                            ></video>
                        </div>

                        <!-- Loading State -->
                        <div v-if="isVideoLoading" class="flex flex-col items-center justify-center min-h-[300px] lg:min-h-[500px] text-white bg-gray-900">
                            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-white mb-4"></div>
                            <p class="text-lg font-medium">Securing stream...</p>
                            <p v-if="downloadProgress > 0" class="text-sm text-gray-400 mt-2">Loading: {{ downloadProgress }}%</p>
                        </div>

                        <!-- Error/No Video State -->
                        <div v-else-if="!currentLesson.video_path" class="flex flex-col items-center justify-center min-h-[300px] text-white bg-gray-800">
                             <svg class="w-20 h-20 text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <p class="text-xl font-bold">No video available for this lesson</p>
                        </div>
                    </div>
                </div>

                <!-- Lesson Navigation & Info -->
                <div class="p-8 max-w-4xl mx-auto w-full">
                    <!-- Navigation Buttons (Prev/Next) -->
                    <div class="flex justify-between items-center mb-8 bg-gray-800 p-4 rounded-lg shadow-inner">
                        <button 
                            @click="goToPrev"
                            :disabled="!prevLesson"
                            class="flex items-center space-x-2 text-sm font-bold transition duration-200"
                            :class="prevLesson ? 'text-white hover:text-blue-400' : 'text-gray-600 cursor-not-allowed'"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                            <span>Previous Lesson</span>
                        </button>

                        <div class="hidden sm:block text-gray-500 text-xs font-bold uppercase tracking-widest">
                            Lesson {{ currentLessonIndex + 1 }} of {{ allLessons.length }}
                        </div>

                        <button 
                            @click="goToNext"
                            :disabled="!nextLesson"
                            class="flex items-center space-x-2 text-sm font-bold transition duration-200"
                            :class="nextLesson ? 'text-white hover:text-blue-400' : 'text-gray-600 cursor-not-allowed'"
                        >
                            <span>Next Lesson</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>

                    <div class="mb-8">
                        <h1 class="text-2xl font-bold text-white mb-2">{{ currentLesson?.title || 'Select a lesson' }}</h1>
                        <p class="text-gray-400 text-sm">Section: {{ course.sections.find(s => s.id === currentLesson?.section_id)?.title }}</p>
                    </div>

                    <!-- Navigation Tabs (Udemy style) -->
                    <div class="border-b border-gray-700 mb-6">
                        <nav class="flex space-x-8">
                            <button class="py-4 px-1 border-b-2 border-white text-white font-medium">Overview</button>
                            <button class="py-4 px-1 border-b-2 border-transparent text-gray-400 hover:text-gray-300">Notes</button>
                            <button class="py-4 px-1 border-b-2 border-transparent text-gray-400 hover:text-gray-300">Announcements</button>
                            <button class="py-4 px-1 border-b-2 border-transparent text-gray-400 hover:text-gray-300">Reviews</button>
                        </nav>
                    </div>

                    <div class="text-gray-300 leading-relaxed">
                        <h2 class="text-xl font-bold text-white mb-4">About this lesson</h2>
                        <div v-if="currentLesson?.content" v-html="currentLesson.content"></div>
                        <p v-else>No additional content provided for this lesson.</p>
                    </div>
                </div>
            </div>

            <!-- Sidebar: Course Content -->
            <div class="w-full lg:w-[400px] border-l border-gray-800 bg-gray-800 flex flex-col h-full">
                <div class="p-4 border-b border-gray-700">
                    <h2 class="font-bold text-white text-lg">Course content</h2>
                </div>

                <!-- Progress Header -->
                <div class="p-4 bg-gray-900/50 border-b border-gray-700">
                    <div class="flex justify-between text-sm text-gray-400 mb-2">
                        <span>Your progress</span>
                        <span>{{ progressPercentage }}%</span>
                    </div>
                    <div class="w-full bg-gray-700 rounded-full h-1.5">
                        <div class="bg-blue-500 h-1.5 rounded-full transition-all duration-500" :style="{ width: progressPercentage + '%' }"></div>
                    </div>
                </div>

                <!-- Sections List -->
                <div class="flex-1 overflow-y-auto custom-scrollbar">
                    <div v-for="(section, sIndex) in course.sections" :key="section.id" class="border-b border-gray-700">
                        <button 
                            @click="toggleSection(section.id)"
                            class="w-full p-4 flex items-center justify-between text-left hover:bg-gray-700/50 transition duration-150"
                        >
                            <div class="flex-1">
                                <span class="text-xs font-bold text-gray-500 uppercase block mb-1">Section {{ sIndex + 1 }}</span>
                                <h3 class="font-bold text-white">{{ section.title }}</h3>
                            </div>
                            <svg 
                                class="w-5 h-5 text-gray-500 transform transition-transform duration-200"
                                :class="{ 'rotate-180': activeSectionId === section.id }"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div v-show="activeSectionId === section.id" class="bg-gray-900/40">
                            <Link 
                                v-for="lesson in section.lessons" 
                                :key="lesson.id"
                                :href="route('courses.learn', { course: course.slug, lesson: lesson.slug })"
                                class="flex items-start p-4 hover:bg-gray-700/30 transition border-l-4"
                                :class="currentLesson?.id === lesson.id ? 'border-blue-500 bg-gray-700/20' : 'border-transparent'"
                            >
                                <div class="mr-3 mt-1">
                                    <input 
                                        type="checkbox" 
                                        :checked="lesson.progress?.is_completed" 
                                        readonly
                                        class="rounded border-gray-600 bg-gray-700 text-blue-500 cursor-default"
                                    >
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-200 line-clamp-2" :class="{ 'text-blue-400': currentLesson?.id === lesson.id }">
                                        {{ lesson.title }}
                                    </p>
                                    <div class="flex items-center text-xs text-gray-500 mt-1">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                        {{ formatDuration(lesson.duration) }}
                                    </div>
                                </div>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #374151;
    border-radius: 10px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #4b5563;
}

/* Video.js Premium Look */
:deep(.video-js) {
    font-family: inherit;
    width: 100% !important;
}

:deep(.vjs-big-play-button) {
    background-color: rgba(59, 130, 246, 0.8) !important;
    border-radius: 50% !important;
    width: 2.5em !important;
    height: 2.5em !important;
    line-height: 2.3em !important;
    margin-top: -1.25em !important;
    margin-left: -1.25em !important;
    border: none !important;
    backdrop-filter: blur(4px);
}

:deep(.video-js .vjs-control-bar) {
    background-color: rgba(17, 24, 39, 0.9) !important;
    backdrop-filter: blur(8px);
}

:deep(.vjs-play-progress) {
    background-color: #3b82f6 !important;
}

:deep(.vjs-slider-bar::before) {
    color: #3b82f6 !important;
}
</style>
