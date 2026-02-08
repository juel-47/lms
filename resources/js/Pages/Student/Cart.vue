<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    cartItems: Array,
    total: Number,
});

const removeFromCart = (id) => {
    router.delete(route('cart.remove', id));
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
        <Head title="Shopping Cart" />

        <div class="py-12 bg-gray-900 min-h-screen">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-3xl font-bold text-white mb-8">Shopping Cart</h1>

                <div v-if="cartItems.length > 0" class="lg:flex lg:space-x-8">
                    <!-- Cart Items -->
                    <div class="lg:w-2/3">
                        <div class="bg-gray-800 rounded-lg shadow-xl overflow-hidden border border-gray-700">
                            <ul class="divide-y divide-gray-700">
                                <li v-for="item in cartItems" :key="item.id" class="p-6 flex items-center">
                                    <img :src="item.thumbnail ? '/storage/' + item.thumbnail : '/images/placeholder.jpg'" 
                                         class="w-24 h-16 object-cover rounded-md mr-6">
                                    <div class="flex-1">
                                        <h3 class="text-lg font-bold text-white">{{ item.title }}</h3>
                                        <p class="text-gray-400 text-sm">By {{ item.instructor?.name || 'Instructor' }}</p>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-xl font-bold text-white mb-2">{{ formatCurrency(item.price) }}</div>
                                        <button @click="removeFromCart(item.id)" class="text-red-400 hover:text-red-300 text-sm font-medium">
                                            Remove
                                        </button>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Summary -->
                    <div class="lg:w-1/3 mt-8 lg:mt-0">
                        <div class="bg-gray-800 rounded-lg shadow-xl p-6 border border-gray-700">
                            <h2 class="text-xl font-bold text-white mb-4">Summary</h2>
                            <div class="flex justify-between text-gray-400 mb-2">
                                <span>Subtotal</span>
                                <span>{{ formatCurrency(total) }}</span>
                            </div>
                            <div class="border-t border-gray-700 my-4 pt-4 flex justify-between">
                                <span class="text-xl font-bold text-white">Total</span>
                                <span class="text-xl font-bold text-white">{{ formatCurrency(total) }}</span>
                            </div>
                            <Link :href="route('checkout')" 
                                  class="w-full block text-center py-3 bg-purple-600 hover:bg-purple-700 text-white font-bold rounded-md transition duration-200">
                                Proceed to Checkout
                            </Link>
                            <Link :href="route('courses.index')" 
                                  class="block text-center mt-4 text-gray-400 hover:text-white transition">
                                Keep Shopping
                            </Link>
                        </div>
                    </div>
                </div>

                <div v-else class="text-center py-20 bg-gray-800 rounded-lg border border-gray-700">
                    <svg class="w-16 h-16 text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    <h2 class="text-2xl font-bold text-white mb-2">Your cart is empty</h2>
                    <p class="text-gray-400 mb-8">Upgrade your skills. Explore our top courses.</p>
                    <Link :href="route('courses.index')" 
                          class="px-8 py-3 bg-purple-600 hover:bg-purple-700 text-white font-bold rounded-md transition duration-200">
                        Browser Courses
                    </Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
