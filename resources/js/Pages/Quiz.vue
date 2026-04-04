<template>
    <AppLayout>
        <div class="max-w-3xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-900">{{ quiz.title }}</h1>
                <div class="bg-indigo-600 text-white px-4 py-2 rounded-lg font-mono text-lg">
                    {{ formattedTime }}
                </div>
            </div>

            <div v-if="!submitted" class="space-y-6">
                <QuestionCard
                    v-for="(question, index) in shuffledQuestions"
                    :key="question.id"
                    :question="question"
                    :index="index + 1"
                    :selected-option="selectedAnswers[question.id]"
                    @select-option="selectOption(question.id, $event)"
                />

                <div class="mt-6">
                    <button
                        @click="submitQuiz"
                        :disabled="!allAnswered || submitting"
                        class="w-full py-3 px-4 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 disabled:bg-gray-400 disabled:cursor-not-allowed transition"
                    >
                        <span v-if="submitting">Submitting...</span>
                        <span v-else-if="!allAnswered">Answer all questions to submit</span>
                        <span v-else>Submit Quiz</span>
                    </button>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AppLayout from '../Layouts/AppLayout.vue';
import QuestionCard from '../Components/QuestionCard.vue';

const props = defineProps({
    quiz: Object,
    questions: {
        type: Array,
        required: true,
    },
});

const timeRemaining = ref(props.quiz.duration * 60);
let timerInterval = null;

const shuffledQuestions = ref([]);
const selectedAnswers = ref({});
const questionOrder = ref([]);
const submitting = ref(false);
const submitted = ref(false);

const form = useForm({
    answers: [],
    time_taken: 0,
    question_order: [],
});

const allAnswered = computed(() => {
    return props.questions.every(q => selectedAnswers.value[q.id] !== undefined);
});

const formattedTime = computed(() => {
    const minutes = Math.floor(timeRemaining.value / 60);
    const seconds = timeRemaining.value % 60;
    return `${minutes}:${seconds.toString().padStart(2, '0')}`;
});

const shuffleArray = (array) => {
    const shuffled = [...array];
    for (let i = shuffled.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [shuffled[i], shuffled[j]] = [shuffled[j], shuffled[i]];
    }
    return shuffled;
};

const selectOption = (questionId, optionId) => {
    selectedAnswers.value[questionId] = optionId;
};

const submitQuiz = () => {
    if (!allAnswered.value) return;
    
    submitting.value = true;
    
    const answers = Object.entries(selectedAnswers.value).map(([questionId, optionId]) => ({
        question_id: parseInt(questionId),
        selected_option_id: optionId,
    }));

    form.answers = answers;
    form.time_taken = (props.quiz.duration * 60) - timeRemaining.value;
    form.question_order = questionOrder.value;

    form.post(`/quiz/${props.quiz.id}/submit`, {
        onFinish: () => {
            submitting.value = false;
            submitted.value = true;
        },
    });
};

const startTimer = () => {
    timerInterval = setInterval(() => {
        if (timeRemaining.value > 0) {
            timeRemaining.value--;
        } else {
            clearInterval(timerInterval);
            submitQuiz();
        }
    }, 1000);
};

onMounted(() => {
    shuffledQuestions.value = shuffleArray(props.questions);
    questionOrder.value = shuffledQuestions.value.map(q => q.id);
    startTimer();
});

onUnmounted(() => {
    if (timerInterval) {
        clearInterval(timerInterval);
    }
});
</script>
