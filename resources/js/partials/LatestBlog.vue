<script setup>
import { ref, onMounted, computed } from 'vue';
import { useBlogStore } from '@/stores/blogStore'
const blogStore = useBlogStore();
const displayCount = ref(6);
const loading = ref(false);

const visibleBlogs = computed(() => {
    return blogStore.latestBlogs.slice(0, displayCount.value);
});

const hasMore = computed(() => {
    return displayCount.value < blogStore.latestBlogs.length;
});

const loadMore = () => {
    loading.value = true;
    displayCount.value += 6;
    
    setTimeout(() => {
        loading.value = false;
    }, 500);
};

blogStore.getLatestBlogs();

onMounted(() => {
    gsap.from('#blogSection h2', {
        opacity: 0,
        y: -50,
        duration: 1,
        ease: 'power3.out',
        scrollTrigger: {
            trigger: '#blogSection h2',
            start: 'top 80%',
            toggleActions: 'play none none none'
        }
    });
    
    gsap.from('#blogSection p', {
        opacity: 0,
        y: -30,
        duration: 1,
        delay: 0.3,
        ease: 'power3.out',
        scrollTrigger: {
            trigger: '#blogSection p',
            start: 'top 80%',
            toggleActions: 'play none none none'
        }
    });
    

});
</script>
<template>
    <!-- Features Section -->
    <section id="blogSection" class="py-20 px-4 bg-gray-50 dark:bg-gray-900">
        <div class="container mx-auto max-w-6xl">
            <div class="text-center mb-16 section-header">
                <h2 class="text-4xl md:text-5xl font-bold mb-4 text-gray-900 dark:text-white">জানা–অজানা বিশ্ব ব্লগ</h2>
                <p class="text-xl text-gray-600 dark:text-gray-400">সর্বশেষ জানা–অজানা দেশ ও বিশ্ব ব্লগে পাবেন দেশ-বিদেশের খবর, অজানা তথ্য ও বিশ্লেষণধর্মী কনটেন্ট</p>
            </div>

            <!-- Blog Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div 
                    v-for="blog in visibleBlogs" 
                    :key="blog.slug"
                    class="blog-card group bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2"
                >
                    <!-- Blog Image -->
                    <div class="relative overflow-hidden h-48">
                        <img 
                            :src="blog.photo" 
                            :alt="blog.title"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                        />
                        <div class="absolute top-4 right-4 bg-blue-600 text-white px-3 py-1 rounded-full text-sm">
                            {{ new Date(blog.publish_date).toLocaleDateString('bn-BD') }}
                        </div>
                    </div>

                    <!-- Blog Content -->
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-3 text-gray-900 dark:text-white line-clamp-2 group-hover:text-blue-600 transition-colors duration-300">
                            <a :href="`/blog/${blog.slug}`">{{ blog.title }}</a>
                        </h3>
                        <p class="text-gray-600 dark:text-gray-400 mb-4 line-clamp-3">
                            <a :href="`/blog/${blog.slug}`">{{ blog.introduction }}</a>
                        </p>
                        <a 
                            :href="`/blog/${blog.slug}`"
                            class="inline-flex items-center text-blue-600 dark:text-blue-400 font-semibold hover:text-blue-700 transition-colors duration-300"
                        >
                            আরও পড়ুন
                            <svg class="w-5 h-5 ml-2 group-hover:translate-x-2 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Load More Button -->
            <div class="text-center mt-12 space-x-4">
                <button 
                    v-if="hasMore"
                    @click="loadMore"
                    :disabled="loading"
                    class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-full transition-all duration-300 transform hover:scale-105 shadow-lg disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    <span v-if="!loading">আরও দেখুন</span>
                    <span v-else class="flex items-center">
                        <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        লোড হচ্ছে...
                    </span>
                </button>
                <a 
                    href="/blogs"
                    class="inline-block bg-gray-600 hover:bg-gray-700 text-white font-bold py-3 px-8 rounded-full transition-all duration-300 transform hover:scale-105 shadow-lg"
                >
                    সব ব্লগ দেখুন
                </a>
            </div>
        </div>
    </section>
</template>

<style scoped>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>