<script setup>
import { ref, reactive, onMounted } from 'vue';
import { Form } from 'vform';
import { useRoute, useRouter } from 'vue-router';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
gsap.registerPlugin(ScrollTrigger);

const route = useRoute();
const router = useRouter();
const searchResults = ref({ blogs: [], news: [], tools: [], disease: [], medicine: [], event: [] });
const isLoading = ref(false);
const hasSearched = ref(false);
const totalResults = ref(0);

const categories = [
    { id: 'all', label: 'সকল', icon: '🔍' },
    { id: 'blog', label: 'ব্লগ', icon: '📝' },
    { id: 'news', label: 'নিউজ', icon: '📰' },
    { id: 'disease', label: 'রোগ', icon: '🦠' },
    { id: 'medicine', label: 'ওষুধ', icon: '💊' },
    { id: 'event', label: 'ইভেন্ট', icon: '📅' },
    { id: 'tool', label: 'টুলস', icon: '🛠️' },
];

const form = reactive(new Form({
    q: route.query.q || '',
    category: route.query.category || 'all',
}));

const search = async () => {
    if (!form.q.trim()) return;

    isLoading.value = true;
    hasSearched.value = true;
    searchResults.value = { blogs: [], news: [], tools: [], disease: [], medicine: [], event: [] };

    router.replace({ query: { q: form.q, category: form.category } });

    try {
        const params = new URLSearchParams({
            q: form.q,
            category: form.category,
        });
        const response = await axios.get(`/api/search?${params.toString()}`);
        searchResults.value = response.data.results || { blogs: [], news: [], tools: [], disease: [], medicine: [], event: [] };
        totalResults.value =
            (searchResults.value.blogs?.length || 0) +
            (searchResults.value.news?.length || 0) +
            (searchResults.value.tools?.length || 0) +
            (searchResults.value.disease?.length || 0) +
            (searchResults.value.medicine?.length || 0) +
            (searchResults.value.event?.length || 0);
    } catch (error) {
        console.error(error);
    } finally {
        isLoading.value = false;
        animateResults();
    }
};

const selectCategory = (categoryId) => {
    form.category = categoryId;
    if (hasSearched.value) search();
};

const animateResults = () => {
    gsap.fromTo('.result-card',
        { opacity: 0, y: 30 },
        { opacity: 1, y: 0, duration: 0.4, stagger: 0.08, ease: 'power2.out' }
    );
};

const getTypeColor = (type) => {
    const colors = {
        blog: 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300',
        news: 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300',
        tools: 'bg-purple-100 text-purple-700 dark:bg-purple-900/40 dark:text-purple-300',
        disease: 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300',
        medicine: 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300',
        event: 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300',
    };
    return colors[type] || 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300';
};

const getTypeIcon = (type) => {
    const icons = { blog: '📝', news: '📰', tools: '🛠️', disease: '🦠', medicine: '💊', event: '📅' };
    return icons[type] || '📄';
};

const formatDate = (dateStr) => {
    return new Date(dateStr).toLocaleDateString('bn-BD', {
        year: 'numeric', month: 'long', day: 'numeric'
    });
};

onMounted(() => {
    if (form.q) search();
});
</script>

