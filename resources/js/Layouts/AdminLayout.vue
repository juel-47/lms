<script setup>
import { ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const sidebarOpen = ref(false);

const toggleSidebar = () => {
    sidebarOpen.value = !sidebarOpen.value;
};

const closeSidebar = () => {
    sidebarOpen.value = false;
};

const user = usePage().props.auth.user;

// To handle CSS-like exact logic for nav-item
const navItemClass = (routeName) => {
    const isActive = route().current(routeName + '*');
    // Using tailwind arbitrary values to match design perfectly
    return [
        'flex items-center gap-3 px-3 py-2.5 rounded-lg cursor-pointer transition-all duration-200 mb-0.5 text-[13.5px] font-medium relative',
        isActive 
            ? 'bg-gradient-to-br from-blue-500/15 to-purple-500/10 text-slate-100 border border-blue-400/30' 
            : 'text-slate-400 hover:bg-[#1c2540] hover:text-slate-100 border border-transparent'
    ];
};
</script>

<template>
    <div class="admin-theme h-screen w-full flex bg-[#0a0e1a] text-slate-100 font-sans overflow-hidden">
        
        <!-- Mobile Overlay -->
        <div v-show="sidebarOpen" @click="closeSidebar" class="fixed inset-0 z-40 bg-black/50 md:hidden"></div>

        <!-- Sidebar -->
        <aside 
            :class="[
                'fixed inset-y-0 left-0 z-50 w-[260px] bg-gray-900 border-r border-white/5 flex flex-col transition-transform duration-300 ease-in-out',
                'md:relative md:translate-x-0 shrink-0',
                sidebarOpen ? 'translate-x-0' : '-translate-x-full'
            ]"
        >
            <!-- Top Gradient Border Simulation -->
            <div class="absolute top-0 left-0 right-0 h-[1px] bg-gradient-to-r from-transparent via-blue-500 to-transparent"></div>

            <div class="px-5 py-6 border-b border-white/5 flex items-center gap-3">
                <div class="w-[38px] h-[38px] bg-gradient-to-br from-blue-500 to-purple-500 rounded-lg flex items-center justify-center text-lg shadow-[0_0_20px_rgba(59,130,246,0.3)] shrink-0">
                    🎓
                </div>
                <div>
                    <div class="text-[15px] font-bold tracking-wide">EduPlatform</div>
                    <div class="text-[10px] text-slate-500 tracking-[1px] uppercase font-medium">
                        {{ user.role === 'admin' ? 'Admin Portal' : 'Instructor Portal' }}
                    </div>
                </div>
                <!-- Close Button for Mobile -->
                <button @click="closeSidebar" class="md:hidden ml-auto text-slate-400 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Navigation -->
            <div class="flex-1 overflow-y-auto py-4 custom-scrollbar">
                
                <div class="px-3 pb-2 pt-4">
                    <div class="text-[10px] text-slate-500 tracking-[1.5px] uppercase px-2 pb-2 font-semibold">Main</div>
                    
                    <Link v-if="user.role === 'admin'" :href="route('admin.dashboard')" :class="navItemClass('admin.dashboard')">
                        <div v-if="route().current('admin.dashboard')" class="absolute left-0 top-1/2 -translate-y-1/2 w-[3px] h-[60%] bg-blue-500 rounded-r-sm"></div>
                        <span class="text-base w-5 text-center shrink-0">⊞</span>
                        <span>Dashboard</span>
                    </Link>

                    <Link v-else :href="route('instructor.dashboard')" :class="navItemClass('instructor.dashboard')">
                        <div v-if="route().current('instructor.dashboard')" class="absolute left-0 top-1/2 -translate-y-1/2 w-[3px] h-[60%] bg-blue-500 rounded-r-sm"></div>
                        <span class="text-base w-5 text-center shrink-0">⊞</span>
                        <span>Dashboard</span>
                    </Link>

                    <Link v-if="user.role === 'admin'" :href="route('admin.courses.index')" :class="navItemClass('admin.courses')">
                        <div v-if="route().current('admin.courses.*')" class="absolute left-0 top-1/2 -translate-y-1/2 w-[3px] h-[60%] bg-blue-500 rounded-r-sm"></div>
                        <span class="text-base w-5 text-center shrink-0">📚</span>
                        <span>Courses</span>
                    </Link>

                    <Link v-else :href="route('instructor.courses.index')" :class="navItemClass('instructor.courses')">
                        <div v-if="route().current('instructor.courses.*')" class="absolute left-0 top-1/2 -translate-y-1/2 w-[3px] h-[60%] bg-blue-500 rounded-r-sm"></div>
                        <span class="text-base w-5 text-center shrink-0">📚</span>
                        <span>My Courses</span>
                    </Link>

                    <Link v-if="user.role === 'admin'" :href="route('admin.categories.index')" :class="navItemClass('admin.categories')">
                        <div v-if="route().current('admin.categories.*')" class="absolute left-0 top-1/2 -translate-y-1/2 w-[3px] h-[60%] bg-blue-500 rounded-r-sm"></div>
                        <span class="text-base w-5 text-center shrink-0">🏷</span>
                        <span>Categories</span>
                    </Link>

                    <Link v-if="user.role === 'admin'" :href="route('admin.users.index')" :class="navItemClass('admin.users')">
                        <div v-if="route().current('admin.users.*')" class="absolute left-0 top-1/2 -translate-y-1/2 w-[3px] h-[60%] bg-blue-500 rounded-r-sm"></div>
                        <span class="text-base w-5 text-center shrink-0">👥</span>
                        <span>Users</span>
                    </Link>
                </div>

                <div class="px-3 pb-2 pt-4">
                    <div class="text-[10px] text-slate-500 tracking-[1.5px] uppercase px-2 pb-2 font-semibold">Management</div>
                    
                    <Link :href="route('admin.enrollments.index')" :class="navItemClass('admin.enrollments')">
                        <div v-if="route().current('admin.enrollments.*')" class="absolute left-0 top-1/2 -translate-y-1/2 w-[3px] h-[60%] bg-blue-500 rounded-r-sm"></div>
                        <span class="text-base w-5 text-center shrink-0">📋</span>
                        <span>Enrollments</span>
                    </Link>

                    <Link :href="route('admin.reviews.index')" :class="navItemClass('admin.reviews')">
                        <div v-if="route().current('admin.reviews.*')" class="absolute left-0 top-1/2 -translate-y-1/2 w-[3px] h-[60%] bg-blue-500 rounded-r-sm"></div>
                        <span class="text-base w-5 text-center shrink-0">⭐</span>
                        <span>Reviews</span>
                    </Link>

                    <Link :href="route('admin.announcements.index')" :class="navItemClass('admin.announcements')">
                        <div v-if="route().current('admin.announcements.*')" class="absolute left-0 top-1/2 -translate-y-1/2 w-[3px] h-[60%] bg-blue-500 rounded-r-sm"></div>
                        <span class="text-base w-5 text-center shrink-0">📣</span>
                        <span>Announcements</span>
                    </Link>

                    <Link :href="route('admin.quizzes.index')" :class="navItemClass('admin.quizzes')">
                        <div v-if="route().current('admin.quizzes.*')" class="absolute left-0 top-1/2 -translate-y-1/2 w-[3px] h-[60%] bg-blue-500 rounded-r-sm"></div>
                        <span class="text-base w-5 text-center shrink-0">🧩</span>
                        <span>Quizzes</span>
                    </Link>
                </div>

                <div class="px-3 pb-2 pt-4">
                    <div class="text-[10px] text-slate-500 tracking-[1.5px] uppercase px-2 pb-2 font-semibold">Finance</div>
                    
                    <div class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-[#1c2540] hover:text-slate-100 transition-all duration-200 mb-0.5 text-[13.5px] font-medium cursor-pointer">
                        <span class="text-base w-5 text-center shrink-0">💳</span>
                        <span>Payments</span>
                    </div>

                    <div class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-[#1c2540] hover:text-slate-100 transition-all duration-200 mb-0.5 text-[13.5px] font-medium cursor-pointer">
                        <span class="text-base w-5 text-center shrink-0">📊</span>
                        <span>Analytics</span>
                    </div>
                </div>

            </div>

            <div class="mt-auto p-4 border-t border-white/5">
                <Link :href="route('profile.edit')" class="flex items-center gap-2.5 p-2.5 bg-[#161d2e] rounded-xl border border-white/5 hover:border-blue-400/30 transition-colors cursor-pointer group">
                    <div class="w-[34px] h-[34px] bg-gradient-to-br from-purple-500 to-blue-500 rounded-lg flex items-center justify-center text-sm font-bold shrink-0 shadow-inner">
                        {{ user?.name?.charAt(0) || 'A' }}
                    </div>
                    <div class="overflow-hidden">
                        <div class="text-[13px] font-semibold truncate text-white">{{ user?.name || 'Admin User' }}</div>
                        <div class="text-[10px] text-slate-500 truncate">{{ user?.email || 'admin@example.com' }}</div>
                    </div>
                    <div class="ml-auto text-slate-500 text-xs group-hover:text-blue-400 transition-colors">⋯</div>
                </Link>
            </div>
        </aside>

        <!-- Main Area -->
        <main class="flex-1 flex flex-col min-w-0 h-full overflow-hidden">
            <!-- Topbar -->
            <header class="h-16 px-4 lg:px-7 border-b border-white/5 flex items-center justify-between bg-gray-900 shrink-0">
                <div class="flex items-center gap-4">
                    <button @click="toggleSidebar" class="md:hidden text-slate-400 hover:text-white shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div>
                        <slot name="header">
                            <h2 class="text-[18px] font-bold">Dashboard</h2>
                        </slot>
                        <slot name="sub-header"></slot>
                    </div>
                </div>

                <div class="flex items-center gap-2 md:gap-3 ml-auto">
                    <div class="hidden md:flex items-center gap-2 bg-[#161d2e] border border-white/5 rounded-lg px-3.5 py-2 w-[220px] hover:border-blue-400/30 transition-colors focus-within:border-blue-500">
                        <span class="text-slate-500 text-sm">🔍</span>
                        <input type="text" placeholder="Search anything..." class="bg-transparent border-none outline-none text-slate-100 text-[13px] w-full p-0 focus:ring-0 placeholder-slate-500">
                    </div>

                    <Link href="/" class="w-[38px] h-[38px] bg-[#161d2e] border border-white/5 rounded-lg flex items-center justify-center cursor-pointer hover:border-blue-400/30 hover:bg-[#1c2540] transition-colors relative group" title="View Site">
                        <span class="text-base group-hover:text-blue-400 transition-colors">🌐</span>
                    </Link>

                    <div class="hidden sm:flex w-[38px] h-[38px] bg-[#161d2e] border border-white/5 rounded-lg items-center justify-center cursor-pointer hover:border-blue-400/30 hover:bg-[#1c2540] transition-colors relative group">
                        <span class="text-base group-hover:text-amber-400 transition-colors">🔔</span>
                        <div class="absolute top-1.5 right-1.5 w-2 h-2 bg-rose-500 rounded-full border-2 border-gray-900 shadow-[0_0_8px_rgba(244,63,94,0.5)]"></div>
                    </div>

                    <slot name="actions"></slot>
                    
                    <Link :href="route('logout')" method="post" as="button" class="w-[38px] h-[38px] bg-[#161d2e] border border-white/5 rounded-lg flex items-center justify-center cursor-pointer hover:border-rose-400/30 hover:bg-rose-500/10 transition-colors group sm:ml-2" title="Logout">
                        <svg class="w-4 h-4 text-slate-400 group-hover:text-rose-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                    </Link>
                </div>
            </header>

            <!-- Page Content -->
            <div class="flex-1 overflow-y-auto w-full p-4 lg:p-7 relative scroll-smooth custom-scrollbar">
                <slot />
            </div>
        </main>
    </div>
</template>

<style>
/* Custom scrollbars specific to Admin Area */
.custom-scrollbar::-webkit-scrollbar { width: 4px; height: 4px; }
.custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 4px; }
.custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.2); }

/* Remove ring around focus for the search input */
input[type="text"]:focus {
    box-shadow: none !important;
}

/* Sparkline animation helpers */
@keyframes sparkUp {
    from { opacity: 0; transform: scaleY(0); transform-origin: bottom; }
    to { opacity: 0.7; transform: scaleY(1); transform-origin: bottom; }
}
.spark-bar {
    animation: sparkUp 0.8s ease-out forwards;
}
.chart-bar {
    animation: sparkUp 1s ease-out forwards;
}

/* Fix native select options for dark theme */
.admin-theme select option {
    background-color: #161d2e;
    color: #e2e8f0;
}
</style>
