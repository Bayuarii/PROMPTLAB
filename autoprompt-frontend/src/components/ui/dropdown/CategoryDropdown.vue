<script setup lang="ts">
import { useRouter, useRoute } from 'vue-router'
import { categories } from '@/constants/categories'

const router = useRouter()
const route = useRoute()

const goToCategory = (category: string) => {
    router.push(`/app/prompts?category=${category}`)
}
</script>

<template>
    <div class="absolute top-12 left-0 w-48 bg-[#3b0d07] border border-white/10 rounded-2xl shadow-2xl p-2 z-50 origin-top-left transition-all">
        
        <div
            v-for="category in categories"
            :key="category"
            @click="goToCategory(category)"
            :class="[
                'px-4 py-2.5 rounded-xl text-sm cursor-pointer transition-all duration-300',
                route.query.category === category 
                    ? 'bg-white/20 text-white font-semibold shadow-sm translate-x-1' 
                    : 'text-white/70 hover:bg-white/10 hover:text-white hover:translate-x-1'
            ]"
        >
            {{ category }}
        </div>

    </div>
</template>