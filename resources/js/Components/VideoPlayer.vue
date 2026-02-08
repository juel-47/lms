<script setup>
import { ref, onMounted, onBeforeUnmount, watch } from 'vue';
import videojs from 'video.js';
import 'video.js/dist/video-js.css';

const props = defineProps({
    source: {
        type: String,
        required: true
    },
    poster: {
        type: String,
        default: ''
    }
});

const videoElement = ref(null);
const player = ref(null);

onMounted(() => {
    if (videoElement.value) {
        player.value = videojs(videoElement.value, {
            controls: true,
            fluid: true,
            sources: [{
                src: props.source,
                type: 'video/mp4'
            }]
        });
    }
});

watch(() => props.source, (newSource) => {
    if (player.value) {
        player.value.src({
            src: newSource,
            type: 'video/mp4'
        });
    }
});

onBeforeUnmount(() => {
    if (player.value) {
        player.value.dispose();
    }
});
</script>

<template>
    <div class="video-container rounded-lg overflow-hidden">
        <video 
            ref="videoElement" 
            class="video-js vjs-big-play-centered vjs-theme-forest"
            :poster="poster"
        ></video>
    </div>
</template>

<style>
/* Custom overrides for video.js if needed */
.video-js .vjs-big-play-button {
    background-color: rgba(59, 130, 246, 0.8); /* Blue-500 */
    border-color: transparent;
    border-radius: 50%;
    width: 2em;
    height: 2em;
    line-height: 2em;
    margin-left: -1em;
    margin-top: -1em;
}
</style>
