<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    course: Object,
    categories: Array,
});

const form = useForm({
    title: props.course.title || '',
    subtitle: props.course.subtitle || '',
    description: props.course.description || '',
    price: props.course.price || '',
    level: props.course.level || 'all',
    status: props.course.status || 'draft',
    category_id: props.course.category_id || '',
    thumbnail: null,
    _method: 'PUT',
});

const thumbnailPreview = ref(props.course.thumbnail_url || null);

const handleThumbnailChange = (event) => {
    const file = event.target.files[0];
    if (file) {
        form.thumbnail = file;
        thumbnailPreview.value = URL.createObjectURL(file);
    }
};

const submit = () => {
    form.post(route('admin.courses.update', props.course.id));
};
</script>

<template>
    <AdminLayout>
        <Head title="Edit Course" />

        <template #header>
            <h2 class="text-[18px] font-bold text-slate-100">Edit Course</h2>
        </template>
        <template #sub-header>
            <div class="text-[12px] text-slate-500 mt-px">Update course details and pricing</div>
        </template>
        <template #actions>
            <Link 
                :href="route('admin.courses.index')" 
                class="flex items-center gap-2 px-4 py-2 bg-white/5 hover:bg-white/10 text-slate-300 rounded-lg text-[13px] font-semibold transition-colors"
            >
                ← Back to Courses
            </Link>
        </template>

        <form @submit.prevent="submit" class="max-w-4xl">
            <div class="bg-[#161d2e] rounded-2xl p-6 md:p-8 border border-white/5 space-y-6 shadow-sm">
                <!-- Title -->
                <div>
                    <label class="block text-[12px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Course Title <span class="text-rose-500">*</span></label>
                    <input 
                        v-model="form.title" 
                        type="text" 
                        class="w-full px-4 py-2.5 bg-[#0a0e1a]/50 border border-white/10 rounded-xl text-slate-200 text-[13px] focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/50 transition-colors placeholder:text-slate-600"
                        required
                    >
                    <p v-if="form.errors.title" class="mt-2 text-[12px] text-rose-500">{{ form.errors.title }}</p>
                </div>

                <!-- Subtitle -->
                <div>
                    <label class="block text-[12px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Subtitle</label>
                    <input 
                        v-model="form.subtitle" 
                        type="text" 
                        class="w-full px-4 py-2.5 bg-[#0a0e1a]/50 border border-white/10 rounded-xl text-slate-200 text-[13px] focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/50 transition-colors placeholder:text-slate-600"
                    >
                    <p v-if="form.errors.subtitle" class="mt-2 text-[12px] text-rose-500">{{ form.errors.subtitle }}</p>
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-[12px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Detailed Description</label>
                    <textarea 
                        v-model="form.description" 
                        rows="6" 
                        class="w-full px-4 py-3 bg-[#0a0e1a]/50 border border-white/10 rounded-xl text-slate-200 text-[13px] focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/50 transition-colors placeholder:text-slate-600 resize-y"
                    ></textarea>
                    <p v-if="form.errors.description" class="mt-2 text-[12px] text-rose-500">{{ form.errors.description }}</p>
                </div>

                <!-- Price, Level, and Status Row -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-[12px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Price (USD) <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <span class="text-slate-500 font-medium">$</span>
                            </div>
                            <input 
                                v-model="form.price" 
                                type="number" 
                                step="0.01" 
                                class="w-full pl-8 pr-4 py-2.5 bg-[#0a0e1a]/50 border border-white/10 rounded-xl text-emerald-400 font-mono text-[14px] font-bold focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/50 transition-colors placeholder:text-slate-600"
                                required
                            >
                        </div>
                        <p v-if="form.errors.price" class="mt-2 text-[12px] text-rose-500">{{ form.errors.price }}</p>
                    </div>

                    <div>
                        <label class="block text-[12px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Level <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <select 
                                v-model="form.level" 
                                class="w-full px-4 py-2.5 bg-[#0a0e1a]/50 border border-white/10 rounded-xl text-slate-200 text-[13px] focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/50 transition-colors appearance-none"
                                required
                            >
                                <option value="all">All Levels</option>
                                <option value="beginner">Beginner</option>
                                <option value="intermediate">Intermediate</option>
                                <option value="expert">Expert</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </div>
                        </div>
                        <p v-if="form.errors.level" class="mt-2 text-[12px] text-rose-500">{{ form.errors.level }}</p>
                    </div>

                    <div>
                        <label class="block text-[12px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Status <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <select 
                                v-model="form.status" 
                                class="w-full px-4 py-2.5 bg-[#0a0e1a]/50 border border-white/10 rounded-xl text-slate-200 text-[13px] focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/50 transition-colors appearance-none"
                                required
                            >
                                <option value="draft">Draft</option>
                                <option value="pending">Pending Review</option>
                                <option value="published">Published</option>
                                <option value="archived">Archived</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </div>
                        </div>
                        <p v-if="form.errors.status" class="mt-2 text-[12px] text-rose-500">{{ form.errors.status }}</p>
                    </div>
                </div>

                <!-- Category -->
                <div>
                    <label class="block text-[12px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Category <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <select 
                            v-model="form.category_id" 
                            class="w-full px-4 py-2.5 bg-[#0a0e1a]/50 border border-white/10 rounded-xl text-slate-200 text-[13px] focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/50 transition-colors appearance-none"
                            required
                        >
                            <option value="" disabled>Select a category</option>
                            <option v-for="category in categories" :key="category.id" :value="category.id">
                                {{ category.name }}
                            </option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                        </div>
                    </div>
                    <p v-if="form.errors.category_id" class="mt-2 text-[12px] text-rose-500">{{ form.errors.category_id }}</p>
                </div>

                <!-- Thumbnail -->
                <div>
                    <label class="block text-[12px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Course Thumbnail</label>
                    <div class="flex items-start gap-6">
                        <div class="flex-1">
                            <div class="relative border-2 border-dashed border-white/10 rounded-xl hover:border-blue-500/50 transition-colors bg-[#0a0e1a]/30">
                                <input 
                                    type="file" 
                                    @change="handleThumbnailChange" 
                                    accept="image/*"
                                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                >
                                <div class="px-6 py-8 text-center">
                                    <svg class="mx-auto h-10 w-10 text-slate-500 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <p class="text-[13px] text-slate-300 font-medium">Click to upload or drag and drop</p>
                                    <p class="text-[11px] text-slate-500 mt-1">PNG, JPG, GIF up to 5MB</p>
                                </div>
                            </div>
                            <p v-if="form.errors.thumbnail" class="mt-2 text-[12px] text-rose-500">{{ form.errors.thumbnail }}</p>
                        </div>
                        
                        <div v-if="thumbnailPreview" class="shrink-0 flex flex-col gap-2">
                            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Current Image</span>
                            <div class="w-48 aspect-video rounded-xl overflow-hidden border border-white/10 shadow-lg relative group bg-[#0a0e1a]/50">
                                <img :src="thumbnailPreview" alt="Preview" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                    <span class="text-white text-[11px] font-bold uppercase tracking-wider">Preview</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex items-center justify-end gap-3 pt-6 mt-6 border-t border-white/5">
                    <Link 
                        :href="route('admin.courses.index')" 
                        class="px-6 py-2.5 bg-white/5 hover:bg-white/10 text-slate-300 font-semibold rounded-xl text-[13px] transition-colors"
                    >
                        Cancel
                    </Link>
                    <button 
                        type="submit" 
                        :disabled="form.processing"
                        class="px-6 py-2.5 bg-blue-600 hover:bg-blue-500 focus:ring-4 focus:ring-blue-500/20 text-white font-semibold rounded-xl text-[13px] transition-all shadow-lg shadow-blue-500/20 disabled:opacity-50 flex items-center gap-2"
                    >
                        <svg v-if="form.processing" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span>{{ form.processing ? 'Saving...' : 'Save Changes' }}</span>
                    </button>
                </div>
            </div>
        </form>
    </AdminLayout>
</template>
