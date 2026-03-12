<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, computed, watch } from 'vue';
import draggable from 'vuedraggable';

import AdminLayout from '@/Layouts/AdminLayout.vue';
import VideoPlayer from '@/Components/VideoPlayer.vue';

const props = defineProps({
    course: Object,
});

const user = usePage().props.auth.user;
const rolePrefix = computed(() => user.role === 'admin' ? 'admin' : 'instructor');

const sections = ref(props.course.sections || []);

// Sync sections ref with props when they change
watch(() => props.course.sections, (newSections) => {
    sections.value = [...newSections];
}, { deep: true });
const showAddSection = ref(false);
const newSectionTitle = ref('');
const editingSection = ref(null);
const showAddLesson = ref(null);
const editingLesson = ref(null);
const newLesson = ref({
    title: '',
    type: 'video',
    duration: 0,
    is_preview: false,
    video: null,
});
const editLesson = ref({
    id: null,
    title: '',
    type: 'video',
    duration: 0,
    is_preview: false,
    video: null,
});
const uploadProgress = ref(0);
const durationInput = ref('');
const editDurationInput = ref('');

// Convert MM:SS to seconds
const convertDurationToSeconds = (timeString) => {
    if (!timeString) return 0;
    const parts = timeString.split(':');
    if (parts.length === 2) {
        const minutes = parseInt(parts[0]) || 0;
        const seconds = parseInt(parts[1]) || 0;
        return (minutes * 60) + seconds;
    }
    return parseInt(timeString) || 0;
};

// Add new section
const addSection = () => {
    if (!newSectionTitle.value.trim()) return;

    router.post(route(`${rolePrefix.value}.courses.sections.store`, props.course.id), {
        title: newSectionTitle.value,
    }, {
        preserveScroll: true,
        onSuccess: () => {
            newSectionTitle.value = '';
            showAddSection.value = false;
        },
    });
};

// Update section title
const updateSection = (section) => {
    router.put(route(`${rolePrefix.value}.courses.sections.update`, [props.course.id, section.id]), {
        title: section.title,
    }, {
        preserveScroll: true,
        onSuccess: () => {
            editingSection.value = null;
        },
    });
};

// Delete section
const deleteSection = (sectionId) => {
    if (!confirm('Are you sure? This will delete all lessons in this section.')) return;

    router.delete(route(`${rolePrefix.value}.courses.sections.destroy`, [props.course.id, sectionId]), {
        preserveScroll: true,
    });
};

// Reorder sections
const onSectionReorder = () => {
    const updates = sections.value.map((section, index) => ({
        id: section.id,
        sort_order: index + 1,
    }));

    router.post(route(`${rolePrefix.value}.courses.sections.reorder`, props.course.id), {
        sections: updates,
    }, {
        preserveScroll: true,
    });
};

// Add lesson
const addLesson = (sectionId) => {
    if (!newLesson.value.title.trim()) {
        alert('Please enter a lesson title');
        return;
    }

    const formData = new FormData();
    formData.append('title', newLesson.value.title);
    formData.append('type', newLesson.value.type);
    
    // Convert duration from MM:SS to seconds
    const durationInSeconds = convertDurationToSeconds(durationInput.value);
    formData.append('duration', durationInSeconds);
    
    formData.append('is_preview', newLesson.value.is_preview ? '1' : '0');
    
    if (newLesson.value.video) {
        formData.append('video', newLesson.value.video);
    }

    router.post(route(`${rolePrefix.value}.courses.sections.lessons.store`, [props.course.id, sectionId]), formData, {
        preserveScroll: true,
        onSuccess: () => {
            showAddLesson.value = null;
            resetLessonForm();
        },
        onError: (errors) => {
            console.error('Lesson creation errors:', errors);
            alert('Error creating lesson: ' + Object.values(errors).join(', '));
        },
        onProgress: (progress) => {
            if (progress.percentage) {
                uploadProgress.value = Math.round(progress.percentage);
            }
        },
        onFinish: () => {
            uploadProgress.value = 0;
        },
    });
};

