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
    form.post(route('admin.courses.store'));
};
</script>

<template>
    <AdminLayout>
        <Head title="Create Course" />

        <template #header>
            <h2 class="text-xl font-semibold text-white">Create New Course</h2>
        </template>

        <template #actions>
            <Link 
                :href="route('admin.courses.index')" 
                class="text-gray-300 hover:text-white"
            >
                ← Back to Courses
            </Link>
        </template>

        <form @submit.prevent="submit" class="max-w-3xl">
            <div class="bg-gray-800 rounded-lg p-6 border border-gray-700 space-y-6">
                <!-- Title -->
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Course Title *</label>
                    <input 
                        v-model="form.title" 
                        type="text" 
                        class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="e.g., Complete Web Development Bootcamp"
                        required
                    >
                    <p v-if="form.errors.title" class="mt-1 text-sm text-red-500">{{ form.errors.title }}</p>
                </div>

                <!-- Subtitle -->
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Subtitle</label>
                    <input 
                        v-model="form.subtitle" 
                        type="text" 
                        class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="A short description"
                    >
                    <p v-if="form.errors.subtitle" class="mt-1 text-sm text-red-500">{{ form.errors.subtitle }}</p>
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Description</label>
                    <textarea 
                        v-model="form.description" 
                        rows="5" 
                        class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Detailed course description..."
                    ></textarea>
                    <p v-if="form.errors.description" class="mt-1 text-sm text-red-500">{{ form.errors.description }}</p>
                </div>

                <!-- Price and Level Row -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Price (USD) *</label>
                        <input 
                            v-model="form.price" 
                            type="number" 
                            step="0.01" 
                            class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="49.99"
                            required
                        >
                        <p v-if="form.errors.price" class="mt-1 text-sm text-red-500">{{ form.errors.price }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Level *</label>
                        <select 
                            v-model="form.level" 
                            class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required
                        >
                            <option value="all">All Levels</option>
                            <option value="beginner">Beginner</option>
                            <option value="intermediate">Intermediate</option>
                            <option value="expert">Expert</option>
                        </select>
                        <p v-if="form.errors.level" class="mt-1 text-sm text-red-500">{{ form.errors.level }}</p>
                    </div>
                </div>

                <!-- Category -->
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Category *</label>
                    <select 
                        v-model="form.category_id" 
                        class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >
                        <option value="">Select a category</option>
                        <option v-for="category in categories" :key="category.id" :value="category.id">
                            {{ category.name }}
                        </option>
                    </select>
                    <p v-if="form.errors.category_id" class="mt-1 text-sm text-red-500">{{ form.errors.category_id }}</p>
                </div>

                <!-- Thumbnail -->
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Course Thumbnail</label>
                    <input 
                        type="file" 
                        @change="handleThumbnailChange" 
                        accept="image/*"
                        class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:bg-blue-600 file:text-white hover:file:bg-blue-700"
                    >
                    <p v-if="form.errors.thumbnail" class="mt-1 text-sm text-red-500">{{ form.errors.thumbnail }}</p>
                    
                    <div v-if="thumbnailPreview" class="mt-4">
                        <img :src="thumbnailPreview" alt="Preview" class="w-48 h-32 object-cover rounded-lg">
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex items-center justify-end space-x-4 pt-4 border-t border-gray-700">
                    <Link 
                        :href="route('admin.courses.index')" 
                        class="px-6 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded-lg transition"
                    >
                        Cancel
                    </Link>
                    <button 
                        type="submit" 
                        :disabled="form.processing"
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition disabled:opacity-50"
                    >
                        {{ form.processing ? 'Creating...' : 'Create Course' }}
                    </button>
                </div>
            </div>
        </form>
    </AdminLayout>
</template>
