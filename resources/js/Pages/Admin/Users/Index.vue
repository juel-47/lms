<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';

defineProps({
    users: Object,
});

const selectedRole = ref('all');

const filterByRole = () => {
    router.get(route('admin.users.index'), { role: selectedRole.value }, { preserveState: true });
};

const getRoleBadgeColor = (role) => {
    const colors = {
        admin: 'bg-red-600',
        instructor: 'bg-blue-600',
        student: 'bg-green-600',
    };
    return colors[role] || 'bg-gray-600';
};
</script>

<template>
    <AdminLayout>
        <Head title="Manage Users" />

        <template #header>
            <h2 class="text-xl font-semibold text-white">Manage Users</h2>
        </template>

        <template #actions>
            <select 
                v-model="selectedRole" 
                @change="filterByRole"
                class="px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
                <option value="all">All Roles</option>
                <option value="student">Students</option>
                <option value="instructor">Instructors</option>
                <option value="admin">Admins</option>
            </select>
        </template>

        <div class="bg-gray-800 rounded-lg border border-gray-700 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full whitespace-nowrap md:whitespace-normal">
                    <thead class="bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">User</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Role</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Enrollments</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Joined</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        <tr v-for="user in users.data" :key="user.id" class="hover:bg-gray-700/50">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white font-semibold mr-3">
                                        {{ user.name.charAt(0).toUpperCase() }}
                                    </div>
                                    <p class="text-white font-medium">{{ user.name }}</p>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-300">{{ user.email }}</td>
                            <td class="px-6 py-4">
                                <span :class="getRoleBadgeColor(user.role)" class="px-3 py-1 text-xs font-semibold text-white rounded-full">
                                    {{ user.role }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-300">{{ user.enrollments_count || 0 }}</td>
                            <td class="px-6 py-4 text-gray-400 text-sm">
                                {{ new Date(user.created_at).toLocaleDateString() }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AdminLayout>
</template>
