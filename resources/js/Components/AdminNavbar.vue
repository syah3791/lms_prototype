<template>
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex">
                    <div class="flex-shrink-0 flex items-center">
                        <Link href="/admin/materials" class="text-xl font-bold text-indigo-600">LMS Admin</Link>
                    </div>
                    <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
                        <Link
                            href="/admin/materials"
                            class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
                            :class="isActive('/admin/materials') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700'"
                        >
                            Materials
                        </Link>
                        <Link
                            href="/admin/quizzes"
                            class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
                            :class="isActive('/admin/quizzes') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700'"
                        >
                            Quizzes
                        </Link>
                        <Link
                            href="/admin/quizzes/results"
                            class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
                            :class="isActive('/admin/quizzes/results') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700'"
                        >
                            Results
                        </Link>
                    </div>
                </div>
                <div class="hidden sm:ml-6 sm:flex sm:items-center sm:space-x-4">
                    <Link
                        href="/materials"
                        class="text-sm text-gray-500 hover:text-gray-700"
                    >
                        View Site
                    </Link>
                    <span class="text-sm text-gray-700">{{ $page.props.auth?.user?.name }}</span>
                    <Link
                        href="/logout"
                        method="post"
                        as="button"
                        class="text-sm text-gray-500 hover:text-gray-700"
                    >
                        Logout
                    </Link>
                </div>
            </div>
        </div>
    </nav>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();

const isActive = (path) => {
    return page.url.startsWith(path);
};
</script>
