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
            <h2 class="text-[18px] font-bold text-slate-100">Edit Category</h2>
        </template>
        <template #sub-header>
            <div class="text-[12px] text-slate-500 mt-px">Update category details and hierarchy</div>
        </template>
        <template #actions>
            <Link 
                :href="route('admin.categories.index')" 
                class="flex items-center gap-2 px-4 py-2 bg-white/5 hover:bg-white/10 text-slate-300 rounded-lg text-[13px] font-semibold transition-colors"
            >
                ← Back to Categories
            </Link>
        </template>

        <form @submit.prevent="submit" class="max-w-3xl">
            <div class="bg-[#161d2e] rounded-2xl p-6 md:p-8 border border-white/5 space-y-6 shadow-sm">
                <!-- Name -->
                <div>
                    <label class="block text-[12px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Category Name <span class="text-rose-500">*</span></label>
                    <input 
                        v-model="form.name" 
                        type="text" 
                        class="w-full px-4 py-2.5 bg-[#0a0e1a]/50 border border-white/10 rounded-xl text-slate-200 text-[13px] focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/50 transition-colors placeholder:text-slate-600"
                        required
                    >
                    <p v-if="form.errors.name" class="mt-2 text-[12px] text-rose-500">{{ form.errors.name }}</p>
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-[12px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Description</label>
                    <textarea 
                        v-model="form.description" 
                        rows="4" 
                        class="w-full px-4 py-3 bg-[#0a0e1a]/50 border border-white/10 rounded-xl text-slate-200 text-[13px] focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/50 transition-colors placeholder:text-slate-600 resize-y"
                    ></textarea>
                    <p v-if="form.errors.description" class="mt-2 text-[12px] text-rose-500">{{ form.errors.description }}</p>
                </div>

                <!-- Parent Category -->
                <div>
                    <label class="block text-[12px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Parent Category</label>
                    <div class="relative">
                        <select 
                            v-model="form.parent_id" 
                            class="w-full px-4 py-2.5 bg-[#0a0e1a]/50 border border-white/10 rounded-xl text-slate-200 text-[13px] focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/50 transition-colors appearance-none"
                        >
                            <option value="">None (Top Level)</option>
                            <option v-for="parent in parentCategories" :key="parent.id" :value="parent.id">
                                {{ parent.name }}
                            </option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                        </div>
                    </div>
                    <p v-if="form.errors.parent_id" class="mt-2 text-[12px] text-rose-500">{{ form.errors.parent_id }}</p>
                </div>

                <!-- Icon -->
                <div>
                    <label class="block text-[12px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Category Icon</label>
                    <div class="flex items-start gap-6">
                        <div class="flex-1">
                            <div class="relative border-2 border-dashed border-white/10 rounded-xl hover:border-blue-500/50 transition-colors bg-[#0a0e1a]/30">
                                <input 
                                    type="file" 
                                    @change="handleIconChange" 
                                    accept="image/*"
                                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                >
                                <div class="px-6 py-8 text-center">
                                    <svg class="mx-auto h-8 w-8 text-slate-500 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <p class="text-[13px] text-slate-300 font-medium">Click to upload or drag and drop</p>
                                    <p class="text-[11px] text-slate-500 mt-1">PNG, JPG, SVG up to 2MB</p>
                                </div>
                            </div>
                            <p v-if="form.errors.icon" class="mt-2 text-[12px] text-rose-500">{{ form.errors.icon }}</p>
                        </div>
                        
                        <div v-if="iconPreview" class="shrink-0 flex flex-col gap-2">
                            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider text-center">Current Icon</span>
                            <div class="w-24 h-24 rounded-xl overflow-hidden border border-white/10 shadow-lg relative group bg-[#0a0e1a]/50 p-2">
                                <img :src="iconPreview" alt="Preview" class="w-full h-full object-contain">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex items-center justify-end gap-3 pt-6 mt-6 border-t border-white/5">
                    <Link 
                        :href="route('admin.categories.index')" 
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
