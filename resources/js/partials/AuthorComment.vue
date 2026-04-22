<script setup>
import { ref, onMounted, computed } from 'vue';
import { useBlogStore } from '@/stores/blogStore'
const blogStore = useBlogStore();
const displayCount = ref(6);
const loading = ref(false);
defineProps({
    username: {
        type: String,
        required: true
    }
});

</script>
<template>
  <h1>coming soon</h1>
</template>
