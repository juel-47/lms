<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

defineProps({
    categories: Object,
});

const deleteCategory = (id) => {
    if (confirm('Are you sure you want to delete this category?')) {
        router.delete(route('admin.categories.destroy', id), { preserveScroll: true });
    }
};
</script>

<template>
    <AdminLayout>
        <Head title="Manage Categories" />

        <template #header>
            <h2 class="text-[18px] font-bold text-slate-100">Manage Categories</h2>
        </template>
        <template #sub-header>
            <div class="text-[12px] text-slate-500 mt-px">Organize your course platform</div>
        </template>

        <template #actions>
            <Link 
                :href="route('admin.categories.create')" 
                class="flex items-center gap-2 bg-purple-600 hover:bg-purple-500 text-white px-4 py-2 rounded-lg text-[13px] font-semibold transition-colors shadow-lg shadow-purple-500/20"
            >
                <span class="text-lg">➕</span> Create Category
            </Link>
        </template>

        <div class="bg-[#161d2e] border border-white/5 rounded-2xl overflow-hidden shadow-sm mt-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#0a0e1a]/50 border-b border-white/5 text-[11px] uppercase tracking-wider text-slate-500 font-semibold">
                            <th class="px-5 py-4">Category</th>
                            <th class="px-5 py-4">Parent</th>
                            <th class="px-5 py-4">Slug</th>
                            <th class="px-5 py-4 text-center">Courses</th>
                            <th class="px-5 py-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="category in categories?.data || categories" :key="category.id" class="border-b border-white/5 hover:bg-[#1c2540] transition-colors last:border-0 group">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <img 
                                        v-if="category.icon" 
                                        :src="`/storage/${category.icon}`" 
                                        :alt="category.name"
                                        class="w-10 h-10 rounded-lg object-cover shadow-inner shrink-0"
                                    >
                                    <div v-else class="w-10 h-10 bg-slate-800 border border-white/5 rounded-lg flex items-center justify-center shrink-0">
                                        <span class="text-lg text-slate-400">🏷️</span>
                                    </div>
                                    <p class="text-[14px] text-slate-200 font-semibold group-hover:text-purple-400 transition-colors">{{ category.name }}</p>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-[13px] text-slate-400 font-medium">
                                <span v-if="category.parent?.name" class="px-2 py-1 bg-white/5 border border-white/5 rounded-md text-[11px] text-slate-300">
                                    {{ category.parent.name }}
                                </span>
                                <span v-else class="text-slate-500">—</span>
                            </td>
                            <td class="px-5 py-4 text-[13px] text-slate-400 font-mono">{{ category.slug }}</td>
                            <td class="px-5 py-4 text-center">
                                <span class="bg-blue-500/10 text-blue-400 border border-blue-500/20 px-2.5 py-1 rounded-full text-[11px] font-bold">
                                    {{ category.courses_count || 0 }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <Link 
                                        :href="route('admin.categories.edit', category.id)" 
                                        class="w-8 h-8 rounded-lg bg-blue-500/10 text-blue-400 hover:bg-blue-500 hover:text-white flex items-center justify-center transition-colors border border-blue-500/20"
                                        title="Edit"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                    </Link>
                                    <button 
                                        @click="deleteCategory(category.id)" 
                                        class="w-8 h-8 rounded-lg bg-rose-500/10 text-rose-500 hover:bg-rose-500 hover:text-white flex items-center justify-center transition-colors border border-rose-500/20"
                                        title="Delete"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!categories?.data || categories.data.length === 0">
                            <td colspan="5" class="px-5 py-8 text-center text-slate-500 text-[13px]">
                                No categories. Click "Create Category" to get started.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <div v-if="categories?.links?.length > 3" class="px-5 py-4 border-t border-white/5 bg-[#0a0e1a]/30"></div>
        </div>
    </AdminLayout>
</template>
