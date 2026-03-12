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

        <div class="flex flex-col lg:flex-row h-[calc(100vh-64px)] overflow-hidden bg-[#0a0f1d]">
            <!-- Main Video Content Area -->
            <div class="flex-1 flex flex-col overflow-y-auto custom-scrollbar bg-[#0a0f1d]">
                <!-- Video Player Container -->
                <div class="relative bg-black w-full shadow-2xl flex-shrink-0" @contextmenu.prevent>
                    <div v-if="currentLesson" class="w-full aspect-video max-h-[70vh]">
                        <!-- Video.js Player -->
                        <div v-show="!isVideoLoading && currentLesson.video_path" class="w-full h-full vjs-big-play-centered">
                            <video 
                                id="my-video"
                                class="video-js vjs-default-skin vjs-big-play-centered w-full h-full"
                                playsinline
                                webkit-playsinline
                                controlslist="nodownload"
                                disablePictureInPicture
                            ></video>
                        </div>

                        <!-- Loading State -->
                        <div v-if="isVideoLoading" class="flex flex-col items-center justify-center h-full text-white bg-[#0a0f1d]">
                            <div class="relative w-16 h-16 mb-6">
                                <div class="absolute inset-0 border-4 border-blue-500/20 rounded-full"></div>
                                <div class="absolute inset-0 border-4 border-blue-500 border-t-transparent rounded-full animate-spin"></div>
                                <div class="absolute inset-0 flex items-center justify-center text-xs font-bold text-blue-400">
                                    {{ downloadProgress }}%
                                </div>
                            </div>
                            <p class="text-xl font-bold tracking-tight">Securing your stream...</p>
                            <p class="text-sm text-slate-500 mt-2">Initial processing for secure playback</p>
                        </div>

                        <!-- Error/No Video State -->
                        <div v-else-if="!currentLesson.video_path" class="flex flex-col items-center justify-center h-full text-white bg-[#0a0f1d]">
                             <div class="w-20 h-20 bg-slate-800/50 rounded-full flex items-center justify-center mb-6 border border-white/5">
                                <svg class="w-10 h-10 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                             </div>
                            <p class="text-2xl font-black">No video available</p>
                            <p class="text-slate-500 mt-2">This lesson might contain only text or documents.</p>
                        </div>
                    </div>
                </div>

                <!-- Lesson Navigation & Info -->
                <div class="p-10 max-w-5xl mx-auto w-full">
                    <!-- Navigation Buttons (Prev/Next) -->
                    <div class="flex justify-between items-center mb-10 bg-[#161d2e] border border-white/5 p-2 rounded-2xl shadow-xl backdrop-blur-sm">
                        <button 
                            @click="goToPrev"
                            :disabled="!prevLesson"
                            class="flex items-center gap-3 px-6 py-3 rounded-xl text-[13px] font-bold transition-all duration-300"
                            :class="prevLesson ? 'text-slate-300 hover:text-white hover:bg-white/5' : 'text-slate-600 cursor-not-allowed opacity-50'"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                            <span>Previous</span>
                        </button>

                        <div class="hidden sm:flex flex-col items-center">
                            <span class="text-[10px] text-slate-500 uppercase tracking-[2px] font-black mb-1">Learning Track</span>
                            <div class="flex items-center gap-1.5">
                                <div v-for="i in allLessons.length" :key="i" 
                                    class="w-1.5 h-1.5 rounded-full transition-all duration-300"
                                    :class="i - 1 === currentLessonIndex ? 'w-6 bg-blue-500 shadow-[0_0_10px_rgba(59,130,246,0.5)]' : 'bg-slate-700'"
                                ></div>
                            </div>
                        </div>

                        <button 
                            @click="goToNext"
                            :disabled="!nextLesson"
                            class="flex items-center gap-3 px-6 py-3 rounded-xl text-[13px] font-bold transition-all duration-300"
                            :class="nextLesson ? 'text-white bg-blue-600 hover:bg-blue-500 shadow-lg shadow-blue-500/20' : 'text-slate-600 cursor-not-allowed opacity-50'"
                        >
                            <span>Next Lesson</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>

                    <div class="mb-10">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="text-[10px] uppercase tracking-widest font-black text-blue-400 bg-blue-400/10 px-3 py-1 rounded-full border border-blue-400/20">
                                {{ course.sections.find(s => s.id === currentLesson?.section_id)?.title }}
                            </span>
                        </div>
                        <h1 class="text-4xl font-black text-white leading-tight mb-4">{{ currentLesson?.title || 'Select a lesson' }}</h1>
                        <div class="flex items-center gap-6">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center text-xs font-bold text-slate-300">
                                    {{ course.instructor?.name.charAt(0) }}
                                </div>
                                <span class="text-sm font-semibold text-slate-400">By {{ course.instructor?.name }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Navigation Tabs -->
                    <div class="flex items-center gap-8 border-b border-white/5 mb-8">
                        <button class="pb-4 text-sm font-bold text-white border-b-2 border-blue-500 relative transition-all">
                            Overview
                        </button>
                        <button class="pb-4 text-sm font-bold text-slate-500 hover:text-slate-300 transition-all">
                            Resources
                        </button>
                        <button class="pb-4 text-sm font-bold text-slate-500 hover:text-slate-300 transition-all">
                            Notes
                        </button>
                    </div>

                    <div class="prose prose-invert max-w-none prose-slate">
                        <div v-if="currentLesson?.content" v-html="currentLesson.content" class="text-slate-300 leading-relaxed text-lg"></div>
                        <div v-else class="flex flex-col items-center justify-center py-20 bg-white/5 rounded-3xl border border-dashed border-white/10">
                            <span class="text-4xl mb-4">📖</span>
                            <p class="text-slate-500 font-medium">No additional study materials provided for this lesson.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar: Course Content -->
            <div class="w-full lg:w-[420px] border-l border-white/5 bg-[#161d2e]/80 backdrop-blur-xl flex flex-col h-full shadow-2xl z-10">
                <div class="p-6 border-b border-white/5 shrink-0 flex items-center justify-between">
                    <h2 class="font-black text-white text-lg tracking-tight">Curriculum</h2>
                    <span class="text-[10px] font-black uppercase text-slate-500 bg-slate-800 px-2 py-0.5 rounded tracking-tighter">
                        {{ totalLessons }} Lessons
                    </span>
                </div>

                <!-- Progress Header -->
                <div class="p-6 bg-[#1c253d]/40 border-b border-white/5 shrink-0">
                    <div class="flex justify-between items-center mb-3">
                        <span class="text-xs font-bold text-slate-400">Course Completion</span>
                        <span class="text-blue-400 text-sm font-black">{{ progressPercentage }}%</span>
                    </div>
                    <div class="w-full bg-slate-900 rounded-full h-2 overflow-hidden border border-white/5 p-0.5">
                        <div 
                            class="bg-blue-500 h-full rounded-full transition-all duration-1000 shadow-[0_0_15px_rgba(59,130,246,0.6)]" 
                            :style="{ width: progressPercentage + '%' }"
                        ></div>
                    </div>
                </div>

                <!-- Sections List -->
                <div class="flex-1 overflow-y-auto custom-scrollbar">
                    <div v-for="(section, sIndex) in course.sections" :key="section.id" class="border-b border-white/5">
                        <button 
                            @click="toggleSection(section.id)"
                            class="w-full p-6 flex items-center justify-between text-left hover:bg-white/5 transition-all duration-300 group"
                        >
                            <div class="flex-1">
                                <span class="text-[10px] font-black text-slate-500 uppercase tracking-[2px] block mb-1">Section {{ sIndex + 1 }}</span>
                                <h3 class="font-bold text-white group-hover:text-blue-400 transition-colors">{{ section.title }}</h3>
                            </div>
                            <div class="w-8 h-8 rounded-lg bg-slate-800/50 flex items-center justify-center text-slate-500 group-hover:text-white group-hover:bg-blue-600 transition-all shadow-lg">
                                <svg 
                                    class="w-4 h-4 transform transition-transform duration-300"
                                    :class="{ 'rotate-180': activeSectionId === section.id }"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </button>

                        <div v-show="activeSectionId === section.id" class="bg-black/20">
                            <Link 
                                v-for="lesson in section.lessons" 
                                :key="lesson.id"
                                :href="route('courses.learn', { course: course.slug, lesson: lesson.slug })"
                                class="flex items-start gap-4 p-5 hover:bg-white/5 transition-all duration-300 border-l-[3px]"
                                :class="currentLesson?.id === lesson.id ? 'border-blue-500 bg-blue-500/5' : 'border-transparent'"
                            >
                                <div class="shrink-0 mt-1">
                                    <div 
                                        class="w-5 h-5 rounded-md flex items-center justify-center transition-all duration-300 border"
                                        :class="lesson.progress?.is_completed 
                                            ? 'bg-blue-600 border-blue-600 text-white' 
                                            : 'border-slate-700 bg-slate-800/50 text-transparent'"
                                    >
                                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20"><path d="M0 11l2-2 5 5L18 3l2 2L7 18z"/></svg>
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold tracking-tight leading-tight transition-colors" :class="currentLesson?.id === lesson.id ? 'text-white' : 'text-slate-400 group-hover:text-slate-200'">
                                        {{ lesson.title }}
                                    </p>
                                    <div class="flex items-center gap-3 text-[10px] text-slate-500 mt-2 font-black uppercase tracking-widest">
                                        <div class="flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                            </svg>
                                            {{ formatDuration(lesson.duration) }}
                                        </div>
                                        <div v-if="lesson.is_preview" class="text-blue-500">Preview</div>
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
    background: rgba(255, 255, 255, 0.05);
    border-radius: 10px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: rgba(255, 255, 255, 0.1);
}

