<template>
    <AppLayout>
        <div class="max-w-3xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
                <h1 class="text-3xl font-bold text-gray-900 text-center mb-2">{{ quiz?.title || 'Quiz' }} - Results</h1>
                
                <div class="grid grid-cols-2 gap-4 text-center mb-6">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="text-4xl font-bold text-indigo-600">{{ attempt.score }}/{{ attempt.total }}</div>
                        <div class="text-sm text-gray-600">Score</div>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="text-4xl font-bold text-indigo-600">{{ attempt.percentage }}%</div>
                        <div class="text-sm text-gray-600">Percentage</div>
                    </div>
                </div>

                <div class="text-center mb-6">
                    <div class="text-lg text-gray-700">Time Taken: {{ formattedTime }}</div>
                    <div class="text-2xl font-bold mt-2" :class="passStatus ? 'text-green-600' : 'text-red-600'">
                        {{ passStatus ? 'PASSED' : 'FAILED' }}
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Answer Breakdown</h2>
                
                <div class="space-y-4">
                    <div
                        v-for="answer in attempt.answers"
                        :key="answer.id"
                        class="border rounded-lg p-4"
                        :class="answer.is_correct ? 'border-green-300 bg-green-50' : 'border-red-300 bg-red-50'"
                    >
                        <div class="flex items-start">
                            <div class="flex-shrink-0 h-6 w-6 rounded-full flex items-center justify-center mr-3"
                                :class="answer.is_correct ? 'bg-green-500' : 'bg-red-500'"
                            >
                                <svg v-if="answer.is_correct" class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <svg v-else class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="font-medium text-gray-900 mb-2">{{ answer.question_text }}</p>
                                <p class="text-sm" :class="answer.is_correct ? 'text-green-700' : 'text-red-700'">
                                    <span class="font-medium">Your answer:</span> {{ answer.selected_option_text || 'Not answered' }}
                                </p>
                                <p v-if="!answer.is_correct" class="text-sm text-green-700">
                                    <span class="font-medium">Correct answer:</span> {{ answer.correct_option_text }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex gap-4">
                <Link
                    href="/quiz"
                    class="flex-1 py-3 px-4 bg-indigo-600 text-white text-center font-semibold rounded-lg hover:bg-indigo-700 transition"
                >
                    Retry Quiz
                </Link>
                <Link
                    href="/materials"
                    class="flex-1 py-3 px-4 bg-gray-600 text-white text-center font-semibold rounded-lg hover:bg-gray-700 transition"
                >
                    Back to Materials
                </Link>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { computed } from 'vue';
import AppLayout from '../Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    quiz: Object,
    attempt: {
        type: Object,
        required: true,
    },
});

const formattedTime = computed(() => {
    const minutes = Math.floor(props.attempt.time_taken / 60);
    const seconds = props.attempt.time_taken % 60;
    return `${minutes}:${seconds.toString().padStart(2, '0')}`;
});

const passStatus = computed(() => {
    return props.attempt.percentage >= 60;
});
</script>
