<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
gsap.registerPlugin(ScrollTrigger);
const categories = ref([]);
const loading = ref(false);
const page = ref(1);
const hasMore = ref(true);
const searchQuery = ref('');
const searchTimeout = ref(null);
const perPage = ref(9);
const pageLoaded = ref(false);

// Strip HTML tags (Helper function)
const stripHtml = (html) => {
    if (!html) return '';
    const tmp = document.createElement('div');
    tmp.innerHTML = html;
    return tmp.textContent || tmp.innerText || '';
};

// Load categories function
const loadBlogs = async () => {
    if (loading.value || !hasMore.value) return;

    loading.value = true;

    try {
        const response = await axios.get('/api/categories', {
            params: {
                page: page.value,
                per_page: perPage.value,
                search: searchQuery.value
            }
        });

        let newCategories = response.data.data;
        newCategories = newCategories.map(category => {
            if (!category.excerpt) {
                category.excerpt = stripHtml(category.description).substring(0, 120) + '...';
            }
            return category;
        });

        if (page.value === 1) {
            categories.value = newCategories;
            
            // Animate category cards after initial load
            setTimeout(() => {
                gsap.from('.category-card', {
                    opacity: 0,
                    y: 50,
                    duration: 0.8,
                    stagger: 0.15,
                    ease: 'power3.out',
                    scrollTrigger: {
                        trigger: '.category-grid',
                        start: 'top 80%',
                        toggleActions: 'play none none none',
                        once: true
                    }
                });
            }, 100);
        } else {
            categories.value = [...categories.value, ...newCategories];
        }

        hasMore.value = newCategories.length === perPage.value;
        page.value++;

    } catch (error) {
        console.error('Error loading categories:', error);
    } finally {
        loading.value = false;
    }
};

// Handle search with debounce
const handleSearch = () => {
    // Only handle search after page has loaded
    if (!pageLoaded.value) return;
    
    clearTimeout(searchTimeout.value);
    searchTimeout.value = setTimeout(() => {
        resetPagination();
        loadBlogs();
    }, 500);
};

// Clear search
const clearSearch = () => {
    searchQuery.value = '';
    resetPagination();
    loadBlogs();
};

// Reset pagination
const resetPagination = () => {
    page.value = 1;
    hasMore.value = true;
    categories.value = [];
};

// Load more categories
const loadMore = () => {
    loadBlogs();
};

// Format date to Bengali
const formatDate = (dateString) => {
    if (!dateString) return '';
    const date = new Date(dateString);
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return date.toLocaleDateString('bn-BD', options);
};

// Lifecycle hooks
onMounted(async () => {
    // Animate search section
    gsap.from('.search-section', {
        opacity: 0,
        y: -30,
        duration: 0.8,
        ease: 'power3.out'
    });
    
    await loadBlogs();
    
    // Set page loaded flag after initial load completes
    setTimeout(() => {
        pageLoaded.value = true;
    }, 100);
});

onBeforeUnmount(() => {
    if (searchTimeout.value) {
        clearTimeout(searchTimeout.value);
    }
    // Clean up ScrollTrigger instances
    ScrollTrigger.getAll().forEach(trigger => trigger.kill());
});
</script>

