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

const getRoleBadgeClass = (role) => {
    if (role === 'admin') return 'bg-rose-500/10 text-rose-500 border border-rose-500/20';
    if (role === 'instructor') return 'bg-purple-500/10 text-purple-400 border border-purple-500/20';
    return 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20';
};
</script>

<template>
    <AdminLayout>
        <Head title="Manage Users" />

        <template #header>
            <h2 class="text-[18px] font-bold text-slate-100">Manage Users</h2>
        </template>
        <template #sub-header>
            <div class="text-[12px] text-slate-500 mt-px">Manage roles and view user progress</div>
        </template>

        <template #actions>
            <select 
                v-model="selectedRole" 
                @change="filterByRole"
                class="px-4 py-2 bg-[#161d2e] border border-white/10 rounded-lg text-slate-200 text-[13px] font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500/40 cursor-pointer shadow-sm transition-colors"
                style="appearance: none; background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%2394a3b8%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E'); background-repeat: no-repeat; background-position: right 12px top 50%; background-size: 10px auto; padding-right: 32px;"
            >
                <option value="all">All Roles</option>
                <option value="student">Students</option>
                <option value="instructor">Instructors</option>
                <option value="admin">Admins</option>
            </select>
        </template>

        <div class="bg-[#161d2e] border border-white/5 rounded-2xl overflow-hidden shadow-sm mt-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#0a0e1a]/50 border-b border-white/5 text-[11px] uppercase tracking-wider text-slate-500 font-semibold">
                            <th class="px-5 py-4">User</th>
                            <th class="px-5 py-4">Email</th>
                            <th class="px-5 py-4">Role</th>
                            <th class="px-5 py-4 text-center">Enrollments</th>
                            <th class="px-5 py-4">Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="user in users?.data || users" :key="user.id" class="border-b border-white/5 hover:bg-[#1c2540] transition-colors last:border-0 group">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500/20 to-purple-600/20 border border-blue-500/30 rounded-xl flex items-center justify-center text-blue-400 font-bold text-sm shadow-inner shrink-0 group-hover:from-blue-500/40 transition-colors">
                                        {{ user.name.charAt(0).toUpperCase() }}
                                    </div>
                                    <p class="text-[14px] text-slate-200 font-semibold group-hover:text-amber-400 transition-colors">{{ user.name }}</p>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-[13px] text-slate-400 font-medium">
                                {{ user.email }}
                            </td>
                            <td class="px-5 py-4">
                                <span :class="getRoleBadgeClass(user.role)" class="px-2.5 py-1 text-[10px] font-bold rounded-full uppercase tracking-wider">
                                    {{ user.role }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-center">
                                <span class="bg-emerald-500/10 text-emerald-500 border border-emerald-500/20 px-2.5 py-1.5 rounded-full text-[12px] font-mono font-bold">
                                    {{ user.enrollments_count || 0 }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-[12px] text-slate-500 font-mono font-medium">
                                {{ new Date(user.created_at).toLocaleDateString() }}
                            </td>
                        </tr>
                        <tr v-if="!users?.data || users.data.length === 0">
                            <td colspan="5" class="px-5 py-8 text-center text-slate-500 text-[13px]">
                                No users found matching this filter.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-if="users?.links?.length > 3" class="px-5 py-4 border-t border-white/5 bg-[#0a0e1a]/30"></div>
        </div>
    </AdminLayout>
</template>
