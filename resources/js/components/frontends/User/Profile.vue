<script setup>
import { ref, onMounted, computed } from 'vue';
import { useRoute } from 'vue-router';
import AuthorBlog from '@/partials/AuthorBlog.vue';
import AuthorNews from '@/partials/AuthorNews.vue';
import AuthorComment from '@/partials/AuthorComment.vue';

const route = useRoute();
const username = route.params.username;
const activeTab = ref('blogs');

const showTab = (tabName) => {
    activeTab.value = tabName;
};

</script>

<template>
    <section class="container mx-auto px-4 mt-16 mb-20">
        <div class="max-w-6xl mx-auto">
            <!-- Tab Navigation -->
            <div class="flex gap-8 mb-12 border-b border-gray-200 overflow-x-auto">
                <button 
                    @click="showTab('blogs')"
                    :class="[
                        'content-tab px-6 py-4 font-bold text-lg whitespace-nowrap transition-colors duration-300',
                        activeTab === 'blogs' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-600 hover:text-blue-500'
                    ]"
                >
                    <i class="fas fa-blog mr-2"></i> Blogs
                </button>
                <button 
                    @click="showTab('news')"
                    :class="[
                        'content-tab px-6 py-4 font-bold text-lg whitespace-nowrap transition-colors duration-300',
                        activeTab === 'news' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-600 hover:text-blue-500'
                    ]"
                >
                    <i class="fas fa-newspaper mr-2"></i> News
                </button>
                <button 
                    @click="showTab('comments')"
                    :class="[
                        'content-tab px-6 py-4 font-bold text-lg whitespace-nowrap transition-colors duration-300',
                        activeTab === 'comments' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-600 hover:text-blue-500'
                    ]"
                >
                    <i class="fas fa-comments mr-2"></i> Comments
                </button>
            </div>

            <!-- Blogs Tab -->
            <div v-show="activeTab === 'blogs'" class="tab-content">
               <AuthorBlog :username="username" />
            </div>

            <!-- News Tab -->
            <div v-show="activeTab === 'news'" class="tab-content">
                <AuthorNews :username="username" />
            </div>

            <!-- Comments Tab -->
            <div v-show="activeTab === 'comments'" class="tab-content">
                <AuthorComment :username="username" />
            </div>
        </div>
    </section>
</template>

<style scoped>
.content-tab {
    position: relative;
}

.content-tab:hover {
    background-color: rgba(59, 130, 246, 0.05);
}
</style>