/* Video.js Premium Look */
:deep(.video-js) {
    font-family: inherit;
    width: 100% !important;
}

:deep(.vjs-big-play-button) {
    background: rgba(59, 130, 246, 0.2) !important;
    border: 1px solid rgba(255, 255, 255, 0.1) !important;
    border-radius: 50% !important;
    width: 3em !important;
    height: 3em !important;
    line-height: 2.8em !important;
    margin-top: -1.5em !important;
    margin-left: -1.5em !important;
    backdrop-filter: blur(12px);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
}

:deep(.vjs-big-play-button:hover) {
    background: rgba(59, 130, 246, 0.4) !important;
    transform: scale(1.1) rotate(5deg) !important;
    box-shadow: 0 0 30px rgba(59, 130, 246, 0.4);
}

:deep(.video-js .vjs-control-bar) {
    background: rgba(10, 15, 29, 0.6) !important;
    backdrop-filter: blur(20px);
    height: 5em !important;
    padding: 0 1em;
}

:deep(.vjs-play-progress) {
    background: linear-gradient(to right, #3b82f6, #6366f1) !important;
    box-shadow: 0 0 20px rgba(59, 130, 246, 0.4);
}

:deep(.vjs-slider-bar::before) {
    color: #3b82f6 !important;
}
</style>
