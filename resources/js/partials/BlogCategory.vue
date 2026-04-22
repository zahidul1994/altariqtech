<script setup>
import { ref, onMounted, onBeforeUnmount, watch } from 'vue';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import axios from 'axios';
import moment from 'moment';
import 'moment/dist/locale/bn';

gsap.registerPlugin(ScrollTrigger);
moment.locale('bn');

// Props
const props = defineProps({
    slug: {
        type: String,
        required: true
    }
});

const blogs = ref([]);
const loading = ref(false);
const page = ref(1);
const hasMore = ref(true);
const perPage = ref(9);
const pageLoaded = ref(false);

// Strip HTML tags (Helper function)
const stripHtml = (html) => {
    if (!html) return '';
    const tmp = document.createElement('div');
    tmp.innerHTML = html;
    return tmp.textContent || tmp.innerText || '';
};

// Format date using moment
const formatDate = (date) => {
    if (!date) return '';
    return moment(date).fromNow();
};

// Load blogs function
const loadBlogs = async () => {
    if (loading.value || !hasMore.value) return;

    loading.value = true;

    try {
        const response = await axios.get(`/api/categories/${props.slug}/blogs`, {
            params: {
                page: page.value,
                per_page: perPage.value,
               
            }
        });

        let newBlogs = response.data.data || [];
        newBlogs = newBlogs.map(blog => {
            if (!blog.excerpt) {
                blog.excerpt = stripHtml(blog.description || blog.introduction).substring(0, 120) + '...';
            }
            return blog;
        });

        if (page.value === 1) {
            blogs.value = newBlogs;
            
            // Animate blog cards after initial load
            setTimeout(() => {
                gsap.from('.blog-card', {
                    opacity: 0,
                    y: 50,
                    duration: 0.8,
                    stagger: 0.15,
                    ease: 'power3.out',
                    scrollTrigger: {
                        trigger: '.blog-grid',
                        start: 'top 80%',
                        toggleActions: 'play none none none',
                        once: true
                    }
                });
            }, 100);
        } else {
            blogs.value = [...blogs.value, ...newBlogs];
        }

        hasMore.value = newBlogs.length === perPage.value;
        page.value++;

    } catch (error) {
        console.error('Error loading author blogs:', error);
        hasMore.value = false;
    } finally {
        loading.value = false;
    }
};



// Reset pagination
const resetPagination = () => {
    page.value = 1;
    hasMore.value = true;
    blogs.value = [];
};

const loadMore = () => {
    loadBlogs();
};

watch(() => props.username, () => {
    resetPagination();
    loadBlogs();
});

// Lifecycle hooks
onMounted(async () => {
    await loadBlogs();
    

    setTimeout(() => {
        pageLoaded.value = true;
    }, 100);
});

onBeforeUnmount(() => {
  ScrollTrigger.getAll().forEach(trigger => trigger.kill());
});
</script>

<template>
    <div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <article class="blog-card bg-white rounded-2xl overflow-hidden animate-fade-in" v-for="blog in blogs" :key="blog.id">
                <a :href="`/blog/${blog.slug}`">
                <div class="relative h-48 overflow-hidden">
                    <img :src="(blog.photo)" 
                         :alt="blog.title" 
                         class="w-full h-full object-cover transition-transform duration-300 hover:scale-110">
                    <div class="absolute top-4 left-4">
                        <span class="badge-custom text-white px-3 py-1 rounded-full text-xs font-bold">
                           {{ blog.read_time }} মিনিট পড়ুন
                        </span>
                    </div>
                </div>
              </a>
                <!-- Blog Content -->
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2 hover:text-indigo-600 transition">
                        <a :href="`/blog/${blog.slug}`">
                            {{ blog.title }}
                        </a>
                    </h3>
                    
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                       <a :href="`/blog/${blog.slug}`">  {{ blog.introduction }}  </a>
                    </p>

                    <!-- Meta Info -->
                    <div class="flex items-center justify-between text-sm text-gray-500">
                        <div class="flex items-center gap-4">
                            <span><i class="far fa-eye mr-1"></i> {{ blog.views ?? 0 }}</span>
                            <span><i class="far fa-comment mr-1"></i> {{ blog.comments_count ?? 0 }}</span>
                        </div>
                        <span class="text-xs">{{ formatDate(blog.created_at) }}</span>
                    </div>
                </div>
            </article>
            
            <!-- Empty State -->
            <div v-if="blogs.length === 0" class="col-span-full text-center py-12">
                <div class="text-gray-400 mb-4">
                    <i class="fas fa-blog text-6xl"></i>
                </div>
                <p class="text-xl text-gray-600">কোনো ব্লগ প্রকাশিত হয়নি</p>
            </div>
        </div>

        <!-- Load More Button - Centered -->
        <div v-if="hasMore && !loading && blogs.length > 0" class="text-center mt-12">
            <button 
                @click="loadMore"
                class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-bold rounded-xl shadow-xl hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 group">
                <svg class="w-5 h-5 mr-3 group-hover:rotate-180 transition-transform duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                আরও ব্লগ দেখুন
            </button>
        </div>

        <!-- Loading More Indicator -->
        <div v-if="loading && blogs.length > 0" class="text-center py-12">
            <div class="inline-flex items-center space-x-3">
                <div class="w-8 h-8 border-4 border-purple-600 border-t-transparent rounded-full animate-spin"></div>
                <span class="text-lg font-semibold text-gray-700">আরও ব্লগ লোড হচ্ছে...</span>
            </div>
        </div>

        <!-- No More Content -->
        <div v-else-if="blogs.length > 0 && !hasMore && !loading" class="text-center py-12">
            <div class="inline-flex items-center gap-2 text-gray-500">
                <i class="fas fa-check-circle text-green-500 text-xl"></i>
                <span class="font-semibold text-lg">সব ব্লগ দেখানো হয়েছে</span>
            </div>
        </div>
    </div>
</template>

<style scoped>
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

.animate-fade-in {
    animation: fadeInUp 0.6s ease-out forwards;
}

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

.blog-card {
    border: 1px solid #e5e7eb;
    transition: all 0.3s ease;
}

.blog-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    border-color: #667eea;
}

.badge-custom {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
</style>