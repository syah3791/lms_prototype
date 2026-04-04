<template>
    <div class="min-h-screen bg-gray-100">
        <AdminNavbar />
        <main class="py-6">
            <slot />
        </main>
    </div>
</template>

<script setup>
import AdminNavbar from '../Components/AdminNavbar.vue';
</script>
