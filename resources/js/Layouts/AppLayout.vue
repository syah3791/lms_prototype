<template>
    <div class="min-h-screen bg-gray-100">
        <Navbar v-if="$page.props.auth?.user" />
        <main>
            <slot />
        </main>
    </div>
</template>

<script setup>
import Navbar from '../Components/Navbar.vue';
</script>
