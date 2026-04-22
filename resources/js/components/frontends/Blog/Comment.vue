

<script setup>
import { reactive, watch, onMounted } from 'vue'
import Form from 'vform'
import moment from 'moment'
import { toast } from 'vue3-toastify';
import { useRouter, useRoute } from 'vue-router';
import { Button, HasError, AlertError } from 'vform/src/components/tailwind';
import { useCommentStore } from '@/stores/commentStore'
import 'vue3-toastify/dist/index.css';
const commentStore = useCommentStore();
const router = useRouter();
const route = useRoute();

const form = reactive(new Form({
    blog_id:route.params.slug,
    news_id: '',
    price_id: '',
    name: '',
    phone:'',
    email: '',
    comment: '',
    status: '',
    
}));
commentStore.getCommentByBlogId(route.params.slug).then(() => {
    commentStore.blogComments;
   
});



const createComment = async () => {
    try {

        await form.post(`api/comment-store`).then((response) => {
            if (response.data.success == true) {
                toast.success('Comment submitted successfully and is pending approval');
                form.reset();
            } else {
                toast.error("Something Was Wrong");
            }
        });

    } catch (error) {
        toast.error('Submit failed');
    }
};


</script>


<template>
          <!-- Comments Section -->
       
                <div class="mx-auto max-w-4xl">
                    <div class="mb-8">
                        <h2 class="flex items-center text-3xl font-bold text-gray-900 dark:text-white">
                            <svg class="mr-3 h-8 w-8 text-blue-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                            Comments  <span class="ml-2 text-lg text-gray-500 dark:text-gray-400">({{ commentStore.blogComments.length }})</span>
                        </h2>
                    </div>

                    <AlertError :form="form" />
                    <div class="mb-8 rounded-2xl border border-gray-100 bg-white/80 p-6 shadow-xl backdrop-blur-xl dark:border-gray-700/50 dark:bg-gray-800/80 lg:p-8">
                        <h3 class="mb-6 text-xl font-bold text-gray-900 dark:text-white"></h3>
                         <form class="space-y-4" method="POST" @submit.prevent="createComment" @keydown="form.onKeydown($event)">
                            <HasError :form="form" field="name" />
                            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                <input type="text" placeholder="Your Name *" v-model="form.name" 
                                    class="rounded-lg border border-gray-300 bg-white px-4 py-3 text-gray-900 transition-all focus:border-transparent focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" :class="{ 'is-invalid': form.errors.has('name') }">
                                    <HasError :form="form" field="email" />
                                <input type="email" placeholder="Your Email *" v-model="form.email" required
                                    class="rounded-lg border border-gray-300 bg-white px-4 py-3 text-gray-900 transition-all focus:border-transparent focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" :class="{ 'is-invalid': form.errors.has('email') }">
                                    
                            </div>
                            <textarea rows="4" placeholder="Your Comment *" v-model="form.comment" required
                                class="w-full resize-none rounded-lg border border-gray-300 bg-white px-4 py-3 text-gray-900 transition-all focus:border-transparent focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" :class="{ 'is-invalid': form.errors.has('comment') }"></textarea>
                                <HasError :form="form" field="comment" />
                            <Button type="submit" :form="form"
                                class="inline-block rounded-lg bg-blue-600 px-6 py-3 font-semibold text-white transition-all hover:bg-blue-700 focus:bg-blue-700 focus:outline-none mouse:pointer">
                                Post Comment
                            </Button>
                        </form>
                    </div>

                    <!-- Comments List -->
                    <div class="space-y-6">
                       
                            <div
                                class="rounded-2xl border border-gray-100 bg-white/80 p-6 shadow-xl backdrop-blur-xl transition-shadow duration-300 hover:shadow-2xl dark:border-gray-700/50 dark:bg-gray-800/80" v-for="(comment, index) in commentStore.blogComments" :key="index">
                                
                                <div class="flex items-start space-x-4">
                                    <img :src="`https://ui-avatars.com/api/?name=${comment.name}&background=random`"
                                        :alt="comment.name" class="h-12 w-12 flex-shrink-0 rounded-full">
                                    <div class="flex-1">
                                        <div class="mb-2 flex items-center justify-between">
                                            <div>
                                                <h4 class="text-lg font-bold text-gray-900 dark:text-white">
                                                    {{ comment.name }}</h4>
                                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                                    {{ moment(comment.created_at).fromNow() }}
                                                </p>
                                                </div>    <button
                                                class="text-gray-400 transition-colors hover:text-blue-500 dark:hover:text-blue-400">
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                                                </svg>
                                            </button>
                                        </div>
                                        <p class="leading-relaxed text-gray-700 dark:text-gray-300">
                                            {{ comment?.comment }}
                                        </p>
                                        <div class="mt-3 flex items-center space-x-4">
                                            <button
                                                class="flex items-center space-x-1 text-sm text-gray-500 transition-colors hover:text-blue-600 dark:text-gray-400 dark:hover:text-blue-400">
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5" />
                                                </svg>
                                                <span>Like ({{ comment.likes }})</span>
                                            </button>
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                       
                    </div>

                </div>
           

</template>