<template>
    <div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-8 px-4">
        <div class="max-w-4xl mx-auto">

            <!-- Search Box -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md p-6 mb-6">
                <h1 class="text-2xl font-bold text-gray-800 dark:text-white mb-4 text-center">🔍 সার্চ করুন</h1>
                <form @submit.prevent="search" class="flex gap-2">
                    <input v-model="form.q" type="text" placeholder="কী খুঁজছেন?"
                        class="flex-1 px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500" />
                    <button type="submit" :disabled="isLoading"
                        class="px-6 py-3 bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white font-semibold rounded-xl transition duration-200 flex items-center gap-2">
                        <span v-if="isLoading">⏳</span>
                        <span v-else>🔍</span>
                        {{ isLoading ? 'খোঁজা হচ্ছে...' : 'সার্চ' }}
                    </button>
                </form>

                <!-- Category Filter -->
                <div class="flex flex-wrap gap-2 mt-4">
                    <button v-for="cat in categories" :key="cat.id" type="button" @click="selectCategory(cat.id)"
                        :class="[
                            'px-3 py-1.5 rounded-full text-sm font-medium transition duration-200',
                            form.category === cat.id
                                ? 'bg-blue-600 text-white'
                                : 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-blue-100'
                        ]">
                        {{ cat.icon }} {{ cat.label }}
                    </button>
                </div>
            </div>

            <!-- Loading -->
            <div v-if="isLoading" class="text-center py-12">
                <div class="inline-block w-10 h-10 border-4 border-blue-500 border-t-transparent rounded-full animate-spin"></div>
                <p class="mt-3 text-gray-500 dark:text-gray-400">খোঁজা হচ্ছে...</p>
            </div>

            <!-- No Results -->
            <div v-else-if="hasSearched && totalResults === 0" class="text-center py-12">
                <p class="text-5xl mb-3">😔</p>
                <p class="text-gray-500 dark:text-gray-400 text-lg">কোনো ফলাফল পাওয়া যায়নি।</p>
            </div>

            <!-- Results -->
            <div v-else-if="hasSearched">
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                    মোট <strong>{{ totalResults }}</strong> টি ফলাফল পাওয়া গেছে
                </p>

                <!-- Blogs -->
                <div v-if="searchResults.blogs?.length" class="mb-6">
                    <h2 class="text-lg font-bold text-gray-700 dark:text-gray-200 mb-3 flex items-center gap-2">
                        📝 ব্লগ <span class="text-sm font-normal text-gray-400">({{ searchResults.blogs.length }})</span>
                    </h2>
                    <div class="space-y-4">
                        <div v-for="item in searchResults.blogs" :key="item.slug"
                            class="result-card bg-white dark:bg-gray-800 rounded-xl shadow-sm p-4 flex gap-4 hover:shadow-md transition">
                            <img v-if="item.photo" :src="item.photo" :alt="item.title"
                                class="w-20 h-20 object-cover rounded-lg flex-shrink-0" />
                            <div v-else
                                class="w-20 h-20 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center flex-shrink-0 text-3xl">
                                📝</div>
                            <div class="flex flex-col justify-between flex-1">
                                <div>
                                    <span :class="['text-xs px-2 py-0.5 rounded-full font-medium mr-2', getTypeColor('blog')]">
                                        {{ getTypeIcon('blog') }} ব্লগ
                                    </span>
                                    <h3 class="text-gray-800 dark:text-white font-semibold mt-1">{{ item.title }}</h3>
                                    <p class="text-gray-500 dark:text-gray-400 text-sm mt-1 line-clamp-2">{{ item.introduction }}</p>
                                </div>
                                <div class="flex items-center justify-between mt-2">
                                    <span class="text-xs text-gray-400">{{ formatDate(item.created_at) }}</span>
                                    <a :href="`/blog/${item.slug}`" class="text-blue-500 hover:underline text-sm">পড়ুন →</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-3">
                        <a href="/blogs" class="text-blue-500 hover:underline text-sm">সব ব্লগ দেখুন →</a>
                    </div>
                </div>

                <!-- News -->
                <div v-if="searchResults.news?.length" class="mb-6">
                    <h2 class="text-lg font-bold text-gray-700 dark:text-gray-200 mb-3 flex items-center gap-2">
                        📰 নিউজ <span class="text-sm font-normal text-gray-400">({{ searchResults.news.length }})</span>
                    </h2>
                    <div class="space-y-4">
                        <div v-for="item in searchResults.news" :key="item.slug"
                            class="result-card bg-white dark:bg-gray-800 rounded-xl shadow-sm p-4 flex gap-4 hover:shadow-md transition">
                            <img v-if="item.photo" :src="item.photo" :alt="item.title"
                                class="w-20 h-20 object-cover rounded-lg flex-shrink-0" />
                            <div v-else
                                class="w-20 h-20 bg-green-100 dark:bg-green-900 rounded-lg flex items-center justify-center flex-shrink-0 text-3xl">
                                📰</div>
                            <div class="flex flex-col justify-between flex-1">
                                <div>
                                    <span :class="['text-xs px-2 py-0.5 rounded-full font-medium mr-2', getTypeColor('news')]">
                                        {{ getTypeIcon('news') }} নিউজ
                                    </span>
                                    <h3 class="text-gray-800 dark:text-white font-semibold mt-1">{{ item.title }}</h3>
                                    <p class="text-gray-500 dark:text-gray-400 text-sm mt-1 line-clamp-2">{{ item.introduction }}</p>
                                </div>
                                <div class="flex items-center justify-between mt-2">
                                    <span class="text-xs text-gray-400">{{ formatDate(item.created_at) }}</span>
                                    <a :href="`/news/${item.slug}`" class="text-green-500 hover:underline text-sm">পড়ুন →</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-3">
                        <a href="/news" class="text-green-500 hover:underline text-sm">সব নিউজ দেখুন →</a>
                    </div>
                </div>

                <!-- Disease -->
                <div v-if="searchResults.disease?.length" class="mb-6">
                    <h2 class="text-lg font-bold text-gray-700 dark:text-gray-200 mb-3 flex items-center gap-2">
                        🦠 রোগ <span class="text-sm font-normal text-gray-400">({{ searchResults.disease.length }})</span>
                    </h2>
                    <div class="space-y-4">
                        <div v-for="item in searchResults.disease" :key="item.slug"
                            class="result-card bg-white dark:bg-gray-800 rounded-xl shadow-sm p-4 flex gap-4 hover:shadow-md transition">
                            <img v-if="item.photo" :src="item.photo" :alt="item.diseases_name"
                                class="w-20 h-20 object-cover rounded-lg flex-shrink-0" />
                            <div v-else
                                class="w-20 h-20 bg-red-100 dark:bg-red-900 rounded-lg flex items-center justify-center flex-shrink-0 text-3xl">
                                🦠</div>
                            <div class="flex flex-col justify-between flex-1">
                                <div>
                                    <span :class="['text-xs px-2 py-0.5 rounded-full font-medium mr-2', getTypeColor('disease')]">
                                        {{ getTypeIcon('disease') }} রোগ
                                    </span>
                                    <h3 class="text-gray-800 dark:text-white font-semibold mt-1">{{ item.diseases_name }}</h3>
                                    <p class="text-gray-400 text-xs">{{ item.en_diseases_name }}</p>
                                    <p class="text-gray-500 dark:text-gray-400 text-sm mt-1 line-clamp-2">{{ item.introduction }}</p>
                                </div>
                                <div class="flex items-center justify-between mt-2">
                                    <span class="text-xs text-gray-400">{{ formatDate(item.created_at) }}</span>
                                    <a :href="`/disease/${item.slug}`" class="text-red-500 hover:underline text-sm">দেখুন →</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-3">
                        <a href="/diseases" class="text-red-500 hover:underline text-sm">সব রোগ দেখুন →</a>
                    </div>
                </div>

                <!-- Medicine -->
                <div v-if="searchResults.medicine?.length" class="mb-6">
                    <h2 class="text-lg font-bold text-gray-700 dark:text-gray-200 mb-3 flex items-center gap-2">
                        💊 ওষুধ <span class="text-sm font-normal text-gray-400">({{ searchResults.medicine.length }})</span>
                    </h2>
                    <div class="space-y-4">
                        <div v-for="item in searchResults.medicine" :key="item.slug"
                            class="result-card bg-white dark:bg-gray-800 rounded-xl shadow-sm p-4 flex gap-4 hover:shadow-md transition">
                            <img v-if="item.photo" :src="item.photo" :alt="item.medicine_name"
                                class="w-20 h-20 object-cover rounded-lg flex-shrink-0" />
                            <div v-else
                                class="w-20 h-20 bg-yellow-100 dark:bg-yellow-900 rounded-lg flex items-center justify-center flex-shrink-0 text-3xl">
                                💊</div>
                            <div class="flex flex-col justify-between flex-1">
                                <div>
                                    <span :class="['text-xs px-2 py-0.5 rounded-full font-medium mr-2', getTypeColor('medicine')]">
                                        {{ getTypeIcon('medicine') }} ওষুধ
                                    </span>
                                    <h3 class="text-gray-800 dark:text-white font-semibold mt-1">{{ item.medicine_name }}</h3>
                                    <p class="text-gray-500 dark:text-gray-400 text-sm mt-1 line-clamp-2">{{ item.introduction }}</p>
                                </div>
                                <div class="flex items-center justify-between mt-2">
                                    <span class="text-xs text-gray-400">{{ formatDate(item.created_at) }}</span>
                                    <a :href="`/medicine/${item.slug}`" class="text-yellow-500 hover:underline text-sm">দেখুন →</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-3">
                        <a href="/medicines" class="text-yellow-500 hover:underline text-sm">সব ওষুধ দেখুন →</a>
                    </div>
                </div>

                <!-- Event -->
                <div v-if="searchResults.event?.length" class="mb-6">
                    <h2 class="text-lg font-bold text-gray-700 dark:text-gray-200 mb-3 flex items-center gap-2">
                        📅 ইভেন্ট <span class="text-sm font-normal text-gray-400">({{ searchResults.event.length }})</span>
                    </h2>
                    <div class="space-y-4">
                        <div v-for="item in searchResults.event" :key="item.slug"
                            class="result-card bg-white dark:bg-gray-800 rounded-xl shadow-sm p-4 flex gap-4 hover:shadow-md transition">
                            <img v-if="item.photo" :src="item.photo" :alt="item.title"
                                class="w-20 h-20 object-cover rounded-lg flex-shrink-0" />
                            <div v-else
                                class="w-20 h-20 bg-indigo-100 dark:bg-indigo-900 rounded-lg flex items-center justify-center flex-shrink-0 text-3xl">
                                📅</div>
                            <div class="flex flex-col justify-between flex-1">
                                <div>
                                    <span :class="['text-xs px-2 py-0.5 rounded-full font-medium mr-2', getTypeColor('event')]">
                                        {{ getTypeIcon('event') }} ইভেন্ট
                                    </span>
                                    <h3 class="text-gray-800 dark:text-white font-semibold mt-1">{{ item.title }}</h3>
                                    <p class="text-gray-500 dark:text-gray-400 text-sm mt-1 line-clamp-2">{{ item.introduction }}</p>
                                </div>
                                <div class="flex items-center justify-between mt-2">
                                    <span class="text-xs text-gray-400">{{ formatDate(item.created_at) }}</span>
                                    <a :href="`/event/${item.slug}`" class="text-indigo-500 hover:underline text-sm">দেখুন →</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-3">
                        <a href="/events" class="text-indigo-500 hover:underline text-sm">সব ইভেন্ট দেখুন →</a>
                    </div>
                </div>

                <!-- Tools -->
                <div v-if="searchResults.tools?.length" class="mb-6">
                    <h2 class="text-lg font-bold text-gray-700 dark:text-gray-200 mb-3 flex items-center gap-2">
                        🛠️ টুলস <span class="text-sm font-normal text-gray-400">({{ searchResults.tools.length }})</span>
                    </h2>
                    <div class="space-y-4">
                        <div v-for="item in searchResults.tools" :key="item.slug"
                            class="result-card bg-white dark:bg-gray-800 rounded-xl shadow-sm p-4 flex gap-4 hover:shadow-md transition">
                            <img v-if="item.photo" :src="item.photo" :alt="item.page_name"
                                class="w-20 h-20 object-cover rounded-lg flex-shrink-0" />
                            <div v-else
                                class="w-20 h-20 bg-purple-100 dark:bg-purple-900 rounded-lg flex items-center justify-center flex-shrink-0 text-3xl">
                                🛠️</div>
                            <div class="flex flex-col justify-between flex-1">
                                <div>
                                    <span :class="['text-xs px-2 py-0.5 rounded-full font-medium mr-2', getTypeColor('tools')]">
                                        {{ getTypeIcon('tools') }} টুলস
                                    </span>
                                    <h3 class="text-gray-800 dark:text-white font-semibold mt-1">{{ item.page_name }}</h3>
                                    <p class="text-gray-500 dark:text-gray-400 text-sm mt-1 line-clamp-2">{{ item.introduction }}</p>
                                </div>
                                <div class="flex items-center justify-between mt-2">
                                    <span class="text-xs text-gray-400">{{ formatDate(item.created_at) }}</span>
                                    <a :href="`/tool/${item.slug}`" class="text-purple-500 hover:underline text-sm">দেখুন →</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-3">
                        <a href="/tools" class="text-purple-500 hover:underline text-sm">সব টুলস দেখুন →</a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</template>