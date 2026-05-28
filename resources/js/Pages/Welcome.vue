<script setup>
import { Head } from '@inertiajs/vue3';

defineProps({
    message: String,
});
</script>

<template>
    <Head title="Welcome to MoodMate" />
    <div class="flex min-h-screen items-center justify-center bg-zinc-950 text-zinc-100 font-sans">
        <div class="max-w-md p-8 text-center bg-zinc-900 border border-zinc-800 rounded-2xl shadow-xl transition-transform hover:scale-105 duration-300">
            <h1 class="text-3xl font-bold tracking-tight text-white mb-2">MoodMate</h1>
            <p class="text-zinc-400 mb-6">{{ message }}</p>
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-emerald-500 to-teal-600 rounded-lg text-white font-medium shadow-md shadow-emerald-950/20 hover:brightness-110 transition cursor-pointer">
                Inertia + Vue is Active!
            </div>
        </div>
    </div>
</template>
