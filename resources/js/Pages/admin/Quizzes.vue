<template>
    <AdminLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-900">Quizzes</h1>
                <button
                    @click="showCreateModal = true"
                    class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700"
                >
                    Create Quiz
                </button>
            </div>

            <div v-if="$page.props.flash?.success" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ $page.props.flash.success }}
            </div>

            <div class="grid gap-4">
                <div v-for="quiz in quizzes" :key="quiz.id" class="bg-white shadow rounded-lg p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-lg font-semibold">{{ quiz.title }}</h3>
                            <p class="text-sm text-gray-500">{{ quiz.duration }} minutes | {{ quiz.questions_count }} questions</p>
                            <span :class="quiz.is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'" class="inline-block px-2 py-1 rounded text-xs mt-2">
                                {{ quiz.is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                        <div class="flex gap-2">
                            <Link :href="`/admin/quizzes/${quiz.id}/edit`" class="text-indigo-600 hover:text-indigo-900">Manage Questions</Link>
                            <button @click="editQuiz(quiz)" class="text-indigo-600 hover:text-indigo-900">Edit</button>
                            <button @click="deleteQuiz(quiz.id)" class="text-red-600 hover:text-red-900">Delete</button>
                        </div>
                    </div>
                </div>
                <div v-if="quizzes.length === 0" class="bg-white shadow rounded-lg p-6 text-center text-gray-500">
                    No quizzes yet. Create your first quiz!
                </div>
            </div>
        </div>

        <!-- Create/Edit Modal -->
        <div v-if="showCreateModal || showEditModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-6 w-full max-w-md">
                <h2 class="text-xl font-bold mb-4">{{ showEditModal ? 'Edit' : 'Create' }} Quiz</h2>
                <form @submit.prevent="submitForm">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                        <input v-model="form.title" type="text" class="w-full border rounded px-3 py-2" required />
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Duration (minutes)</label>
                        <input v-model.number="form.duration" type="number" min="1" class="w-full border rounded px-3 py-2" required />
                    </div>
                    <div class="mb-4">
                        <label class="flex items-center">
                            <input v-model="form.is_active" type="checkbox" class="mr-2" />
                            <span class="text-sm font-medium text-gray-700">Active</span>
                        </label>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" @click="closeModal" class="px-4 py-2 border rounded hover:bg-gray-50">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                            {{ showEditModal ? 'Update' : 'Create' }}
                        </button>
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
    quizzes: Array,
});

const showCreateModal = ref(false);
const showEditModal = ref(false);
const editingQuiz = ref(null);

const form = useForm({
    title: '',
    duration: 10,
    is_active: true,
});

const editQuiz = (quiz) => {
    editingQuiz.value = quiz;
    form.title = quiz.title;
    form.duration = quiz.duration;
    form.is_active = quiz.is_active;
    showEditModal.value = true;
};

const deleteQuiz = (id) => {
    if (confirm('Are you sure you want to delete this quiz? All questions will be deleted.')) {
        form.delete(`/admin/quizzes/${id}`, {
            onSuccess: () => closeModal(),
        });
    }
};

const submitForm = () => {
    if (showEditModal.value) {
        form.put(`/admin/quizzes/${editingQuiz.value.id}`, {
            onSuccess: () => closeModal(),
        });
    } else {
        form.post('/admin/quizzes', {
            onSuccess: () => closeModal(),
        });
    }
};

const closeModal = () => {
    showCreateModal.value = false;
    showEditModal.value = false;
    editingQuiz.value = null;
    form.reset();
};
</script>