// Delete lesson
const deleteLesson = (sectionId, lessonId) => {
    if (!confirm('Are you sure you want to delete this lesson?')) return;

    router.delete(route(`${rolePrefix.value}.courses.sections.lessons.destroy`, [props.course.id, sectionId, lessonId]), {
        preserveScroll: true,
    });
};

// Start editing lesson
const startEditLesson = (sectionId, lesson) => {
    editingLesson.value = lesson.id;
    editLesson.value = {
        duration: lesson.duration,
        is_preview: lesson.is_preview,
        video: null,
    };
    // Convert seconds to MM:SS for display
    const mins = Math.floor(lesson.duration / 60);
    const secs = Math.floor(lesson.duration % 60);
    editDurationInput.value = `${mins}:${secs.toString().padStart(2, '0')}`;
};

// Update lesson
const updateLesson = (sectionId, lessonId) => {
    const formData = new FormData();
    formData.append('title', editLesson.value.title);
    formData.append('type', editLesson.value.type);
    
    const durationInSeconds = convertDurationToSeconds(editDurationInput.value);
    formData.append('duration', durationInSeconds);
    
    formData.append('is_preview', editLesson.value.is_preview ? '1' : '0');
    
    if (editLesson.value.video) {
        formData.append('video', editLesson.value.video);
    }

    router.post(route(`${rolePrefix.value}.courses.sections.lessons.update`, [props.course.id, sectionId, lessonId]), {
        ...Object.fromEntries(formData),
        _method: 'PUT',
    }, {
        preserveScroll: true,
        onSuccess: () => {
            editingLesson.value = null;
        },
        onError: (errors) => {
            console.error('Lesson update errors:', errors);
            alert('Error updating lesson: ' + Object.values(errors).join(', '));
        },
    });
};

// Cancel editing
const cancelEditLesson = () => {
    editingLesson.value = null;
    editLesson.value = {
        id: null,
        title: '',
        type: 'video',
        duration: 0,
        is_preview: false,
        video: null,
    };
    editDurationInput.value = '';
};

// Reorder lessons
const onLessonReorder = (sectionId, lessons) => {
    const updates = lessons.map((lesson, index) => ({
        id: lesson.id,
        sort_order: index + 1,
    }));

    router.post(route(`${rolePrefix.value}.courses.sections.lessons.reorder`, [props.course.id, sectionId]), {
        lessons: updates,
    }, {
        preserveScroll: true,
    });
};

const handleVideoChange = (event) => {
    newLesson.value.video = event.target.files[0];
};

const resetLessonForm = () => {
    newLesson.value = {
        title: '',
        type: 'video',
        duration: 0,
        is_preview: false,
        video: null,
    };
    durationInput.value = '';
    uploadProgress.value = 0;
};

const formatDuration = (seconds) => {
    if (!seconds || seconds === 0) return '0:00';
    const mins = Math.floor(seconds / 60);
    const secs = Math.floor(seconds % 60);
    return `${mins}:${secs.toString().padStart(2, '0')}`;
};
</script>

