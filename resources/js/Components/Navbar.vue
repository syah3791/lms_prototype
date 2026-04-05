<template>
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex">
                    <div class="flex-shrink-0 flex items-center">
                        <h1 class="text-xl font-bold text-indigo-600">LMS</h1>
                    </div>
                    <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
                        <Link
                            href="/materials"
                            class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
                            :class="
                                isActive('/materials')
                                    ? 'border-indigo-500 text-gray-900'
                                    : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700'
                            "
                        >
                            Materials
                        </Link>
                        <Link
                            href="/quiz"
                            class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
                            :class="
                                isActive('/quiz')
                                    ? 'border-indigo-500 text-gray-900'
                                    : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700'
                            "
                        >
                            Quiz
                        </Link>
                        <div v-if="isAdmin" class="relative flex">
                            <button
                                @click="adminMenuOpen = !adminMenuOpen"
                                class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
                                :class="
                                    isAdminPage
                                        ? 'border-indigo-500 text-gray-900'
                                        : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700'
                                "
                            >
                                Admin
                                <svg
                                    class="ml-1 h-4 w-4"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M19 9l-7 7-7-7"
                                    />
                                </svg>
                            </button>
                            <div
                                v-if="adminMenuOpen"
                                class="absolute left-0 mt-12 w-48 bg-white rounded-md shadow-lg py-1 z-10"
                            >
                                <Link
                                    href="/admin/materials"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                                    >Materials</Link
                                >
                                <Link
                                    href="/admin/quizzes"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                                    >Quizzes</Link
                                >
                            </div>
                        </div>
                    </div>
                </div>
                <div
                    class="hidden sm:ml-6 sm:flex sm:items-center sm:space-x-4"
                >
                    <span class="text-sm text-gray-700">{{
                        $page.props.auth?.user?.name
                    }}</span>
                    <Link
                        href="/logout"
                        method="post"
                        as="button"
                        class="text-sm text-gray-500 hover:text-gray-700"
                    >
                        Logout
                    </Link>
                </div>
                <div class="flex items-center sm:hidden">
                    <button
                        @click="mobileMenuOpen = !mobileMenuOpen"
                        class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none"
                    >
                        <svg
                            class="h-6 w-6"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path
                                v-if="!mobileMenuOpen"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"
                            />
                            <path
                                v-else
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"
                            />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <div v-if="mobileMenuOpen" class="sm:hidden">
            <div class="pt-2 pb-3 space-y-1">
                <Link
                    href="/materials"
                    class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium"
                    :class="
                        isActive('/materials')
                            ? 'bg-indigo-50 border-indigo-500 text-indigo-700'
                            : 'border-transparent text-gray-500 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-700'
                    "
                >
                    Materials
                </Link>
                <Link
                    href="/quiz"
                    class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium"
                    :class="
                        isActive('/quiz')
                            ? 'bg-indigo-50 border-indigo-500 text-indigo-700'
                            : 'border-transparent text-gray-500 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-700'
                    "
                >
                    Quiz
                </Link>
                <Link
                    v-if="isAdmin"
                    href="/admin/materials"
                    class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium"
                    :class="
                        isAdminPage
                            ? 'bg-indigo-50 border-indigo-500 text-indigo-700'
                            : 'border-transparent text-gray-500 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-700'
                    "
                >
                    Admin
                </Link>
                <Link
                    href="/logout"
                    method="post"
                    as="button"
                    class="block w-full text-left pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium text-gray-500 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-700"
                >
                    Logout ({{ $page.props.auth?.user?.name }})
                </Link>
            </div>
        </div>
    </nav>
</template>

<script setup>
import { ref, computed } from "vue";
import { Link, usePage } from "@inertiajs/vue3";

const page = usePage();
const mobileMenuOpen = ref(false);
const adminMenuOpen = ref(false);

const isActive = (path) => {
    return page.url.startsWith(path);
};

const isAdmin = computed(() => {
    return page.props.auth?.user?.is_admin === true;
});

const isAdminPage = computed(() => {
    return page.url.startsWith("/admin");
});
</script>
