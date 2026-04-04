<template>
    <AdminLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-900">Materials</h1>
                <button
                    @click="showCreateModal = true"
                    class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700"
                >
                    Add Material
                </button>
            </div>

            <div v-if="$page.props.flash?.success" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ $page.props.flash.success }}
            </div>

            <div class="bg-white shadow rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="material in materials" :key="material.id">
                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ material.order }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">{{ material.title }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span :class="material.type === 'embed' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800'" class="px-2 py-1 rounded text-xs">
                                    {{ material.type }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <button @click="editMaterial(material)" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</button>
                                <button @click="deleteMaterial(material.id)" class="text-red-600 hover:text-red-900">Delete</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div v-if="materials.length === 0" class="p-6 text-center text-gray-500">
                    No materials yet. Add your first material!
                </div>
            </div>
        </div>

        <!-- Create/Edit Modal -->
        <div v-if="showCreateModal || showEditModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-6 w-full max-w-md">
                <h2 class="text-xl font-bold mb-4">{{ showEditModal ? 'Edit' : 'Create' }} Material</h2>
                <form @submit.prevent="submitForm">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                        <input v-model="form.title" type="text" class="w-full border rounded px-3 py-2" required />
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                        <select v-model="form.type" class="w-full border rounded px-3 py-2" required>
                            <option value="embed">Google Slides Embed</option>
                            <option value="text">Text Content</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            {{ form.type === 'embed' ? 'Google Slides Link' : 'Content' }}
                        </label>
                        <textarea v-if="form.type === 'text'" v-model="form.content" rows="4" class="w-full border rounded px-3 py-2" required></textarea>
                        <input v-else v-model="form.content" type="url" class="w-full border rounded px-3 py-2" placeholder="https://docs.google.com/presentation/d/..." required />
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Order</label>
                        <input v-model.number="form.order" type="number" min="0" class="w-full border rounded px-3 py-2" />
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" @click="closeModal" class="px-4 py-2 border rounded hover:bg-gray-50">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import { ref, reactive } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AdminLayout from '../../Layouts/AdminLayout.vue';

const props = defineProps({
    materials: Array,
});

const showCreateModal = ref(false);
const showEditModal = ref(false);
const editingMaterial = ref(null);

const form = useForm({
    title: '',
    content: '',
    type: 'embed',
    order: 0,
});

const editMaterial = (material) => {
    editingMaterial.value = material;
    form.title = material.title;
    form.content = material.content;
    form.type = material.type;
    form.order = material.order;
    showEditModal.value = true;
};

const deleteMaterial = (id) => {
    if (confirm('Are you sure you want to delete this material?')) {
        form.delete(`/admin/materials/${id}`, {
            onSuccess: () => closeModal(),
        });
    }
};

const submitForm = () => {
    if (showEditModal.value) {
        form.put(`/admin/materials/${editingMaterial.value.id}`, {
            onSuccess: () => closeModal(),
        });
    } else {
        form.post('/admin/materials', {
            onSuccess: () => closeModal(),
        });
    }
};

const closeModal = () => {
    showCreateModal.value = false;
    showEditModal.value = false;
    editingMaterial.value = null;
    form.reset();
};
</script>
