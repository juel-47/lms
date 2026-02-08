<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

defineProps({
    courses: Object,
});

const deleteCourse = (id) => {
    if (confirm('Are you sure you want to delete this course?')) {
        router.delete(route('admin.courses.destroy', id));
    }
};

const getStatusColor = (status) => {
    const colors = {
        draft: 'bg-gray-600',
        pending: 'bg-yellow-600',
        published: 'bg-green-600',
        archived: 'bg-red-600',
    };
    return colors[status] || 'bg-gray-600';
};
</script>

<template>
    <AdminLayout>
        <Head title="Manage Courses" />

        <template #header>
            <h2 class="text-xl font-semibold text-white">Manage Courses</h2>
        </template>

        <template #actions>
            <Link 
                :href="route('admin.courses.create')" 
                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition flex items-center"
            >
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Create Course
            </Link>
        </template>

        <div class="bg-gray-800 rounded-lg border border-gray-700 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full whitespace-nowrap md:whitespace-normal">
                    <thead class="bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Course</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Instructor</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Category</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Price</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        <tr v-for="course in courses.data" :key="course.id" class="hover:bg-gray-700/50">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <img 
                                        v-if="course.thumbnail" 
                                        :src="`/storage/${course.thumbnail}`" 
                                        :alt="course.title"
                                        class="w-12 h-12 rounded object-cover mr-3"
                                    >
                                    <div class="w-12 h-12 bg-gray-600 rounded mr-3 flex items-center justify-center" v-else>
                                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-white font-medium">{{ course.title }}</p>
                                        <p class="text-gray-400 text-sm">{{ course.slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-300">{{ course.instructor?.name || 'N/A' }}</td>
                            <td class="px-6 py-4 text-gray-300">{{ course.category?.name || 'N/A' }}</td>
                            <td class="px-6 py-4 text-gray-300">${{ course.price }}</td>
                            <td class="px-6 py-4">
                                <span :class="getStatusColor(course.status)" class="px-2 py-1 text-xs font-semibold text-white rounded">
                                    {{ course.status }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-2">
                                    <Link 
                                        :href="route('admin.courses.curriculum', course.id)" 
                                        class="text-purple-400 hover:text-purple-300"
                                        title="Manage Curriculum"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                    </Link>
                                    <Link 
                                        :href="route('admin.courses.edit', course.id)" 
                                        class="text-blue-400 hover:text-blue-300"
                                        title="Edit Course"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </Link>
                                    <button 
                                        @click="deleteCourse(course.id)" 
                                        class="text-red-400 hover:text-red-300"
                                        title="Delete Course"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Keep Pagination logic if it was there, just commented out in original file -->
            <!-- <div v-if="courses.links" class="bg-gray-700 px-6 py-3 flex items-center justify-between border-t border-gray-600"> ... </div> -->
        </div>
    </AdminLayout>
</template>
