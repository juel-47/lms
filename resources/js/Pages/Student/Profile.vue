<script setup>
import { Head, useForm, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const user = usePage().props.auth.user;

const form = useForm({
    name: user.name,
    email: user.email,
    avatar: null,
});

const submit = () => {
    form.post(route('profile.update'), {
        preserveScroll: true,
        onSuccess: () => form.reset('avatar'),
    });
};
</script>

<template>
    <AppLayout>
        <Head title="My Profile" />

        <div class="py-12 bg-gray-900 min-h-screen">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-3xl font-bold text-white mb-8">My Profile</h1>

                <div class="bg-gray-800 rounded-lg shadow-xl border border-gray-700 p-8">
                    <form @submit.prevent="submit" class="space-y-6">
                        <!-- Avatar Section -->
                        <div class="flex items-center space-x-6">
                            <img :src="user.avatar ? '/storage/' + user.avatar : '/images/placeholder-avatar.jpg'" 
                                 class="h-24 w-24 rounded-full object-cover border-4 border-gray-700">
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">Profile Photo</label>
                                <input 
                                    type="file" 
                                    @input="form.avatar = $event.target.files[0]"
                                    class="text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700"
                                >
                            </div>
                        </div>

                        <!-- Name -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-400 mb-1">Full Name</label>
                            <input 
                                id="name"
                                v-model="form.name"
                                type="text"
                                class="w-full bg-gray-900 border border-gray-700 rounded-md py-2 px-4 text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                                required
                            >
                            <div v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</div>
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-400 mb-1">Email Address</label>
                            <input 
                                id="email"
                                v-model="form.email"
                                type="email"
                                class="w-full bg-gray-900 border border-gray-700 rounded-md py-2 px-4 text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                                required
                            >
                            <div v-if="form.errors.email" class="text-red-500 text-xs mt-1">{{ form.errors.email }}</div>
                        </div>

                        <div class="pt-4 flex justify-end">
                            <button 
                                type="submit" 
                                :disabled="form.processing"
                                class="px-8 py-3 bg-blue-600 hover:bg-blue-700 disabled:bg-blue-800 text-white font-bold rounded-md transition duration-200 shadow-lg shadow-blue-900/50"
                            >
                                <span v-if="form.processing">Saving...</span>
                                <span v-else>Save Changes</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
