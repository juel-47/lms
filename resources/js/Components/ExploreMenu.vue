<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const page = usePage();
const categories = computed(() => page.props.categories || []);

const activeCategory = ref(null);
const activeSubcategory = ref(null);
const isOpen = ref(false);

const handleCategoryHover = (category) => {
    activeCategory.value = category;
    activeSubcategory.value = category.subcategories?.[0] || null;
};

const handleSubcategoryHover = (sub) => {
    activeSubcategory.value = sub;
};
</script>

<template>
    <div class="relative group" @mouseenter="isOpen = true" @mouseleave="isOpen = false">
        <!-- Trigger -->
        <button class="flex items-center space-x-1 text-sm font-semibold text-gray-300 hover:text-white transition py-2 px-3 rounded-lg hover:bg-gray-700/50">
            <span>Explore</span>
            <svg class="h-4 w-4 transition transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </button>

        <!-- Mega Menu -->
        <div 
            v-if="isOpen && categories.length > 0"
            class="absolute left-0 top-full pt-2 z-50 w-[700px] animate-fade-in"
        >
            <div class="bg-gray-800 border border-gray-700 rounded-xl shadow-2xl overflow-hidden flex h-[400px]">
                <!-- Level 1: Categories -->
                <div class="w-1/3 bg-gray-900/50 border-r border-gray-700 overflow-y-auto custom-scrollbar">
                    <div v-for="cat in categories" :key="cat.id" 
                        class="px-4 py-3 cursor-pointer transition flex items-center justify-between group/item"
                        :class="activeCategory?.id === cat.id ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-700/50'"
                        @mouseenter="handleCategoryHover(cat)"
                    >
                        <span class="text-sm font-medium">{{ cat.name }}</span>
                        <svg class="h-4 w-4 opacity-50 group-hover/item:opacity-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </div>
                </div>

                <!-- Level 2: Subcategories -->
                <div v-if="activeCategory" class="w-1/3 border-r border-gray-700 overflow-y-auto custom-scrollbar">
                    <div v-for="sub in activeCategory.subcategories" :key="sub.id" 
                        class="px-4 py-3 cursor-pointer transition flex items-center justify-between group/subitem"
                        :class="activeSubcategory?.id === sub.id ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-700/30'"
                        @mouseenter="handleSubcategoryHover(sub)"
                    >
                        <span class="text-sm font-medium">{{ sub.name }}</span>
                        <svg v-if="sub.subcategories?.length" class="h-4 w-4 opacity-50 group-hover/subitem:opacity-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </div>
                    <div v-if="!activeCategory.subcategories?.length" class="p-8 text-center text-gray-500 text-sm italic">
                        No subcategories found.
                    </div>
                </div>

                <!-- Level 3: Topics -->
                <div v-if="activeSubcategory" class="w-1/3 bg-gray-900/20 overflow-y-auto custom-scrollbar">
                    <div class="p-4">
                        <h4 class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-4">Popular Topics in {{ activeSubcategory.name }}</h4>
                        <div class="space-y-1">
                            <Link 
                                v-for="topic in activeSubcategory.subcategories" 
                                :key="topic.id" 
                                :href="route('courses.index', { category: topic.slug })"
                                class="block px-3 py-2 rounded-lg text-sm text-gray-300 hover:text-white hover:bg-blue-600/20 transition"
                            >
                                {{ topic.name }}
                            </Link>
                            <div v-if="!activeSubcategory.subcategories?.length" class="text-gray-500 text-sm italic py-4">
                                No topics found.
                            </div>
                        </div>
                    </div>
                </div>
                <div v-else class="w-1/3 flex items-center justify-center text-gray-600 italic text-sm">
                    Select a category to explore goals
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
    width: 4px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #374151;
    border-radius: 10px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #4b5563;
}

@keyframes fade-in {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.animate-fade-in {
    animation: fade-in 0.2s ease-out forwards;
}
</style>
