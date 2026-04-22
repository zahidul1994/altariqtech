<script setup>
import { ref, onMounted, computed } from 'vue';
import axios from 'axios';

const medicines = ref([]);
const loading = ref(true);
const error = ref(null);
const itemsPerPage = 6;
const currentPage = ref(1);

const fetchLatestMedicines = async () => {
    try {
        const response = await axios.get('/api/latest-medicine');
        medicines.value = response.data;
    } catch (err) {
        console.error('Error fetching medicines:', err);
        error.value = 'Unable to load medicines';
    } finally {
        loading.value = false;
    }
};

onMounted(() => {
    fetchLatestMedicines();
});

const truncateText = (text, maxLength = 100) => {
    if (!text) return '';
    return text.length > maxLength ? text.substring(0, maxLength) + '...' : text;
};

const visibleMedicines = computed(() => {
    return medicines.value.slice(0, currentPage.value * itemsPerPage);
});

const hasMore = computed(() => {
    return visibleMedicines.value.length < medicines.value.length;
});

const loadMore = () => {
    currentPage.value++;
};

const remainingItems = computed(() => {
    return medicines.value.length - visibleMedicines.value.length;
});
</script>

<template>
    <section id="medicineSection" class="py-20 px-4 bg-gradient-to-b from-white to-blue-50 dark:from-gray-800 dark:to-gray-900">
        <div class="container mx-auto max-w-7xl">
            <!-- Section Header -->
            <div class="text-center mb-16 section-header">
                <div class="inline-block mb-4">
                    <span class="bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-300 px-4 py-2 rounded-full text-sm font-semibold">
                        💊 ঔষধ তথ্য
                    </span>
                </div>
                <h2 class="text-4xl md:text-5xl font-bold mb-4 text-gray-900 dark:text-white">
                    সর্বশেষ ঔষধসমূহ
                </h2>
                <p class="text-xl text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                    আপনার স্বাস্থ্য সুরক্ষার জন্য সর্বশেষ ঔষধ সম্পর্কিত তথ্য
                </p>
            </div>

            <!-- Loading State -->
            <div v-if="loading" class="flex flex-col items-center justify-center py-20">
                <div class="relative">
                    <div class="animate-spin rounded-full h-20 w-20 border-t-4 border-b-4 border-blue-500"></div>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <svg class="w-8 h-8 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z"></path>
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-gray-600 dark:text-gray-400">ঔষধের তথ্য লোড হচ্ছে...</p>
            </div>

            <!-- Error State -->
            <div v-else-if="error" class="text-center py-20">
                <div class="bg-red-100 dark:bg-red-900 border border-red-400 dark:border-red-700 text-red-700 dark:text-red-300 px-6 py-4 rounded-lg inline-block">
                    <svg class="w-12 h-12 mx-auto mb-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                    </svg>
                    <p class="text-lg font-semibold">{{ error }}</p>
                </div>
            </div>

            <!-- Medicine Grid -->
            <div v-else>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div 
                        v-for="medicine in visibleMedicines" 
                        :key="medicine.id"
                        class="group bg-white dark:bg-gray-800 rounded-3xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-3 border border-gray-100 dark:border-gray-700"
                    >
                        <!-- Medicine Image -->
                        <div class="relative h-64 overflow-hidden bg-gradient-to-br from-green-100 via-blue-100 to-purple-100 dark:from-green-900 dark:via-blue-900 dark:to-purple-900">
                            <img 
                                v-if="medicine.photo"
                                :src="medicine.photo" 
                                :alt="medicine.medicine_name"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                            />
                            <div v-else class="w-full h-full flex items-center justify-center">
                                <svg class="w-28 h-28 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                                </svg>
                            </div>
                            <!-- Overlay Badges -->
                            <div class="absolute top-4 left-4 right-4 flex justify-between items-start">
                                <span class="bg-green-500 text-white px-3 py-1.5 rounded-full text-xs font-bold shadow-lg">
                                    {{ medicine.medicine_type }}
                                </span>
                                <span v-if="medicine.type" class="bg-blue-500 text-white px-3 py-1.5 rounded-full text-xs font-bold shadow-lg">
                                    {{ medicine.type }}
                                </span>
                            </div>
                            <!-- Gradient Overlay -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </div>

                        <!-- Medicine Content -->
                        <div class="p-6">
                            <a :href="`/medicine/${medicine.slug}`">
                                <h3 class="text-xl font-bold mb-3 text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors line-clamp-2 leading-tight">
                                    {{ medicine.medicine_name }}
                                </h3>
                            </a>
                            
                            <a :href="`/medicine/${medicine.slug}`">
                                <p class="text-gray-600 dark:text-gray-400 mb-5 line-clamp-3 text-sm leading-relaxed">
                                    {{ truncateText(medicine.introduction, 120) }}
                                </p>
                            </a>

                            <!-- Read More Button -->
                            <a 
                                :href="`/medicine/${medicine.slug}`"
                                class="inline-flex items-center gap-2 text-blue-600 dark:text-blue-400 font-semibold hover:gap-4 transition-all group/link bg-blue-50 dark:bg-blue-900/30 px-4 py-2 rounded-full"
                            >
                                <span>বিস্তারিত দেখুন</span>
                                <svg class="w-5 h-5 group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                </svg>
                            </a>
                        </div>

                        <!-- Bottom Gradient Accent -->
                        <div class="h-1.5 bg-gradient-to-r from-green-500 via-blue-500 to-purple-500 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>
                    </div>
                </div>

                <!-- Load More Button -->
                <div v-if="hasMore" class="text-center mt-16">
                    <button 
                        @click="loadMore"
                        class="inline-flex items-center gap-3 bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 text-white px-10 py-4 rounded-full font-semibold text-lg hover:from-blue-700 hover:via-purple-700 hover:to-pink-700 transform hover:scale-105 transition-all duration-300 shadow-xl hover:shadow-2xl"
                    >
                        <svg class="w-6 h-6 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                        <span>আরও {{ remainingItems }} টি ঔষধ দেখুন</span>
                    </button>
                </div>

                <!-- View All Button -->
                <div v-else class="text-center mt-16">
                    <a 
                        href="/medicines"
                        class="inline-flex items-center gap-3 bg-gradient-to-r from-green-600 to-teal-600 text-white px-10 py-4 rounded-full font-semibold text-lg hover:from-green-700 hover:to-teal-700 transform hover:scale-105 transition-all duration-300 shadow-xl hover:shadow-2xl"
                    >
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        <span>সকল ঔষধ দেখুন</span>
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
    animation: fadeInUp 0.8s ease-out;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Custom scrollbar for better aesthetics */
::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
}

::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
    background: #555;
}
</style>