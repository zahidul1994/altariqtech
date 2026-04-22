<script setup>
import { ref, onMounted, computed } from 'vue';
import axios from 'axios';

const diseases = ref([]);
const loading = ref(true);
const error = ref(null);
const itemsPerPage = 6; // Show 6 items initially
const currentPage = ref(1);

const fetchLatestDiseases = async () => {
    try {
        const response = await axios.get('/api/latest-disease');
        diseases.value = response.data;
    } catch (err) {
        console.error('Error fetching diseases:', err);
        error.value = 'Unable to load diseases';
    } finally {
        loading.value = false;
    }
};

onMounted(() => {
    fetchLatestDiseases();
});



// Computed property to get visible diseases based on current page
const visibleDiseases = computed(() => {
    return diseases.value.slice(0, currentPage.value * itemsPerPage);
});

// Check if there are more items to load
const hasMore = computed(() => {
    return visibleDiseases.value.length < diseases.value.length;
});

// Load more function
const loadMore = () => {
    currentPage.value++;
};

// Remaining items count
const remainingItems = computed(() => {
    return diseases.value.length - visibleDiseases.value.length;
});
</script>

<template>
    <section id="diseaseSection" class="py-20 px-4 bg-gradient-to-b from-gray-50 to-white dark:from-gray-900 dark:to-gray-800">
        <div class="container mx-auto max-w-7xl">
            <!-- Section Header -->
            <div class="text-center mb-16 section-header">
                <h2 class="text-4xl md:text-5xl font-bold mb-4 text-gray-900 dark:text-white">
                    সর্বশেষ রোগসমূহ
                </h2>
                <p class="text-xl text-gray-600 dark:text-gray-400">
                    স্বাস্থ্য সম্পর্কিত সর্বশেষ তথ্য এবং রোগের বিবরণ
                </p>
            </div>

            <!-- Loading State -->
            <div v-if="loading" class="flex items-center justify-center py-20">
                <div class="animate-spin rounded-full h-16 w-16 border-t-4 border-b-4 border-blue-500"></div>
            </div>

            <!-- Error State -->
            <div v-else-if="error" class="text-center py-20">
                <div class="text-red-500 text-xl">{{ error }}</div>
            </div>

            <!-- Disease Grid -->
            <div v-else>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div 
                        v-for="disease in visibleDiseases" 
                        :key="disease.id"
                        class="group bg-white dark:bg-gray-800 rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2"
                    >
                        <!-- Disease Image -->
                        <div class="relative h-56 overflow-hidden bg-gradient-to-br from-blue-100 to-purple-100 dark:from-blue-900 dark:to-purple-900">
                            <img 
                                v-if="disease.photo"
                                :src="disease.photo" 
                                :alt="disease.diseases_name"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                            />
                            <div v-else class="w-full h-full flex items-center justify-center">
                                <svg class="w-24 h-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <!-- Overlay Badge -->
                            <div class="absolute top-4 right-4 bg-red-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                                {{ disease.type }}
                            </div>
                        </div>

                        <!-- Disease Content -->
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-3 text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors line-clamp-2">
                              <a 
                                :href="`/disease/${disease.slug}`">  {{ disease.diseases_name }}</a>
                            </h3>
                            
                            <p class="text-gray-600 dark:text-gray-400 mb-4 line-clamp-3 text-sm leading-relaxed">
                             <a 
                                :href="`/disease/${disease.slug}`">{{(disease.introduction) }} </a>
                            </p>

                            <!-- Read More Button -->
                            <a 
                                :href="`/disease/${disease.slug}`"
                                class="inline-flex items-center gap-2 text-blue-600 dark:text-blue-400 font-semibold hover:gap-3 transition-all group/link"
                            >
                                <span>বিস্তারিত পড়ুন</span>
                                <svg class="w-5 h-5 group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                </svg>
                            </a>
                        </div>

                        <!-- Bottom Accent Line -->
                        <div class="h-1 bg-gradient-to-r from-blue-500 to-purple-500 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></div>
                    </div>
                </div>

                <!-- Load More Button -->
                <div v-if="hasMore" class="text-center mt-12">
                    <button 
                        @click="loadMore"
                        class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white px-8 py-4 rounded-full font-semibold text-lg hover:from-blue-700 hover:to-purple-700 transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl"
                    >
                        <span>আরও দেখুন ({{ remainingItems }} টি বাকি)</span>
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                </div>

                <!-- View All Button (shown when all loaded) -->
                <div v-else class="text-center mt-12">
                    <a 
                        href="/diseases"
                        class="inline-flex items-center gap-2 bg-gradient-to-r from-green-600 to-teal-600 text-white px-8 py-4 rounded-full font-semibold text-lg hover:from-green-700 hover:to-teal-700 transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl"
                    >
                        <span>সব রোগ দেখুন</span>
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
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

.section-header {
    animation: fadeInUp 0.6s ease-out;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>