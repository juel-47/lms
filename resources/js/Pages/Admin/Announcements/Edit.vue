<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { ref } from 'vue';

const props = defineProps({
    announcement: Object,
    courses: Array,
});

const isSubmitting = ref(false);

const form = useForm({
    title: props.announcement?.title || '',
    content: props.announcement?.content || '',
    type: props.announcement?.type || 'general',
    course_id: props.announcement?.course_id || '',
    is_published: props.announcement?.is_published || false,
});

const submit = () => {
    isSubmitting.value = true;
    form.put(route('admin.announcements.update', props.announcement.id), {
        onFinish: () => {
            isSubmitting.value = false;
        },
    });
};
</script>

<template>
    <AdminLayout>
        <Head title="Edit Announcement" />

        <template #header>
            <h2 class="text-[18px] font-bold text-slate-100">Edit Announcement</h2>
        </template>
        <template #sub-header>
            <div class="text-[12px] text-slate-500 mt-px">Update this announcement's details</div>
        </template>
        <template #actions>
            <Link 
                :href="route('admin.announcements.index')"
                class="flex items-center gap-2 px-4 py-2 bg-white/5 hover:bg-white/10 text-slate-300 rounded-lg text-[13px] font-semibold transition-colors"
            >
                ← Back to Announcements
            </Link>
        </template>

        <form @submit.prevent="submit" class="max-w-3xl">
            <div class="bg-[#161d2e] rounded-2xl p-6 md:p-8 border border-white/5 space-y-6 shadow-sm">
                <div>
                    <label class="block text-[12px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Title <span class="text-rose-500">*</span></label>
                    <input 
                        type="text" 
                        v-model="form.title"
                        required
                        class="w-full px-4 py-2.5 bg-[#0a0e1a]/50 border border-white/10 rounded-xl text-slate-200 text-[13px] focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/50 transition-colors placeholder:text-slate-600"
                        placeholder="Enter announcement title"
                    >
                    <p v-if="form.errors.title" class="mt-2 text-[12px] text-rose-500">{{ form.errors.title }}</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[12px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Type <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <select 
                                v-model="form.type"
                                class="w-full px-4 py-2.5 bg-[#0a0e1a]/50 border border-white/10 rounded-xl text-slate-200 text-[13px] focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/50 transition-colors appearance-none"
                            >
                                <option value="general">General</option>
                                <option value="course">Course</option>
                                <option value="promotion">Promotion</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </div>
                        </div>
                        <p v-if="form.errors.type" class="mt-2 text-[12px] text-rose-500">{{ form.errors.type }}</p>
                    </div>

                    <div v-if="form.type === 'course'">
                        <label class="block text-[12px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Course (Optional)</label>
                        <div class="relative">
                            <select 
                                v-model="form.course_id"
                                class="w-full px-4 py-2.5 bg-[#0a0e1a]/50 border border-white/10 rounded-xl text-slate-200 text-[13px] focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/50 transition-colors appearance-none"
                            >
                                <option value="">Select a course</option>
                                <option v-for="course in courses" :key="course.id" :value="course.id">
                                    {{ course.title }}
                                </option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </div>
                        </div>
                        <p v-if="form.errors.course_id" class="mt-2 text-[12px] text-rose-500">{{ form.errors.course_id }}</p>
                    </div>
                </div>

                <div>
                    <label class="block text-[12px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Content <span class="text-rose-500">*</span></label>
                    <textarea 
                        v-model="form.content"
                        required
                        rows="6"
                        class="w-full px-4 py-3 bg-[#0a0e1a]/50 border border-white/10 rounded-xl text-slate-200 text-[13px] focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/50 transition-colors placeholder:text-slate-600 resize-y"
                        placeholder="Enter announcement content"
                    ></textarea>
                    <p v-if="form.errors.content" class="mt-2 text-[12px] text-rose-500">{{ form.errors.content }}</p>
                </div>

                <div class="flex items-center">
                    <label class="relative flex items-center gap-3 cursor-pointer">
                        <input 
                            type="checkbox" 
                            id="is_published"
                            v-model="form.is_published"
                            class="peer sr-only"
                        >
                        <div class="w-11 h-6 bg-[#0a0e1a]/50 border border-white/10 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-500/50 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-slate-400 peer-checked:after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        <span class="text-[13px] font-semibold text-slate-300">Published</span>
                    </label>
                </div>

                <div class="flex items-center justify-end gap-3 pt-6 mt-6 border-t border-white/5">
                    <Link 
                        :href="route('admin.announcements.index')"
                        class="px-6 py-2.5 bg-white/5 hover:bg-white/10 text-slate-300 font-semibold rounded-xl text-[13px] transition-colors"
                    >
                        Cancel
                    </Link>
                    <button 
                        type="submit"
                        :disabled="isSubmitting"
                        class="px-6 py-2.5 bg-blue-600 hover:bg-blue-500 focus:ring-4 focus:ring-blue-500/20 text-white font-semibold rounded-xl text-[13px] transition-all shadow-lg shadow-blue-500/20 disabled:opacity-50 flex items-center gap-2"
                    >
                        <svg v-if="form.processing" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span>{{ isSubmitting ? 'Updating...' : 'Save Changes' }}</span>
                    </button>
                </div>
            </div>
        </form>
    </AdminLayout>
</template>
