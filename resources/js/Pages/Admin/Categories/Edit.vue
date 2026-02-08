<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    category: Object,
    parentCategories: Array,
});

const form = useForm({
    name: props.category.name,
    description: props.category.description,
    parent_id: props.category.parent_id,
    icon: null,
});

const iconPreview = ref(props.category.icon ? `/storage/${props.category.icon}` : null);

const handleIconChange = (event) => {
    const file = event.target.files[0];
    if (file) {
        form.icon = file;
        iconPreview.value = URL.createObjectURL(file);
    }
};

const submit = () => {
    form.post(route('admin.categories.update', props.category.id), {
        _method: 'put',
    });
};
</script>

<template>
    <AdminLayout>
        <Head title="Edit Category" />

        <template #header>
            <h2 class="text-xl font-semibold text-white">Edit Category</h2>
        </template>

        <template #actions>
            <Link 
                :href="route('admin.categories.index')" 
                class="text-gray-300 hover:text-white"
            >
                ← Back to Categories
            </Link>
        </template>

        <form @submit.prevent="submit" class="max-w-2xl">
            <div class="bg-gray-800 rounded-lg p-6 border border-gray-700 space-y-6">
                <!-- Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Category Name *</label>
                    <input 
                        v-model="form.name" 
                        type="text" 
                        class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >
                    <p v-if="form.errors.name" class="mt-1 text-sm text-red-500">{{ form.errors.name }}</p>
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Description</label>
                    <textarea 
                        v-model="form.description" 
                        rows="3" 
                        class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                    ></textarea>
                    <p v-if="form.errors.description" class="mt-1 text-sm text-red-500">{{ form.errors.description }}</p>
                </div>

                <!-- Parent Category -->
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Parent Category</label>
                    <select 
                        v-model="form.parent_id" 
                        class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                        <option value="">None (Top Level)</option>
                        <option v-for="parent in parentCategories" :key="parent.id" :value="parent.id">
                            {{ parent.name }}
                        </option>
                    </select>
                    <p v-if="form.errors.parent_id" class="mt-1 text-sm text-red-500">{{ form.errors.parent_id }}</p>
                </div>

                <!-- Icon -->
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Category Icon</label>
                    <input 
                        type="file" 
                        @change="handleIconChange" 
                        accept="image/*"
                        class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:bg-blue-600 file:text-white hover:file:bg-blue-700"
                    >
                    <p v-if="form.errors.icon" class="mt-1 text-sm text-red-500">{{ form.errors.icon }}</p>
                    
                    <div v-if="iconPreview" class="mt-4">
                        <p class="text-sm text-gray-400 mb-2">Current Icon:</p>
                        <img :src="iconPreview" alt="Preview" class="w-20 h-20 object-cover rounded-lg">
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex items-center justify-end space-x-4 pt-4 border-t border-gray-700">
                    <Link 
                        :href="route('admin.categories.index')" 
                        class="px-6 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded-lg transition"
                    >
                        Cancel
                    </Link>
                    <button 
                        type="submit" 
                        :disabled="form.processing"
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition disabled:opacity-50"
                    >
                        {{ form.processing ? 'Updating...' : 'Update Category' }}
                    </button>
                </div>
            </div>
        </form>
    </AdminLayout>
</template>
