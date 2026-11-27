<script setup lang="ts">
import { RouterLink } from 'vue-router';
</script>

<template>
    <section class=" relative w-full min-h-screen flex items-center justify-center overflow-hidden" id="hero">
        <!-- background gradient -->
        <div class="absolute inset-0 bg-linear-to-br from-primary-light via-white to-orange-100"></div>
        <!-- soft glow effect -->
        <div class="absolute -top-25 left-1/2 -translate-x-1/2 w-2000 h-2000 bg-primary opacity-20 blur-[150px] rounded-full"></div>

        <div class="relative z-10 max-w-4xl text-center px-6">
            <h1 class="text-4xl md:text-6xl font-semibold text-gray-900 leading-tight">
                Unlock the Power of <br/>
                AI Prompts
            </h1>
            <p class="mt-6 text-lg text-gray-600 max-w-2xl mx-auto">
                Discover, organize, and reuse powerful prompts to boost your productivity,
                creativity, and workflow — all in one place.
            </p>

             <!-- CTA -->
            <div class="mt-8 flex justify-center gap-4">
                <RouterLink to="/register" class="px-6 py-3 rounded-full bg-black text-white text-sm hover:opacity-90 transition hover:bg-primary">
                Get Started
                </RouterLink>
            </div>
        </div>
    </section>
</template>
