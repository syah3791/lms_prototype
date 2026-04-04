<template>
    <AppLayout>
        <div class="max-w-4xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-6">Available Quizzes</h1>

            <div class="grid gap-4">
                <div v-for="quiz in quizzes" :key="quiz.id" class="bg-white shadow rounded-lg p-6">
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
                        <a :href="`/quiz/${quiz.id}`" class="text-indigo-600 hover:text-indigo-900">Start</a>
                        
                    </div>

                <div
                v-if="quizzes.length === 0"
                class="bg-white shadow rounded-lg p-6 text-center text-gray-500"
                >
                No quizzes available at the moment. Please check back later!
            </div>
        </div>
        </div>
        </div>
    </AppLayout>
</template>

<script setup>
import AppLayout from "../Layouts/AppLayout.vue";

defineProps({
    quizzes: Array,
});
</script>
