<script setup>
import { reactive, onMounted, computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import Form from 'vform'
import { toast } from 'vue3-toastify';
import { useServiceStore } from '@/stores/serviceStore'
import { Button, HasError, AlertError } from 'vform/src/components/bootstrap5';
import { useSettingStore } from '@/stores/settingStore';
const route = useRoute();
const router = useRouter();
const serviceStore = useServiceStore();
const settingStore = useSettingStore();
const form = reactive(new Form({
    title: '',
    slug: '',
    service_id: route.params.slug,
    status: 1,
   
}));
settingStore.getSetting().then(() => {
  settingStore.setting;
});
// Fetch event data
serviceStore.latestServiceBySlug(route.params.slug).then(() => {
    serviceStore.latestService;
});
</script>

<template>
    <div>
    
            <div class="mb-10 glass p-8 shadow-xl dark:bg-gray-800/90">
                    <AlertError :form="form" />
                <h2 class="mb-4 text-2xl font-bold text-gray-900 dark:text-white flex items-center">
                    <i class="fas fa-shopping-cart mr-2 text-blue-600"></i> অর্ডার করুন
                </h2>
                  <form method="POST" @submit.prevent="createPage" @keydown="form.onKeydown($event)"  class="space-y-4 order-form">
                    <div>
                        <label for="customer_name" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">আপনার নাম</label>
                        <input type="text" name="customer_name" required class="mt-1 w-full rounded px-4 py-2 dark:bg-gray-800 dark:text-white" />
                    </div>
                    <div>
                        <label for="customer_email" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">ইমেইল</label>
                        <input type="email" name="customer_email" required class="mt-1 w-full rounded px-4 py-2 dark:bg-gray-800 dark:text-white" />
                    </div>
                    <div>
                        <label for="details" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">প্রজেক্টের বিস্তারিত</label>
                        <textarea name="details" required class="mt-1 w-full rounded px-4 py-2 dark:bg-gray-800 dark:text-white"></textarea>
                    </div>
                    <Button type="submit" class="rounded bg-gradient-to-r from-blue-600 to-purple-600 px-8 py-2 font-bold text-white hover:from-blue-700 hover:to-purple-700 shadow-lg transition" :form="form">
                        <i class="fas fa-paper-plane mr-2"></i> অর্ডার করুন
                    </Button>
                </form>
            </div>



             <div if="serviceStore.latestService.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 service-grid">
            <div 
                v-for="(service, index) in serviceStore.latestService" 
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
</div>
</template>

