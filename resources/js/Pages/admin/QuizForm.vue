<template>
    <AdminLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center mb-6">
                <Link href="/admin/quizzes" class="text-gray-500 hover:text-gray-700 mr-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </Link>
                <h1 class="text-3xl font-bold text-gray-900">{{ quiz.title }}</h1>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Quiz Info -->
                <div class="lg:col-span-1">
                    <div class="bg-white shadow rounded-lg p-6">
                        <h2 class="text-lg font-semibold mb-4">Quiz Settings</h2>
                        <form @submit.prevent="updateQuiz">
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                                <input v-model="quizForm.title" type="text" class="w-full border rounded px-3 py-2" required />
                            </div>
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Duration (minutes)</label>
                                <input v-model.number="quizForm.duration" type="number" min="1" class="w-full border rounded px-3 py-2" required />
                            </div>
                            <div class="mb-4">
                                <label class="flex items-center">
                                    <input v-model="quizForm.is_active" type="checkbox" class="mr-2" />
                                    <span class="text-sm font-medium text-gray-700">Active</span>
                                </label>
                            </div>
                            <button type="submit" class="w-full px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                                Update Quiz
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Questions -->
                <div class="lg:col-span-2">
                    <div class="bg-white shadow rounded-lg p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h2 class="text-lg font-semibold">Questions ({{ quiz.questions?.length || 0 }})</h2>
                            <button
                                @click="showAddQuestion = true"
                                class="bg-indigo-600 text-white px-3 py-1 rounded hover:bg-indigo-700 text-sm"
                            >
                                Add Question
                            </button>
                        </div>

                        <div class="space-y-4">
                            <div v-for="(question, qIndex) in quiz.questions" :key="question.id" class="border rounded-lg p-4">
                                <div class="flex justify-between items-start mb-3">
                                    <div class="font-medium">Q{{ qIndex + 1 }}: {{ question.question_text }}</div>
                                    <button @click="deleteQuestion(question.id)" class="text-red-600 hover:text-red-900 text-sm">Delete</button>
                                </div>
                                <div class="space-y-2 ml-4">
                                    <div v-for="option in question.options" :key="option.id" class="flex items-center text-sm">
                                        <span :class="option.is_correct ? 'text-green-600 font-medium' : 'text-gray-600'">
                                            {{ option.option_text }}
                                        </span>
                                        <span v-if="option.is_correct" class="ml-2 text-xs bg-green-100 text-green-800 px-2 py-0.5 rounded">Correct</span>
                                    </div>
                                </div>
                            </div>
                            <div v-if="!quiz.questions?.length" class="text-center text-gray-500 py-4">
                                No questions yet. Add your first question!
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add Question Modal -->
        <div v-if="showAddQuestion" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-6 w-full max-w-lg max-h-[90vh] overflow-y-auto">
                <h2 class="text-xl font-bold mb-4">Add Question</h2>
                <form @submit.prevent="addQuestion">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Question Text</label>
                        <textarea v-model="questionForm.question_text" rows="2" class="w-full border rounded px-3 py-2" required></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Options (check the correct answer)</label>
                        <div v-for="(option, index) in questionForm.options" :key="index" class="flex items-center gap-2 mb-2">
                            <input 
                                type="radio" 
                                :name="'correct_' + index"
                                :checked="questionForm.correct_index === index"
                                @change="questionForm.correct_index = index"
                                class="w-4 h-4 text-green-600" 
                            />
                            <input v-model="option.option_text" type="text" class="flex-1 border rounded px-3 py-1 text-sm" placeholder="Option text" required />
                            <button type="button" @click="removeOption(index)" v-if="questionForm.options.length > 2" class="text-red-600">×</button>
                        </div>
                        <button type="button" @click="addOption" class="text-sm text-indigo-600 hover:text-indigo-900">+ Add Option</button>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" @click="showAddQuestion = false" class="px-4 py-2 border rounded hover:bg-gray-50">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Add Question</button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import { ref, reactive } from 'vue';
import { useForm, Link } from '@inertiajs/vue3';
import AdminLayout from '../../Layouts/AdminLayout.vue';

const props = defineProps({
    quiz: Object,
});

const quizForm = useForm({
    title: props.quiz.title,
    duration: props.quiz.duration,
    is_active: props.quiz.is_active,
});

const showAddQuestion = ref(false);
const questionForm = reactive({
    question_text: '',
    options: [
        { option_text: '', is_correct: false },
        { option_text: '', is_correct: false },
        { option_text: '', is_correct: false },
        { option_text: '', is_correct: false },
    ],
    correct_index: 0,
});

const updateQuiz = () => {
    quizForm.put(`/admin/quizzes/${props.quiz.id}`);
};

const addOption = () => {
    questionForm.options.push({ option_text: '', is_correct: false });
};

const removeOption = (index) => {
    if (questionForm.options.length > 2) {
        questionForm.options.splice(index, 1);
        if (questionForm.correct_index >= questionForm.options.length) {
            questionForm.correct_index = questionForm.options.length - 1;
        }
    }
};

const addQuestion = () => {
    const options = questionForm.options.map((opt, idx) => ({
        option_text: opt.option_text,
        is_correct: idx === questionForm.correct_index,
    }));

    useForm({
        question_text: questionForm.question_text,
        options: options,
    }).post(`/admin/quizzes/${props.quiz.id}/questions`, {
        onSuccess: () => {
            showAddQuestion.value = false;
            questionForm.question_text = '';
            questionForm.options = [
                { option_text: '', is_correct: false },
                { option_text: '', is_correct: false },
                { option_text: '', is_correct: false },
                { option_text: '', is_correct: false },
            ];
            questionForm.correct_index = 0;
        },
    });
};

const deleteQuestion = (id) => {
    if (confirm('Delete this question?')) {
        useForm({}).delete(`/admin/questions/${id}`);
    }
};
</script>
