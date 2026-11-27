<script setup lang="ts">
import { RouterLink } from 'vue-router'
import {ref, onMounted, onUnmounted} from 'vue'

const isScrolled = ref(false)
const handleScroll = () => {
    isScrolled.value = window.scrollY > 10
}
onMounted(() => {
    window.addEventListener('scroll', handleScroll)
})
onUnmounted(() =>{
    window.removeEventListener('scroll', handleScroll)
})

const goTo = (id: string) => {
    const el = document.getElementById(id)
    if (el) {
        el.scrollIntoView({behavior: 'smooth'})
    }
}

</script>

<template>
    <nav
    :class="[
        'w-full fixed top-0 left-0 z-50 transition-all duration-100', 
        isScrolled
        ? ' backdrop-blur-md'
        : 'bg-transparent'
    ]">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
            <!-- LOGO -->
            <RouterLink to="/" class="text-lg font-semibold text-black">
                PromptLab
            </RouterLink>

            <!-- MENU -->
            <div class="hidden md:flex items-center gap-8 text-gray-600">
                <span class="hover:text-black transition cursor-pointer" @click="goTo('hero')">
                Home
                </span>

                <span class="hover:text-black transition cursor-pointer" @click="goTo('features')">
                Features
                </span>

                <span class="hover:text-black transition cursor-pointer" @click="goTo('how-it-works')">
                How It Works
                </span>
            </div>

            <!-- AUTH -->
            <div class="flex items-center gap-3">
                <RouterLink
                to="/login"
                class="px-4 py-2 rounded-full border text-sm hover:bg-black hover:text-white transition"
                >
                Log in
                </RouterLink>

                <RouterLink
                to="/register"
                class="px-4 py-2 rounded-full bg-primary text-white text-sm hover:bg-primary-dark transition"
                >
                Sign up
                </RouterLink>
            </div>
        </div>
    </nav>
</template>