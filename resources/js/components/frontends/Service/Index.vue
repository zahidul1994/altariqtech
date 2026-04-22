<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { useSettingStore } from '@/stores/settingStore';
gsap.registerPlugin(ScrollTrigger);
const services = ref([]);
const loading = ref(false);
const page = ref(1);
const hasMore = ref(true);
const searchQuery = ref('');
const searchTimeout = ref(null);
const perPage = ref(9);
const pageLoaded = ref(false);
const settingStore = useSettingStore();

// Get settings
settingStore.getSetting().then(() => {
  settingStore.setting;
});

// Load services function
const loadServices = async () => {
    if (loading.value || !hasMore.value) return;

    loading.value = true;

    try {
        const response = await axios.get('/api/services', {
            params: {
                page: page.value,
                per_page: perPage.value,
                search: searchQuery.value
            }
        });

        let newServices = response.data.data;
        if (page.value === 1) {
            services.value = newServices;
            setTimeout(() => {
                gsap.from('.service-card', {
                    opacity: 0,
                    y: 50,
                    duration: 0.8,
                    stagger: 0.15,
                    ease: 'power3.out',
                    scrollTrigger: {
                        trigger: '.service-grid',
                        start: 'top 80%',
                        toggleActions: 'play none none none',
                        once: true
                    }
                });
            }, 100);
        } else {
            services.value = [...services.value, ...newServices];
        }

        hasMore.value = newServices.length === perPage.value;
        page.value++;

    } catch (error) {
        console.error('Error loading services:', error);
    } finally {
        loading.value = false;
    }
};



// Clear search
const clearSearch = () => {
    searchQuery.value = '';
    resetPagination();
    loadServices();
};

// Reset pagination
const resetPagination = () => {
    page.value = 1;
    hasMore.value = true;
    services.value = [];
};

// Load more services
const loadMore = () => {
    loadServices();
};


// Lifecycle hooks
onMounted(async () => {
    await loadServices();
    setTimeout(() => {
        pageLoaded.value = true;
    }, 100);
});

onBeforeUnmount(() => {
    if (searchTimeout.value) {
        clearTimeout(searchTimeout.value);
    }

    ScrollTrigger.getAll().forEach(trigger => trigger.kill());
});
</script>

<template>
    <div class="container mx-auto py-12">
        <!-- Loading State -->
        <div v-if="loading && services.length === 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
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
        <div v-else-if="services.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 service-grid">
            <div 
                v-for="(service, index) in services" 
                :key="index"
                class="group service-card">
                <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-xl rounded-2xl shadow-xl hover:shadow-2xl overflow-hidden transition-all duration-500 hover:-translate-y-2 border border-gray-100 dark:border-gray-700/50 h-full flex flex-col">
                    <!-- Image -->
                    <div class="relative overflow-hidden h-64">
                         <a :href="`/service/${service.slug}`">
                        <img 
                            :src="service.photo" 
                            :alt="service.service_name"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                            loading="lazy"
                        >
                        </a>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        
                        <!-- Category Badge -->
                        <div class="absolute top-4 left-4">
                            <span class="inline-block px-4 py-2 bg-gradient-to-r from-purple-500 to-pink-500 text-white text-xs font-bold rounded-full shadow-lg backdrop-blur-sm">
                                {{ service.en_service_name }}
                            </span>
                        </div>

                        <!-- Reading Time -->
                        <div class="absolute top-4 right-4 bg-white/90 dark:bg-gray-800/90 backdrop-blur-md px-3 py-1.5 rounded-full shadow-lg">
                            <div class="flex items-center space-x-1 text-xs font-semibold text-gray-700 dark:text-gray-300">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                                <strong>{{ service.minimum_price }} {{ settingStore?.setting?.currency_icon }} </strong>
                            </div>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="p-6 flex-1 flex flex-col">
                        <a :href="`/service/${service.slug}`">
                        <h3 class="text-xl lg:text-2xl font-bold text-gray-900 dark:text-white mb-3 line-clamp-2 group-hover:text-transparent group-hover:bg-clip-text group-hover:bg-gradient-to-r group-hover:from-purple-600 group-hover:to-pink-600 transition-all duration-300">
                            {{ service.service_name }}
                        </h3>
                          </a>
                        <!-- Excerpt -->
                        <p class="text-gray-600 dark:text-gray-400 mb-4 line-clamp-3 flex-1 leading-relaxed">
                          <a :href="`/service/${service.slug}`"> {{ service.introduction  }}  </a>
                        </p>

                        <!-- Meta Info -->
                        <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                           <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center shadow-md">
                                <i class="fa fa-star"></i>
                                </div>
                                <div class="text-sm">
                                    <h4 class="text-gray-500 dark:text-gray-500 text-xs">{{ settingStore?.setting?.currency_name }} {{ service.minimum_price }}{{ settingStore?.setting?.currency_icon }} থেকে  শুরু  </h4>
                                </div>
                            </div>

                            <!-- Read More Button -->
                            <a 
                                :href="`/service/${service.slug}`"
                                class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white text-sm font-bold rounded-lg shadow-md hover:shadow-lg hover:scale-105 transition-all duration-300 group">
                                <span>অর্ডার  করুন </span>
                                <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Load More Button -->
        <div v-if="hasMore && !loading && services.length > 0" class="text-center mt-12">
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
