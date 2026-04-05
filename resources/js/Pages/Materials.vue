<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-6">Learning Materials</h1>
            
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                <Link
                    v-for="material in materials"
                    :key="material.id"
                    :href="`/materials/${material.id}`"
                    class="bg-white overflow-hidden shadow rounded-lg hover:shadow-md transition cursor-pointer"
                >
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-2">
                            <span 
                                :class="material.type === 'embed' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800'"
                                class="px-2 py-1 rounded text-xs"
                            >
                                {{ material.type === 'embed' ? 'Slides' : 'Text' }}
                            </span>
                            <span class="text-xs text-gray-500">Order: {{ material.order }}</span>
                        </div>
                        <h2 class="text-lg font-semibold text-gray-900">
                            {{ material.title }}
                        </h2>
                        <p class="text-sm text-gray-500 mt-2">
                            {{ material.type === 'embed' ? 'View presentation' : 'Read content' }}
                        </p>
                    </div>
                </Link>
            </div>

            <div v-if="materials.length === 0" class="bg-white shadow rounded-lg p-6 text-center text-gray-500">
                No materials available at the moment.
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import AppLayout from '../Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';

defineProps({
    materials: {
        type: Array,
        required: true,
    },
});
</script>
