<script setup>
import { ref, onMounted } from 'vue';

// Updated Credentials from your request
const channelId = 'UCchs6d0im_KEcHzB9D6qtBQ';
const apiKey = 'AIzaSyCVXvZOny5w8BnulzzJzeR5O9yO-4Ne1MU';

const latestVideo = ref(null);
const loading = ref(true);
const error = ref(null);

const fetchLatestVideo = async () => {
    try {
        // 1. Get the Uploads Playlist ID for the channel
        const channelUrl = new URL('https://www.googleapis.com/youtube/v3/channels');
        channelUrl.search = new URLSearchParams({
            part: 'contentDetails',
            id: channelId,
            key: apiKey
        });

        const channelRes = await fetch(channelUrl);
        const channelData = await channelRes.json();
        
        // Validation check for Channel API
        if (channelData.error) {
            throw new Error(`Channel API Error: ${channelData.error.message}`);
        }
        if (!channelData.items || channelData.items.length === 0) {
            throw new Error('Channel not found');
        }

        const uploadsPlaylistId = channelData.items[0].contentDetails.relatedPlaylists.uploads;

        // 2. Get the most recent video from that playlist
        const playlistUrl = new URL('https://www.googleapis.com/youtube/v3/playlistItems');
        playlistUrl.search = new URLSearchParams({
            part: 'snippet',
            playlistId: uploadsPlaylistId,
            maxResults: 1,
            key: apiKey
        });

        const playlistRes = await fetch(playlistUrl);
        const playlistData = await playlistRes.json();

        // Validation check for Playlist API
        if (playlistData.error) {
            throw new Error(`Playlist API Error: ${playlistData.error.message}`);
        }

        if (playlistData.items && playlistData.items.length > 0) {
            const videoItem = playlistData.items[0];
            const videoId = videoItem.snippet.resourceId.videoId;
            
            // 3. Get statistics (view count) for that video
            const videoStatsUrl = new URL('https://www.googleapis.com/youtube/v3/videos');
            videoStatsUrl.search = new URLSearchParams({
                part: 'statistics',
                id: videoId,
                key: apiKey
            });

            const videoStatsRes = await fetch(videoStatsUrl);
            const videoStatsData = await videoStatsRes.json();

            // Validation check for Video Stats API
            if (videoStatsData.error) {
                throw new Error(`Stats API Error: ${videoStatsData.error.message}`);
            }

            if (videoStatsData.items && videoStatsData.items.length > 0) {
                latestVideo.value = {
                    id: videoId,
                    title: videoItem.snippet.title,
                    formattedViews: Number(videoStatsData.items[0].statistics.viewCount).toLocaleString()
                };
            }
        } else {
             console.warn('No videos found in the uploads playlist.');
        }
    } catch (err) {
        console.error('Error fetching YouTube data:', err);
        error.value = "Unable to load video.";
    } finally {
        loading.value = false;
    }
};

onMounted(() => {
    fetchLatestVideo();
});
</script>

<template>
    <section id="codeSection" class="py-20 px-4">
        <div class="container mx-auto max-w-5xl">
            <div class="text-center mb-12 section-header">
                <h2 class="text-4xl md:text-5xl font-bold mb-4 text-gray-900 dark:text-white"> আমাদের   ভিডিও  </h2>
                <p class="text-xl text-gray-600 dark:text-gray-400">এই সময়ে আমাদের  ভিডিও  দেখতে ক্লিক করুন </p>
            </div>

            <div id="codeBlock" class="bg-gray-900 rounded-2xl overflow-hidden border border-gray-800 relative aspect-video shadow-2xl">
                
                <div v-if="loading" class="absolute inset-0 flex items-center justify-center text-white">
                    <p>Loading latest video...</p>
                </div>

                <div v-else-if="latestVideo" class="w-full h-full flex flex-col">
                    <iframe 
                        :src="`https://www.youtube.com/embed/${latestVideo.id}`" 
                        class="w-full flex-grow border-0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                        allowfullscreen>
                    </iframe>
                    <div class="bg-gray-800 p-4 text-white flex justify-between items-center">
                        <h3 class="font-semibold truncate pr-4">{{ latestVideo.title }}</h3>
                        <span class="text-sm bg-red-600 px-3 py-1 rounded-full flex-shrink-0">
                            👁 {{ latestVideo.formattedViews }} Views
                        </span>
                    </div>
                </div>

                <div v-else class="absolute inset-0 flex items-center justify-center text-white">
                    <p>{{ error }}</p>
                </div>
            </div>
        </div>
    </section>

</template>