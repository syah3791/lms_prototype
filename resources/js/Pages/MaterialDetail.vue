<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <div class="mb-6">
                <Link 
                    href="/materials" 
                    class="text-indigo-600 hover:text-indigo-900 flex items-center gap-1"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Back to Materials
                </Link>
            </div>

            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <span 
                            :class="material.type === 'embed' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800'"
                            class="px-2 py-1 rounded text-xs"
                        >
                            {{ material.type === 'embed' ? 'Google Slides' : 'Text Content' }}
                        </span>
                        <span class="text-sm text-gray-500">Order: {{ material.order }}</span>
                    </div>
                    
                    <h1 class="text-2xl font-bold text-gray-900 mb-6">
                        {{ material.title }}
                    </h1>
                    
                    <div v-if="material.type === 'embed'" class="aspect-video">
                        <iframe
                            :src="embedUrl(material.content)"
                            class="w-full h-full rounded"
                            frameborder="0"
                            allowfullscreen
                        ></iframe>
                    </div>
                    
                    <div v-else-if="material.type === 'text'" class="prose max-w-none">
                        <p class="text-gray-700 whitespace-pre-wrap">{{ material.content }}</p>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import AppLayout from '../Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';

defineProps({
    material: {
        type: Object,
        required: true,
    },
});

const embedUrl = (url) => {
    if (url.includes('embed')) {
        return url;
    }
    // Convert Google Slides edit URL to embed URL
    if (url.includes('docs.google.com/presentation/d/')) {
        const match = url.match(/d\/([a-zA-Z0-9_-]+)/);
        if (match) {
            return `https://docs.google.com/presentation/d/${match[1]}/embed`;
        }
    }
    return url;
};
</script>