<template>
    <AdminLayout>
        <Head :title="`Curriculum - ${course.title}`" />

        <template #header>
            <div>
                <h2 class="text-xl font-semibold text-white">Curriculum Builder</h2>
                <p class="text-sm text-gray-400">{{ course.title }}</p>
            </div>
        </template>

        <template #actions>
            <Link :href="route(`${rolePrefix.value}.courses.index`)" class="text-gray-300 hover:text-white">
                ← Back to Courses
            </Link>
        </template>

        <!-- Add Section Button -->
        <div class="mb-6">
            <button 
                v-if="!showAddSection"
                @click="showAddSection = true" 
                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition flex items-center"
            >
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Add Section
            </button>

            <!-- Add Section Form -->
            <div v-else class="bg-gray-800 rounded-lg p-4 border border-gray-700 max-w-md">
                <input 
                    v-model="newSectionTitle"
                    type="text" 
                    placeholder="Section title (e.g., Introduction to Web Development)"
                    class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500 mb-3"
                    @keyup.enter="addSection"
                >
                <div class="flex space-x-2">
                    <button @click="addSection" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm">
                        Add
                    </button>
                    <button @click="showAddSection = false; newSectionTitle = ''" class="px-4 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded-lg text-sm">
                        Cancel
                    </button>
                </div>
            </div>
        </div>

        <!-- Sections List -->
        <draggable 
            v-model="sections" 
            @end="onSectionReorder"
            item-key="id"
            handle=".drag-handle"
            class="space-y-4"
        >
            <template #item="{ element: section, index }">
                <div class="bg-gray-800 rounded-lg border border-gray-700 overflow-hidden">
                    <!-- Section Header -->
                    <div class="bg-gray-750 px-6 py-4 flex items-center justify-between border-b border-gray-700">
                        <div class="flex items-center flex-1">
                            <svg class="drag-handle w-5 h-5 text-gray-500 cursor-move mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16" />
                            </svg>
                            
                            <input 
                                v-if="editingSection === section.id"
                                v-model="section.title"
                                @blur="updateSection(section)"
                                @keyup.enter="updateSection(section)"
                                class="flex-1 px-3 py-1 bg-gray-700 border border-gray-600 rounded text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                            >
                            <h3 v-else @click="editingSection = section.id" class="text-lg font-semibold text-white cursor-pointer hover:text-blue-400">
                                Section {{ index + 1 }}: {{ section.title }}
                            </h3>
                        </div>

                        <div class="flex items-center space-x-2">
                            <span class="text-sm text-gray-400">{{ section.lessons?.length || 0 }} lessons</span>
                            <button @click="deleteSection(section.id)" class="text-red-400 hover:text-red-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Lessons List -->
                    <div class="p-4">
                        <draggable 
                            v-model="section.lessons" 
                            @end="onLessonReorder(section.id, section.lessons)"
                            item-key="id"
                            handle=".lesson-drag-handle"
                            class="space-y-2"
                        >
                            <template #item="{ element: lesson, index: lessonIndex }">
                                <div :key="lesson.id">
                                    <div v-if="editingLesson !== lesson.id" class="flex items-center justify-between bg-gray-700 rounded-lg px-4 py-3 hover:bg-gray-650">
                                        <div class="flex items-center flex-1">
                                            <svg class="lesson-drag-handle w-4 h-4 text-gray-500 cursor-move mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16" />
                                            </svg>
                                            
                                            <svg class="w-5 h-5 text-blue-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>

                                            <div class="flex-1">
                                                <div class="flex items-center gap-2">
                                                    <p class="text-white font-medium">{{ lessonIndex + 1 }}. {{ lesson.title }}</p>
                                                    <span v-if="lesson.is_preview" class="text-xs bg-green-600 text-white px-2 py-0.5 rounded">Preview</span>
                                                </div>
                                                <p class="text-sm text-gray-400">{{ formatDuration(lesson.duration) }}</p>
                                            </div>
                                        </div>

                                        <div class="flex items-center space-x-2">
                                            <button @click="startEditLesson(section.id, lesson)" class="text-blue-400 hover:text-blue-300">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>
                                            <button @click="deleteLesson(section.id, lesson.id)" class="text-red-400 hover:text-red-300">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>

                                    <div v-else class="bg-gray-750 rounded-lg p-4 border border-blue-500">
                                        <input 
                                            v-model="editLesson.title"
                                            type="text" 
                                            placeholder="Lesson title"
                                            class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500 mb-3"
                                        >

                                        <div class="grid grid-cols-2 gap-3 mb-3">
                                            <select v-model="editLesson.type" class="px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                <option value="video">Video</option>
                                                <option value="quiz">Quiz</option>
                                                <option value="document">Document</option>
                                            </select>

                                            <div>
                                                <input 
                                                    v-model="editDurationInput"
                                                    type="text" 
                                                    placeholder="9:45 or 585"
                                                    class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                >
                                                <p class="text-xs text-gray-400 mt-1">Format: MM:SS</p>
                                            </div>
                                        </div>

                                        <label class="flex items-center text-gray-300 mb-3">
                                            <input v-model="editLesson.is_preview" type="checkbox" class="mr-2">
                                            Free Preview
                                        </label>

                                        <!-- Video Player Preview -->
                                        <div v-if="editLesson.type === 'video'" class="mb-4">
                                            <!-- Prefer HLS if available -->
                                            <div v-if="editLesson.id" class="mt-2">
                                                <p class="text-sm text-gray-400 mb-1">Preview:</p>
                                                <VideoPlayer 
                                                    :source="route('admin.lessons.stream', editLesson.id)" 
                                                />
                                            </div>
                                        </div>

                                        <div class="flex space-x-2">
                                            <button @click="updateLesson(section.id, lesson.id)" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm">
                                                Save
                                            </button>
                                            <button @click="cancelEditLesson" class="px-4 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded-lg text-sm">
                                                Cancel
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </draggable>

                        <!-- Add Lesson Button -->
                        <button 
                            v-if="showAddLesson !== section.id"
                            @click="showAddLesson = section.id" 
                            class="mt-3 w-full px-4 py-2 bg-gray-700 hover:bg-gray-600 text-gray-300 rounded-lg transition flex items-center justify-center"
                        >
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Add Lesson
                        </button>

                        <!-- Add Lesson Form -->
                        <div v-else class="mt-3 bg-gray-750 rounded-lg p-4 border border-gray-600">
                            <input 
                                v-model="newLesson.title"
                                type="text" 
                                placeholder="Lesson title"
                                class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500 mb-3"
                            >

                            <div class="grid grid-cols-2 gap-3 mb-3">
                                <select v-model="newLesson.type" class="px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="video">Video</option>
                                    <option value="quiz">Quiz</option>
                                    <option value="document">Document</option>
                                </select>

                                <div>
                                    <input 
                                        v-model="durationInput"
                                        type="text" 
                                        placeholder="9:45 or 585"
                                        class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    >
                                    <p class="text-xs text-gray-400 mt-1">Format: MM:SS (e.g., 9:45)</p>
                                </div>
                            </div>

                            <input 
                                v-if="newLesson.type === 'video'"
                                type="file" 
                                accept="video/*"
                                @change="handleVideoChange"
                                class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:bg-blue-600 file:text-white hover:file:bg-blue-700 mb-3"
                            >

                            <label class="flex items-center text-gray-300 mb-3">
                                <input v-model="newLesson.is_preview" type="checkbox" class="mr-2">
                                Free Preview
                            </label>

                            <div v-if="uploadProgress > 0" class="mb-3">
                                <div class="w-full bg-gray-600 rounded-full h-2">
                                    <div class="bg-blue-600 h-2 rounded-full transition-all" :style="{ width: uploadProgress + '%' }"></div>
                                </div>
                                <p class="text-sm text-gray-400 mt-1">Uploading: {{ uploadProgress }}%</p>
                            </div>

                            <div class="flex space-x-2">
                                <button @click="addLesson(section.id)" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm">
                                    Add Lesson
                                </button>
                                <button @click="showAddLesson = null; resetLessonForm()" class="px-4 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded-lg text-sm">
                                    Cancel
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </draggable>

        <!-- Empty State -->
        <div v-if="!sections || sections.length === 0" class="text-center py-12">
            <svg class="w-16 h-16 text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
            <p class="text-gray-400">No sections yet. Click "Add Section" to get started.</p>
        </div>
    </AdminLayout>
</template>

<style scoped>
.bg-gray-750 {
    background-color: #2d3748;
}
.bg-gray-650 {
    background-color: #3a4556;
}
</style>
