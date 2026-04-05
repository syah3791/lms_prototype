<template>
    <AppLayout>
        <div class="max-w-4xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-6">Quizzes</h1>

            <div class="grid gap-4">
                <Link
                    v-for="quiz in quizzes"
                    :key="quiz.id"
                    :href="`/quiz/${quiz.id}`"
                    class="bg-white shadow rounded-lg p-6 hover:shadow-md transition"
                >
                    <div class="flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">
                                {{ quiz.title }}
                            </h3>
                            <p class="text-sm text-gray-500">
                                {{ quiz.duration }} minutes |
                                {{ quiz.questions_count }} questions
                            </p>
                        </div>
                        <div class="text-indigo-600">
                            <svg
                                class="w-6 h-6"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M9 5l7 7-7 7"
                                />
                            </svg>
                        </div>
                    </div>
                </Link>

                <div
                    v-if="quizzes.length === 0"
                    class="bg-white shadow rounded-lg p-6 text-center text-gray-500"
                >
                    No quizzes available at the moment. Please check back later!
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import AppLayout from "../Layouts/AppLayout.vue";
import { Link } from '@inertiajs/vue3';

defineProps({
    quizzes: Array,
});
</script>
