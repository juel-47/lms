<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    checkoutItems: Array,
    total: Number,
});

const form = useForm({});

const submit = () => {
    form.post(route('enroll'));
};

const formatCurrency = (value) => {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
    }).format(value);
};
</script>

<template>
    <AppLayout>
        <Head title="Checkout" />

        <div class="py-12 bg-gray-900 min-h-screen">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-3xl font-bold text-white mb-8">Checkout</h1>

                <div class="bg-gray-800 rounded-lg shadow-xl overflow-hidden border border-gray-700 p-8">
                    <h2 class="text-xl font-bold text-white mb-6">Order Summary</h2>
                    
                    <ul class="divide-y divide-gray-700 mb-8">
                        <li v-for="item in checkoutItems" :key="item.id" class="py-4 flex justify-between items-center">
                            <span class="text-gray-300">{{ item.title }}</span>
                            <span class="text-white font-bold">{{ formatCurrency(item.price) }}</span>
                        </li>
                    </ul>

                    <div class="flex justify-between items-center border-t border-gray-700 pt-6 mb-8">
                        <span class="text-xl text-gray-400">Total Amount</span>
                        <span class="text-3xl font-bold text-white">{{ formatCurrency(total) }}</span>
                    </div>

                    <div class="bg-gray-900/50 rounded-lg p-6 mb-8 border border-gray-700">
                        <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4">Payment Method</h3>
                        <div class="flex items-center p-4 bg-gray-800 rounded-md border border-purple-500/50">
                            <img src="https://www.logo.wine/a/logo/BKash/BKash-Logo.wine.svg" class="h-8 mr-4" alt="bKash">
                            <span class="text-white font-medium">bKash Payment</span>
                            <div class="ml-auto">
                                <div class="w-5 h-5 rounded-full border-4 border-purple-500 bg-purple-500"></div>
                            </div>
                        </div>
                    </div>

                    <form @submit.prevent="submit">
                        <button 
                            type="submit" 
                            :disabled="form.processing"
                            class="w-full py-4 bg-purple-600 hover:bg-purple-700 disabled:bg-purple-800 text-white font-bold rounded-md transition duration-200 shadow-lg shadow-purple-900/50 flex items-center justify-center"
                        >
                            <span v-if="form.processing">Processing...</span>
                            <span v-else>Pay With bKash</span>
                        </button>
                    </form>

                    <p class="text-center text-xs text-gray-500 mt-6">
                        By completing your purchase, you agree to our Terms of Service.
                    </p>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
