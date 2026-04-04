<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-6">Learning Materials</h1>
            
            <div class="space-y-6">
                <div
                    v-for="material in materials"
                    :key="material.id"
                    class="bg-white overflow-hidden shadow rounded-lg"
                >
                    <div class="p-6">
                        <h2 class="text-xl font-semibold text-gray-900 mb-4">
                            {{ material.title }}
                        </h2>
                        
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
        </div>
    </AppLayout>
</template>

<script setup>
import AppLayout from '../Layouts/AppLayout.vue';

defineProps({
    materials: {
        type: Array,
        required: true,
    },
});

const embedUrl = (url) => {
    if (url.includes('embed')) {
        return url;
    }
    return url;
};
</script>
