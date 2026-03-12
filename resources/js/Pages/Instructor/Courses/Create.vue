<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    categories: Array,
});

const form = useForm({
    title: '',
    subtitle: '',
    description: '',
    price: '',
    level: 'all',
    category_id: '',
    thumbnail: null,
});

const thumbnailPreview = ref(null);

const handleThumbnailChange = (event) => {
    const file = event.target.files[0];
    if (file) {
        form.thumbnail = file;
        thumbnailPreview.value = URL.createObjectURL(file);
    }
};

const submit = () => {
    form.post(route('instructor.courses.store'));
};
</script>

<template>
    <AdminLayout>
        <Head title="Create Course" />

        <template #header>
            <h2 class="text-[18px] font-bold text-slate-100">Create New Course</h2>
        </template>
        <template #sub-header>
            <div class="text-[12px] text-slate-500 mt-px">Start building your educational content</div>
        </template>
        <template #actions>
            <Link 
                :href="route('instructor.courses.index')" 
                class="flex items-center gap-2 px-4 py-2 bg-white/5 hover:bg-white/10 text-slate-300 rounded-lg text-[13px] font-semibold transition-colors"
            >
                ← My Courses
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
                        placeholder="e.g., Mastering Vue.js and Laravel"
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
                        placeholder="A short punchy line for your card"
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
                        placeholder="Outline the course curriculum and goals..."
                    ></textarea>
                    <p v-if="form.errors.description" class="mt-2 text-[12px] text-rose-500">{{ form.errors.description }}</p>
                </div>

                <!-- Price and Level Row -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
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
                                placeholder="0.00"
                                required
                            >
                        </div>
                        <p v-if="form.errors.price" class="mt-2 text-[12px] text-rose-500">{{ form.errors.price }}</p>
                    </div>

                    <div>
                        <label class="block text-[12px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Level <span class="text-rose-500">*</span></label>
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
                    </div>
                </div>

                <!-- Category -->
                <div>
                    <label class="block text-[12px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Category <span class="text-rose-500">*</span></label>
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
                                </div>
                            </div>
                        </div>
                        <div v-if="thumbnailPreview" class="shrink-0">
                            <img :src="thumbnailPreview" alt="Preview" class="w-48 aspect-video rounded-xl object-cover border border-white/10 shadow-lg">
                        </div>
                    </div>
                </div>

                <!-- Submit -->
                <div class="flex items-center justify-end gap-3 pt-6 border-t border-white/5">
                    <button 
                        type="submit" 
                        :disabled="form.processing"
                        class="px-6 py-2.5 bg-blue-600 hover:bg-blue-500 text-white font-semibold rounded-xl text-[13px] transition-all shadow-lg shadow-blue-500/20 disabled:opacity-50"
                    >
                        {{ form.processing ? 'Creating...' : 'Create Course' }}
                    </button>
                </div>
            </div>
        </form>
    </AdminLayout>
</template>
