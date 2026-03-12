<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});
</script>

<template>
    <Head title="Profile Settings" />

    <AppLayout>
        <div class="min-h-screen bg-[#0a0f1d] text-slate-200 py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-4xl mx-auto">
                <div class="mb-10 text-center">
                    <h1 class="text-3xl font-extrabold text-white tracking-tight">Account Settings</h1>
                    <p class="mt-2 text-slate-400">Manage your profile information and security.</p>
                </div>

                <div class="space-y-10">
                    <!-- Profile Information -->
                    <div class="bg-[#161d2e] border border-white/5 rounded-3xl p-8 shadow-2xl backdrop-blur-sm">
                        <UpdateProfileInformationForm
                            :must-verify-email="mustVerifyEmail"
                            :status="status"
                        />
                    </div>

                    <!-- Change Password -->
                    <div class="bg-[#161d2e] border border-white/5 rounded-3xl p-8 shadow-2xl backdrop-blur-sm">
                        <UpdatePasswordForm />
                    </div>

                    <!-- Delete Account -->
                    <div class="bg-red-500/5 border border-red-500/10 rounded-3xl p-8 shadow-xl">
                        <DeleteUserForm />
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