<template>
    <div class="container mx-auto px-4 py-12">
        <!-- Search and Filter Section -->
        <div class="mb-12 search-section">
            <div class="max-w-4xl mx-auto">
                <!-- Search Bar -->
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none">
                        <svg class="w-6 h-6 text-gray-400 group-focus-within:text-purple-500 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input 
                        v-model="searchQuery"
                        @input="handleSearch"
                        type="text" 
                        placeholder="ক্যাটেগোরি  খুঁজুন... " 
                        class="w-full pl-16 pr-6 py-5 bg-white/80 dark:bg-gray-800/80 backdrop-blur-xl border-2 border-gray-200 dark:border-gray-700 rounded-2xl text-gray-900 dark:text-white placeholder-gray-400 focus:ring-4 focus:ring-purple-500/20 focus:border-purple-500 transition-all duration-300 text-lg shadow-xl hover:shadow-2xl"
                    >
                    
                    <!-- Clear Search Button -->
                    <button 
                        v-if="searchQuery"
                        @click="clearSearch"
                        class="absolute inset-y-0 right-0 pr-6 flex items-center text-gray-400 hover:text-purple-500 transition-colors duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <!-- Search Stats -->
                <div v-if="searchQuery" class="mt-4 text-center">
                    <p class="text-gray-600 dark:text-gray-400">
                        <span class="font-bold text-purple-600 dark:text-purple-400">{{ categories.length }}</span> টি ফলাফল পাওয়া গেছে
                    </p>
                </div>
               
            </div>
        </div>

        <!-- Loading State -->
        <div v-if="loading && categories.length === 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div v-for="i in 6" :key="i" class="animate-pulse">
                <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-xl rounded-2xl shadow-xl overflow-hidden">
                    <div class="h-64 bg-gradient-to-br from-gray-200 to-gray-300 dark:from-gray-700 dark:to-gray-600"></div>
                    <div class="p-6 space-y-4">
                        <div class="h-4 bg-gradient-to-r from-gray-200 to-gray-300 dark:from-gray-700 dark:to-gray-600 rounded w-3/4"></div>
                        <div class="h-4 bg-gradient-to-r from-gray-200 to-gray-300 dark:from-gray-700 dark:to-gray-600 rounded"></div>
                        <div class="h-4 bg-gradient-to-r from-gray-200 to-gray-300 dark:from-gray-700 dark:to-gray-600 rounded w-5/6"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Blog Grid -->
        <div v-else-if="categories.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 category-grid">
            <div 
                v-for="(category, index) in categories" 
                :key="category.id"
                class="group category-card">
                <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-xl rounded-2xl shadow-xl hover:shadow-2xl overflow-hidden transition-all duration-500 hover:-translate-y-2 border border-gray-100 dark:border-gray-700/50 h-full flex flex-col">
                    <!-- Image -->
                    <div class="relative overflow-hidden h-64">
                         <a :href="`/category/${category.slug}`">
                        <img 
                            :src="category.photo" 
                            :alt="category.category_name"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                            loading="lazy"
                        >
                        </a>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        
                        <!-- Category Badge -->
                        <div class="absolute top-4 left-4">
                            <span class="inline-block px-4 py-2 bg-gradient-to-r from-purple-500 to-pink-500 text-white text-xs font-bold rounded-full shadow-lg backdrop-blur-sm">
                                {{ category.views || '0' }} ভিউ
                            </span>
                        </div>

                        <!-- Reading Time -->
                        <div class="absolute top-4 right-4 bg-white/90 dark:bg-gray-800/90 backdrop-blur-md px-3 py-1.5 rounded-full shadow-lg">
                            <div class="flex items-center space-x-1 text-xs font-semibold text-gray-700 dark:text-gray-300">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>{{ category.read_time || '5' }} মিনিট</span>
                            </div>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="p-6 flex-1 flex flex-col">
                        <a :href="`/category/${category.slug}`">
                        <h3 class="text-xl lg:text-2xl font-bold text-gray-900 dark:text-white mb-3 line-clamp-2 group-hover:text-transparent group-hover:bg-clip-text group-hover:bg-gradient-to-r group-hover:from-purple-600 group-hover:to-pink-600 transition-all duration-300">
                            {{ category.category_name }}
                        </h3>
                          </a>
                        <!-- Excerpt -->
                        <p class="text-gray-600 dark:text-gray-400 mb-4 line-clamp-3 flex-1 leading-relaxed">
                          <a :href="`/category/${category.slug}`"> {{ category.introduction || category.meta_description  }}  </a>
                        </p>

                        <!-- Meta Info -->
                        <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                            <!-- Author & Date -->
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center shadow-md">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                                <div class="text-sm">
                                    <p class="font-semibold text-gray-700 dark:text-gray-300">{{ category?.user?.name || 'Admin' }}</p>
                                    <p class="text-gray-500 dark:text-gray-500 text-xs">{{ formatDate(category?.publish_date) }}</p>
                                </div>
                            </div>

                            <!-- Read More Button -->
                            <a 
                                :href="`/category/${category.slug}`"
                                class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white text-sm font-bold rounded-lg shadow-md hover:shadow-lg hover:scale-105 transition-all duration-300 group">
                                <span>বিস্তারিত</span>
                                <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- No Results -->
        <div v-else-if="!loading && categories.length === 0" class="text-center py-20">
            <div class="max-w-md mx-auto">
                <div class="w-32 h-32 mx-auto mb-6 bg-gradient-to-br from-purple-100 to-pink-100 dark:from-purple-900/30 dark:to-pink-900/30 rounded-full flex items-center justify-center">
                    <svg class="w-16 h-16 text-purple-500 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">কোন ক্যাটেগোরি  পাওয়া যায়নি</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-6">
                    {{ searchQuery ? 'আপনার অনুসন্ধানের জন্য কোন ফলাফল নেই। অন্য কিছু চেষ্টা করুন।' : 'এখনও কোন ক্যাটেগোরি  প্রকাশিত হয়নি।' }}
                </p>
                <button 
                    v-if="searchQuery"
                    @click="clearSearch"
                    class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-bold rounded-xl shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    অনুসন্ধান পুনরায় সেট করুন
                </button>
            </div>
        </div>

        <!-- Loading More -->
        <div v-if="loading && categories.length > 0" class="text-center py-12">
            <div class="inline-flex items-center space-x-3">
                <div class="w-8 h-8 border-4 border-purple-500 border-t-transparent rounded-full animate-spin"></div>
                <span class="text-lg font-semibold text-gray-700 dark:text-gray-300">আরও ক্যাটেগোরি  লোড হচ্ছে...</span>
            </div>
        </div>

        <!-- Load More Button -->
        <div v-if="hasMore && !loading && categories.length > 0" class="text-center mt-12">
            <button 
                @click="loadMore"
                class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-bold rounded-xl shadow-xl hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 group">
                <svg class="w-5 h-5 mr-3 group-hover:rotate-180 transition-transform duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                আরও ক্যাটেগোরি  দেখুন
            </button>
        </div>
    </div>
</template>
