<template>
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">
            {{ index }}. {{ question.question_text }}
        </h3>
        
        <div class="space-y-3">
            <label
                v-for="option in question.options"
                :key="option.id"
                class="flex items-center p-3 rounded-lg border cursor-pointer transition"
                :class="selectedOption === option.id 
                    ? 'border-indigo-500 bg-indigo-50' 
                    : 'border-gray-200 hover:border-gray-300 hover:bg-gray-50'"
            >
                <input
                    type="radio"
                    :name="`question-${question.id}`"
                    :value="option.id"
                    :checked="selectedOption === option.id"
                    @change="$emit('select-option', option.id)"
                    class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500"
                />
                <span class="ml-3 text-gray-700">{{ option.option_text }}</span>
            </label>
        </div>
    </div>
</template>

<script setup>
defineProps({
    question: {
        type: Object,
        required: true,
    },
    index: {
        type: Number,
        required: true,
    },
    selectedOption: {
        type: Number,
        default: null,
    },
});

defineEmits(['select-option']);
</script>
