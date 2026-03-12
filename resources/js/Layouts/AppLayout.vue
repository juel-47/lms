<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import ExploreMenu from '@/Components/ExploreMenu.vue';
import { router } from '@inertiajs/vue3';

const page = usePage();
const user = page.props.auth.user;
const showingNavigationDropdown = ref(false);
const searchQuery = ref('');
const showFlash = ref(false);

// Watch for flash messages and show them
watch(() => page.props.flash, (newFlash) => {
    if (newFlash.success || newFlash.error) {
        showFlash.value = true;
        // Auto dismiss after 3 seconds
        setTimeout(() => {
            showFlash.value = false;
            page.props.flash.success = null;
            page.props.flash.error = null;
        }, 3000);
    }
}, { deep: true });

const closeFlash = () => {
    showFlash.value = false;
    page.props.flash.success = null;
    page.props.flash.error = null;
};

const handleSearch = () => {
    if (searchQuery.value.trim()) {
        router.get(route('courses.search'), { q: searchQuery.value });
    }
};
</script>

<template>
    <div class="min-h-screen bg-gray-900 text-gray-100 font-sans antialiased">
        <!-- Flash Messages -->
        <div v-if="showFlash && (page.props.flash.success || page.props.flash.error)" class="fixed top-20 right-4 z-[100] max-w-sm w-full">
            <div v-if="page.props.flash.success" class="bg-green-600 text-white px-6 py-4 rounded-lg shadow-2xl flex items-center justify-between transition-all transform animate-fade-in-down">
                <div class="flex items-center">
                    <svg class="h-5 w-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span class="font-medium">{{ page.props.flash.success }}</span>
                </div>
                <button @click="closeFlash" class="ml-4 hover:text-green-200">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div v-if="page.props.flash.error" class="bg-red-600 text-white px-6 py-4 rounded-lg shadow-2xl flex items-center justify-between transition-all transform animate-fade-in-down">
                <div class="flex items-center">
                    <svg class="h-5 w-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="font-medium">{{ page.props.flash.error }}</span>
                </div>
                <button @click="closeFlash" class="ml-4 hover:text-red-200">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <nav class="bg-gray-800/80 backdrop-blur-md border-b border-gray-700 fixed w-full z-50 transition-all duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 items-center">
                    <div class="flex items-center flex-1">
                        <!-- Logo -->
                        <div class="shrink-0 flex items-center mr-8">
                            <Link :href="route('home')" class="text-2xl font-black tracking-tighter bg-gradient-to-r from-blue-400 to-indigo-500 bg-clip-text text-transparent">
                                LMS MARKET
                            </Link>
                        </div>

                        <!-- Explore Menu -->
                        <div class="hidden md:block mr-4">
                            <ExploreMenu />
                        </div>

                        <!-- Search Box (Clean Input Learning) -->
                        <div class="hidden md:flex flex-1 max-w-md">
                            <div class="relative w-full">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </span>
                                <input 
                                    type="text" 
                                    v-model="searchQuery"
                                    @keyup.enter="handleSearch"
                                    placeholder="Search for anything..." 
                                    class="block w-full pl-10 pr-3 py-2 border border-gray-700 rounded-full leading-5 bg-gray-900/50 text-gray-200 placeholder-gray-500 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition duration-150 ease-in-out"
                                />
                            </div>
                        </div>

                        <!-- Navigation Links -->
                        <!-- <div class="hidden space-x-6 lg:ml-8 sm:flex">
                            <Link :href="route('courses.index')" :active="route().current('courses.index')" class="text-sm font-semibold text-gray-300 hover:text-white transition">
                                Browse
                            </Link>
                        </div> -->
                    </div>

                    <div class="hidden sm:flex sm:items-center sm:ml-6 space-x-6">
                        <!-- Shopping Cart -->
                        <Link :href="route('cart.index')" class="text-gray-300 hover:text-white transition relative p-2 rounded-full hover:bg-gray-700/50">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            <span v-if="page.props.cartCount > 0" class="absolute top-0 right-0 inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-blue-600 rounded-full">
                                {{ page.props.cartCount }}
                            </span>
                        </Link>

                        <!-- User Profile Dropdown -->
                        <div v-if="user" class="relative">
                            <Dropdown align="right" width="48">
                                <template #trigger>
                                    <button class="flex items-center space-x-2 text-gray-300 hover:text-white focus:outline-none transition group p-1 rounded-full hover:bg-gray-700/50">
                                        <div class="h-8 w-8 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold text-sm shadow-lg group-hover:scale-105 transition transform">
                                            {{ user.name.charAt(0) }}
                                        </div>
                                        <svg class="h-4 w-4 transition transform group-hover:translate-y-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>
                                </template>

                                <template #content>
                                    <div class="px-4 py-3 border-b border-gray-700">
                                        <p class="text-sm text-gray-300">Signed in as</p>
                                        <p class="text-sm font-bold text-white truncate">{{ user.name }}</p>
                                    </div>
                                    <DropdownLink :href="route('dashboard')">
                                        My Learning
                                    </DropdownLink>
                                    <DropdownLink :href="route('profile.edit')">
                                        Profile Settings
                                    </DropdownLink>
                                    <DropdownLink v-if="user.role === 'admin'" :href="route('admin.dashboard')">
                                        Admin Panel
                                    </DropdownLink>
                                    <div class="border-t border-gray-700"></div>
                                    <DropdownLink :href="route('logout')" method="post" as="button" class="w-full text-left font-medium text-red-400 hover:text-red-300">
                                        Log Out
                                    </DropdownLink>
                                </template>
                            </Dropdown>
                        </div>

                        <div v-else class="flex items-center space-x-4">
                            <Link :href="route('login')" class="text-sm font-semibold text-gray-300 hover:text-white transition">
                                Log in
                            </Link>
                            <Link :href="route('register')" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-full transition shadow-xl shadow-blue-500/20 active:scale-95">
                                Join for Free
                            </Link>
                        </div>
                    </div>

                    <!-- Hamburger -->
                    <div class="-mr-2 flex items-center sm:hidden">
                        <button @click="showingNavigationDropdown = !showingNavigationDropdown" class="inline-flex items-center justify-center p-2 rounded-lg text-gray-400 hover:text-white hover:bg-gray-700 focus:outline-none transition">
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path v-if="!showingNavigationDropdown" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Responsive Navigation Menu -->
            <div v-show="showingNavigationDropdown" class="sm:hidden bg-gray-800 border-t border-gray-700 animate-fade-in">
                <div class="pt-2 pb-3 space-y-1">
                    <Link :href="route('courses.index')" class="block px-4 py-3 text-base font-medium text-gray-300 hover:text-white hover:bg-gray-700 transition">
                        Browse Courses
                    </Link>
                    <Link v-if="user" :href="route('dashboard')" class="block px-4 py-3 text-base font-medium text-gray-300 hover:text-white hover:bg-gray-700 transition">
                        My Learning
                    </Link>
                </div>

                <div v-if="user" class="pt-4 pb-1 border-t border-gray-700">
                    <div class="px-4 py-3">
                        <div class="font-bold text-base text-white">{{ user.name }}</div>
                        <div class="text-sm text-gray-400">{{ user.email }}</div>
                    </div>

                    <div class="mt-2 space-y-1">
                        <Link :href="route('profile.edit')" class="block px-4 py-2 text-base font-medium text-gray-300 hover:text-white hover:bg-gray-700 transition">
                            Profile
                        </Link>
                        <Link :href="route('logout')" method="post" as="button" class="w-full text-left block px-4 py-2 text-base font-medium text-red-400 hover:bg-gray-700 transition">
                            Log Out
                        </Link>
                    </div>
                </div>
                <div v-else class="pt-4 pb-6 border-t border-gray-700 px-4 space-y-3">
                    <Link :href="route('login')" class="block w-full text-center py-2 text-gray-300 font-semibold">Log in</Link>
                    <Link :href="route('register')" class="block w-full text-center py-3 bg-blue-600 rounded-lg text-white font-bold">Register</Link>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main class="pt-16 min-h-screen">
            <slot />
        </main>

        <footer class="bg-gray-800 border-t border-gray-700 py-12 mt-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div>
                        <h3 class="text-lg font-semibold text-white mb-4">LMS Market</h3>
                        <p class="text-gray-400 text-sm">Empowering learners worldwide with professional courses.</p>
                    </div>
                    <div>
                        <h4 class="text-white font-medium mb-4">Learn</h4>
                        <ul class="space-y-2 text-sm text-gray-400">
                            <li><a href="#" class="hover:text-blue-400">All Courses</a></li>
                            <li><a href="#" class="hover:text-blue-400">Categories</a></li>
                        </ul>
                    </div>
                    <div>
                         <h4 class="text-white font-medium mb-4">Community</h4>
                        <ul class="space-y-2 text-sm text-gray-400">
                            <li><a href="#" class="hover:text-blue-400">Instructors</a></li>
                            <li><a href="#" class="hover:text-blue-400">Students</a></li>
                        </ul>
                    </div>
                    <div>
                         <h4 class="text-white font-medium mb-4">Legal</h4>
                        <ul class="space-y-2 text-sm text-gray-400">
                            <li><a href="#" class="hover:text-blue-400">Privacy</a></li>
                            <li><a href="#" class="hover:text-blue-400">Terms</a></li>
                        </ul>
                    </div>
                </div>
                <div class="mt-8 pt-8 border-t border-gray-700 text-center text-gray-500 text-sm">
                    &copy; {{ new Date().getFullYear() }} LMS Market. All rights reserved.
                </div>
            </div>
        </footer>
    </div>
</template>
