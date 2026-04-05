<template>
    <AdminLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-900">Quiz Results</h1>
            </div>

            <!-- Filter -->
            <div class="bg-white shadow rounded-lg p-4 mb-6">
                <form @submit.prevent="filterResults" class="flex gap-4 items-end">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Filter by Quiz</label>
                        <select v-model="filters.quiz_id" class="border rounded px-10 py-2">
                            <option value="">All Quizzes</option>
                            <option v-for="quiz in quizzes" :key="quiz.id" :value="quiz.id">
                                {{ quiz.title }}
                            </option>
                        </select>
                    </div>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                        Filter
                    </button>
                    <Link href="/admin/quizzes/results" class="px-4 py-2 border rounded hover:bg-gray-50">
                        Clear
                    </Link>
                </form>
            </div>

            <!-- Results Table -->
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quiz Title</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Score</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Duration</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="(result, index) in results" :key="index">
                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ index + 1 }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">{{ result.user_name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ result.quiz_title }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span :class="result.percentage >= 60 ? 'text-green-600' : 'text-red-600'" class="font-medium">
                                    {{ result.score }} ({{ result.percentage }}%)
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ result.duration }}</td>
                        </tr>
                    </tbody>
                </table>
                <div v-if="results.length === 0" class="p-6 text-center text-gray-500">
                    No quiz results found.
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import { ref, reactive } from 'vue';
import { Link } from '@inertiajs/vue3';
import AdminLayout from '../../Layouts/AdminLayout.vue';

const props = defineProps({
    results: Array,
    quizzes: Array,
    filters: Object,
});

const filters = reactive({
    quiz_id: props.filters.quiz_id || '',
});

const filterResults = () => {
    const url = filters.quiz_id 
        ? `/admin/quizzes/results?quiz_id=${filters.quiz_id}` 
        : '/admin/quizzes/results';
    window.location.href = url;
};
</script>
