<script setup lang="ts">
import { onMounted } from 'vue';
import { usePromptStore } from '@/stores/prompt';
import PromptCard from '@/components/prompt/PromptCard.vue';
import {computed} from 'vue'
import {ArrowLeftIcon} from '@heroicons/vue/24/outline'
import { useRoute, useRouter } from 'vue-router';
import { watch } from 'vue';
import { isAwaitKeyword } from 'typescript';

const promptStore = usePromptStore()
const router = useRouter()

const sortedPrompts = computed(() => {
    return [...promptStore.prompts].sort((a, b) => {
        return Number(b.is_favorite) - Number(a.is_favorite)
    })
})

const route = useRoute()

const isSearching = computed(() => {
    return promptStore.prompts.length > 0
        && window.location.search !== ''
})

const hasCategoryFilter = computed(() => {
    return !!route.query.category
})

const resetSearch = async () => {
    promptStore.isSearching = false
    await router.push('/app/prompts')
    await promptStore.fetchPrompts()
}

// onMounted(() => {
//     promptStore.fetchPrompts()
// })

const hasSearchFilter = computed(() => {
    return !!route.query.search
})

watch(
    () => [route.query.category, route.query.search],
    async ([category, search]) => {
        await promptStore.fetchPrompts((search as string) || '', (category as string) || '', 1)
    },{immediate: true}
)

const changePage = async (page: number) => {
    if (page < 1 || page > promptStore.pagination.last_page) return;
    window.scrollTo({ top: 0, behavior: 'smooth' });
    
    // ambil parameter search dari url jika ada
    const urlParams = new URLSearchParams(window.location.search);
    const search = urlParams.get('search') || '';
    
    await promptStore.fetchPrompts(search, route.query.category as string || '', page);
}
</script>

<template>
    <div class="min-h-screen px-8 py-8">
        <!-- HEADER -->
        <div class="mb-8"> 
            <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight mb-2">
                List Prompt
            </h1>
            
            <p class="text-base font-medium text-gray-500">
                Kelola dan gunakan prompt kamu dengan cepat
            </p>
        </div>

        <div v-if="promptStore.isSearching || hasCategoryFilter || hasSearchFilter" class="mb-6">
            <button @click="resetSearch" class="flex items-center gap-2 text-gray-500 hover:text-black transition cursor-pointer">
                <ArrowLeftIcon class="w-5 h-5" />
                <span> Kembali ke semua prompt</span>
            </button>
        </div>

        <!-- LOADING -->
        <div v-if="promptStore.loading" class="text-gray-500">
            Loading...
        </div>

        <!-- PROMPT GRID -->
        <div v-else-if="sortedPrompts.length > 0">
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4 gap-6">
                <PromptCard
                    v-for="prompt in sortedPrompts"
                    :key="prompt.id"
                    :prompt="prompt"
                    @delete="promptStore.deletePrompt"
                />
            </div>

            <!-- PAGINATION CONTROLS -->
            <div class="flex justify-center items-center gap-4 mt-12 mb-4" v-if="promptStore.pagination.last_page > 1">
                <button 
                    @click="changePage(promptStore.pagination.current_page - 1)"
                    :disabled="promptStore.pagination.current_page === 1"
                    class="px-4 py-2 bg-white border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition cursor-pointer"
                >
                    Sebelumnya
                </button>
                <span class="text-sm text-gray-600 font-medium">
                    Halaman {{ promptStore.pagination.current_page }} dari {{ promptStore.pagination.last_page }}
                </span>
                <button 
                    @click="changePage(promptStore.pagination.current_page + 1)"
                    :disabled="promptStore.pagination.current_page === promptStore.pagination.last_page"
                    class="px-4 py-2 bg-white border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition cursor-pointer"
                >
                    Selanjutnya
                </button>
            </div>
        </div>

        <!-- empty -->
        <div v-else="!promptStore.loading && sortedPrompts.length === 0" class="flex flex-col items-center justify-center py-28 text-center">
            <h2 class="text-2xl font-semibold text-gray-900">
                Belum ada prompt
            </h2>
            <p class="text-gray-500 mt-2 max-w-md">
                Mulai buat prompt pertamamu atau pilih kategori untuk menemukan prompt yang kamu butuhkan.
            </p>
        </div>
        
    </div>
</template>

