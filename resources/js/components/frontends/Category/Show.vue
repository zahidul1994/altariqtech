<script setup>
import { ref, onMounted, computed } from 'vue';
import { useRoute } from 'vue-router';
import BlogCategory from '@/partials/BlogCategory.vue';
import NewsCategory from '@/partials/NewsCategory.vue';

const route = useRoute();
const categorySlug = route.params.slug;
const activeTab = ref('blogs');

const showTab = (tabName) => {
    activeTab.value = tabName;
};

</script>

<template>
    <section class="container mx-auto px-4 mt-4 mb-20">
        <div class="max-w-6xl mx-auto">
           <div class="relative mb-12">
                <div class="backdrop-blur-sm bg-white/60 dark:bg-gray-800/60 rounded-2xl shadow-lg p-2 inline-flex gap-2">
                    <button 
                        @click="showTab('blogs')"
                        :class="[
                            'relative px-8 py-4 font-semibold text-base rounded-xl transition-all duration-300 flex items-center gap-3',
                            activeTab === 'blogs' 
                                ? 'bg-gradient-to-r from-blue-500 to-blue-600 text-white shadow-lg shadow-blue-500/50 scale-105' 
                                : 'text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700/50'
                        ]"
                    >
                        <i class="fas fa-blog text-lg"></i>
                        <span>Blogs</span>
                        <span v-if="activeTab === 'blogs'" class="absolute -top-1 -right-1 w-3 h-3 bg-green-400 rounded-full animate-pulse"></span>
                    </button>
                    
                    <button 
                        @click="showTab('news')"
                        :class="[
                            'relative px-8 py-4 font-semibold text-base rounded-xl transition-all duration-300 flex items-center gap-3',
                            activeTab === 'news' 
                                ? 'bg-gradient-to-r from-blue-500 to-blue-600 text-white shadow-lg shadow-blue-500/50 scale-105' 
                                : 'text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700/50'
                        ]"
                    >
                        <i class="fas fa-newspaper text-lg"></i>
                        <span>News</span>
                        <span v-if="activeTab === 'news'" class="absolute -top-1 -right-1 w-3 h-3 bg-green-400 rounded-full animate-pulse"></span>
                    </button>
                </div>
            </div>

            <!-- Tab Content with Fade Animation -->
            <div class="relative">
                <!-- Blogs Tab -->
                <transition name="fade-slide">
                    <div v-show="activeTab === 'blogs'" class="tab-content">
                        <BlogCategory :slug="categorySlug" />
                    </div>
                </transition>
                
                <!-- News Tab -->
                <transition name="fade-slide">
                    <div v-show="activeTab === 'news'" class="tab-content">
                        <NewsCategory :slug="categorySlug" />
                    </div>
                </transition>
            </div>
        </div>
    </section>
</template>

<style scoped>
/* Modern Tab Transitions */
.fade-slide-enter-active,
.fade-slide-leave-active {
    transition: all 0.3s ease;
}

.fade-slide-enter-from {
    opacity: 0;
    transform: translateY(10px);
}

.fade-slide-leave-to {
    opacity: 0;
    transform: translateY(-10px);
    position: absolute;
}

/* Button Hover Effects */
button {
    transform-origin: center;
}

button:active {
    transform: scale(0.98);
}

/* Smooth Animations */
* {
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

/* Dark Mode Support */
@media (prefers-color-scheme: dark) {
    .backdrop-blur-sm {
        background: rgba(31, 41, 55, 0.6);
    }
}

/* Responsive Design */
@media (max-width: 640px) {
    .backdrop-blur-sm {
        display: flex;
        width: 100%;
        justify-content: space-between;
    }
    
    button {
        flex: 1;
        padding: 1rem;
        font-size: 0.875rem;
    }
    
    button span:last-child {
        display: none;
    }
}
</style>