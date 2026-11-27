<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'

import { useAuthStore } from '@/stores/auth'
import { usePromptStore } from '@/stores/prompt'

import {
    ArrowUpRightIcon,
    PlusIcon,
    DocumentTextIcon,
    FolderIcon,
    HashtagIcon,
    XMarkIcon
} from '@heroicons/vue/24/outline'

const auth = useAuthStore()
const promptStore = usePromptStore()
const router = useRouter()

// =========================
// FETCH DATA
// =========================
onMounted(async () => {
    if (!auth.user) {
        await auth.fetchUser()
    }
    await promptStore.fetchPrompts('', '', 1)
})

// =========================
// STATS
// =========================
const totalPrompts = computed(() => {
    return promptStore.pagination.total
        || promptStore.prompts.length
})

const favoritedCount = computed(() => {
    return promptStore.prompts.filter(
        prompt => prompt.is_favorite
    ).length
})

const categoriesList = computed(() => {
    const categories = new Set(
        promptStore.prompts.map(
            prompt => prompt.kategori
        )
    )
    return Array.from(categories)
})
const categoriesCount = computed(() => categoriesList.value.length)

const tagsList = computed(() => {
    const tags = new Set<string>()
    promptStore.prompts.forEach(prompt => {
        if (Array.isArray(prompt.tags)) {
            prompt.tags.forEach((tag: string) => {
                tags.add(tag)
            })
        }
    })
    return Array.from(tags)
})
const uniqueTagsCount = computed(() => tagsList.value.length)

const recentPrompts = computed(() => {
    return promptStore.prompts.slice(0, 4)
})

const mostUsedPrompts = computed(() => {
    return [...promptStore.prompts]
        .sort((a, b) => (b.usage_count || 0) - (a.usage_count || 0))
        .slice(0, 4)
})

const favoritePercentage = computed(() => {
    if (totalPrompts.value === 0) {
        return 0
    }
    return Math.round(
        (favoritedCount.value / totalPrompts.value) * 100
    )
})

// =========================
// CATEGORY DISTRIBUTION
// =========================
const chartData = computed(() => {
    const counts: Record<string, number> = {}
    promptStore.prompts.forEach(p => {
        if (!p.kategori) return
        counts[p.kategori] = (counts[p.kategori] || 0) + 1
    })

    const sorted = Object.entries(counts)
        .sort((a, b) => b[1] - a[1])
        .slice(0, 7) // max 7 categories for the chart
    
    const max = sorted.length ? Math.max(...sorted.map(s => s[1])) : 1
    const colors = ['bg-orange-600', 'bg-orange-500', 'bg-orange-400', 'bg-orange-300', 'bg-orange-200']
    
    return sorted.map(([kategori, count], i) => ({
        label: kategori,
        fullKategori: kategori,
        height: Math.max((count / max) * 100, 15), 
        value: count,
        color: colors[i % colors.length]
    }))
})

// =========================
// MODALS
// =========================
const showCategoriesModal = ref(false)
const showTagsModal = ref(false)

// =========================
// ICON COLORS
// =========================
const iconColors = [
    'text-blue-500 bg-blue-50',
    'text-green-500 bg-green-50',
    'text-yellow-500 bg-yellow-50',
    'text-purple-500 bg-purple-50'
]

// Routing with search
const navigateToSearch = (title: string) => {
    router.push({ path: '/app/prompts', query: { search: title } })
}
</script>

<template>
<div class="min-h-screen bg-[#F6F7FB] p-6 lg:p-10 relative">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-end mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                Dashboard
            </h1>
            <p class="text-gray-500 leading-relaxed">
                Kelola dan gunakan prompt AI kamu dengan lebih cepat.
                <br class="hidden md:block">
                Selamat datang kembali,
                <span class="font-semibold text-gray-700">
                    {{ auth.user?.name || 'User' }}
                </span>
            </p>
        </div>
        <button
            @click="router.push('/app/create')"
            class="bg-primary hover:bg-primary-dark text-white px-6 py-3 rounded-2xl font-medium flex items-center gap-2 transition shadow-lg"
        >
            <PlusIcon class="w-5 h-5" />
            Buat Prompt
        </button>
    </div>

    <!-- STATS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">

        <!-- TOTAL PROMPTS -->
        <div class="bg-linear-to-br from-primary to-accent rounded-3xl p-6 text-white shadow-xl relative overflow-hidden">
            <div class="flex justify-between items-start">
                <span class="font-medium text-white/90">Total Prompts</span>
                <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center">
                    <ArrowUpRightIcon class="w-4 h-4" />
                </div>
            </div>
            <div class="mt-8">
                <h2 class="text-5xl font-bold mb-2">{{ totalPrompts }}</h2>
                <p class="text-xs text-white/80">Semua prompt yang tersimpan</p>
            </div>
        </div>

        <!-- FAVORITE -->
        <div 
            @click="router.push('/app/prompts?filter=favorite')"
            class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm cursor-pointer hover:shadow-md hover:border-orange-200 transition group"
        >
            <div class="flex justify-between items-start">
                <span class="font-medium text-gray-500 group-hover:text-orange-500 transition">Prompt Favorit</span>
                <div class="w-8 h-8 rounded-full border border-gray-200 flex items-center justify-center group-hover:bg-orange-50 group-hover:border-orange-200 transition">
                    <ArrowUpRightIcon class="w-4 h-4 text-gray-500 group-hover:text-orange-500" />
                </div>
            </div>
            <div class="mt-8">
                <h2 class="text-5xl font-bold text-gray-900 mb-2">{{ favoritedCount }}</h2>
                <p class="text-xs text-gray-400">Klik untuk melihat favorit</p>
            </div>
        </div>

        <!-- CATEGORY -->
        <div 
            @click="showCategoriesModal = true"
            class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm cursor-pointer hover:shadow-md hover:border-orange-200 transition group"
        >
            <div class="flex justify-between items-start">
                <span class="font-medium text-gray-500 group-hover:text-orange-500 transition">Total Kategori</span>
                <div class="w-8 h-8 rounded-full border border-gray-200 flex items-center justify-center group-hover:bg-orange-50 group-hover:border-orange-200 transition">
                    <FolderIcon class="w-4 h-4 text-gray-500 group-hover:text-orange-500" />
                </div>
            </div>
            <div class="mt-8">
                <h2 class="text-5xl font-bold text-gray-900 mb-2">{{ categoriesCount }}</h2>
                <p class="text-xs text-gray-400">Klik untuk melihat daftar</p>
            </div>
        </div>

        <!-- TAGS -->
        <div 
            @click="showTagsModal = true"
            class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm cursor-pointer hover:shadow-md hover:border-orange-200 transition group"
        >
            <div class="flex justify-between items-start">
                <span class="font-medium text-gray-500 group-hover:text-orange-500 transition">Total Tags</span>
                <div class="w-8 h-8 rounded-full border border-gray-200 flex items-center justify-center group-hover:bg-orange-50 group-hover:border-orange-200 transition">
                    <HashtagIcon class="w-4 h-4 text-gray-500 group-hover:text-orange-500" />
                </div>
            </div>
            <div class="mt-8">
                <h2 class="text-5xl font-bold text-gray-900 mb-2">{{ uniqueTagsCount }}</h2>
                <p class="text-xs text-gray-400">Klik untuk melihat daftar</p>
            </div>
        </div>

    </div>

    <!-- MIDDLE SECTION -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-8">

        <!-- ANALYTICS -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 xl:col-span-2 flex flex-col">
            <div class="flex justify-between items-center mb-8">
                <h3 class="font-semibold text-gray-900 text-lg">Distribusi Kategori</h3>
                <span class="text-xs bg-orange-100 text-orange-600 px-2 py-1 rounded font-medium">Berdasarkan Total Prompt</span>
            </div>

            <div v-if="chartData.length > 0" class="flex items-end justify-around flex-1 min-h-56 gap-4 pt-4 pb-2">
                <div
                    v-for="bar in chartData"
                    :key="bar.fullKategori"
                    class="flex flex-col items-center gap-2 w-full h-full justify-end group"
                >
                    <!-- Number statically placed above the bar -->
                    <span class="text-xs font-bold text-gray-600 mb-1">{{ bar.value }}</span>
                    <div class="w-full max-w-12.5 rounded-full bg-gray-100 flex-1 flex items-end overflow-hidden" :title="bar.fullKategori">
                        <div
                            :class="['w-full rounded-full transition-all duration-700 group-hover:brightness-110', bar.color]"
                            :style="{ height: bar.height + '%' }"
                        >
                        </div>
                    </div>
                    <span class="text-xs text-gray-400 font-medium wrap-break-words whitespace-normal leading-tight text-center mt-2 px-1 max-w-17.5 w-full h-8 flex items-start justify-center" :title="bar.fullKategori">{{ bar.label }}</span>
                </div>
            </div>
            <div v-else class="flex h-48 items-center justify-center text-gray-400 text-sm">
                Belum ada data kategori untuk ditampilkan.
            </div>
        </div>

        <!-- RECENT PROMPTS -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 flex flex-col">
            <div class="flex justify-between items-center mb-6">
                <h3 class="font-semibold text-gray-900 text-lg">Prompt Terbaru</h3>
                <button
                    @click="router.push('/app/prompts')"
                    class="text-sm border border-gray-200 px-3 py-1.5 rounded-full hover:bg-gray-50 transition"
                >
                    Lihat Semua
                </button>
            </div>

            <div v-if="recentPrompts.length > 0" class="space-y-4 grow">
                <div
                    v-for="(prompt, index) in recentPrompts"
                    :key="prompt.id"
                    @click="navigateToSearch(prompt.title)"
                    class="flex items-center justify-between p-3 rounded-2xl hover:bg-gray-50 transition cursor-pointer"
                >
                    <div class="flex items-center gap-4 overflow-hidden">
                        <div :class="['w-12 h-12 rounded-xl flex items-center justify-center shrink-0', iconColors[index % iconColors.length]]">
                            <DocumentTextIcon class="w-6 h-6" />
                        </div>
                        <div class="overflow-hidden">
                            <h4 class="font-semibold text-gray-900 truncate">{{ prompt.title }}</h4>
                            <p class="text-sm text-gray-400 truncate">{{ prompt.kategori }}</p>
                        </div>
                    </div>
                    <ArrowUpRightIcon class="w-4 h-4 text-gray-300 shrink-0" />
                </div>
            </div>

            <div v-else class="text-center py-10 text-gray-400 grow flex items-center justify-center">
                Belum ada prompt.
            </div>
        </div>

    </div>

    <!-- BOTTOM SECTION -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

        <!-- FAVORITE RATIO -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 flex flex-col items-center justify-center">
            <h3 class="font-semibold text-gray-900 text-lg mb-8 w-full text-left">Rasio Prompt Favorit</h3>
            <div class="relative w-44 h-44 flex items-center justify-center mb-4">
                <div
                    class="w-full h-full rounded-full transition-all duration-1000"
                    :style="`background: conic-gradient(#f97316 ${favoritePercentage}%, #f3f4f6 ${favoritePercentage}% 100%);`"
                />
                <div class="absolute w-32 h-32 bg-white rounded-full flex flex-col items-center justify-center">
                    <span class="text-4xl font-bold text-gray-900">{{ favoritePercentage }}%</span>
                    <span class="text-sm text-gray-400">Favorit</span>
                </div>
            </div>
        </div>

        <!-- MOST USED PROMPTS -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 flex flex-col xl:col-span-2">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="font-semibold text-gray-900 text-lg">Sering Digunakan</h3>
                    <p class="text-xs text-gray-400 mt-1">Berdasarkan prompt yang paling sering Anda salin ke AI</p>
                </div>
            </div>

            <div v-if="mostUsedPrompts.length > 0 && (mostUsedPrompts[0]?.usage_count || 0) > 0" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div
                    v-for="(prompt, index) in mostUsedPrompts"
                    :key="'used-'+prompt.id"
                    @click="navigateToSearch(prompt.title)"
                    class="flex items-center justify-between p-4 border border-gray-100 rounded-2xl hover:border-orange-200 hover:shadow-sm transition cursor-pointer"
                >
                    <div class="flex items-center gap-3 overflow-hidden">
                        <div class="w-10 h-10 rounded-full bg-orange-50 flex items-center justify-center shrink-0">
                            <span class="font-bold text-orange-500">#{{ index + 1 }}</span>
                        </div>
                        <div class="overflow-hidden">
                            <h4 class="font-semibold text-gray-900 text-sm truncate">{{ prompt.title }}</h4>
                            <p class="text-xs text-gray-400 truncate mt-0.5">Digunakan: {{ prompt.usage_count || 0 }} kali</p>
                        </div>
                    </div>
                </div>
            </div>

            <div v-else class="text-center py-10 text-gray-400 grow flex items-center justify-center">
                Belum ada data penggunaan tercatat.
            </div>
        </div>

    </div>

    <!-- MODALS -->
    <!-- Categories Modal -->
    <div v-if="showCategoriesModal" class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all">
            <div class="flex items-center justify-between p-6 border-b border-gray-100">
                <h3 class="text-xl font-bold text-gray-900">Total Kategori Aktif</h3>
                <button @click="showCategoriesModal = false" class="text-gray-400 hover:text-gray-700 bg-gray-50 hover:bg-gray-100 rounded-full p-2 transition">
                    <XMarkIcon class="w-5 h-5" />
                </button>
            </div>
            <div class="p-6 max-h-[60vh] overflow-y-auto">
                <div v-if="categoriesList.length > 0" class="flex flex-col gap-3">
                    <div v-for="cat in categoriesList" :key="cat" class="flex items-center gap-3 p-3 rounded-xl bg-gray-50 border border-gray-100">
                        <FolderIcon class="w-5 h-5 text-orange-500" />
                        <span class="font-semibold text-gray-700">{{ cat }}</span>
                    </div>
                </div>
                <p v-else class="text-center text-gray-500 py-4">Belum ada kategori yang digunakan.</p>
            </div>
        </div>
    </div>

    <!-- Tags Modal -->
    <div v-if="showTagsModal" class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all">
            <div class="flex items-center justify-between p-6 border-b border-gray-100">
                <h3 class="text-xl font-bold text-gray-900">Total Tags Aktif</h3>
                <button @click="showTagsModal = false" class="text-gray-400 hover:text-gray-700 bg-gray-50 hover:bg-gray-100 rounded-full p-2 transition">
                    <XMarkIcon class="w-5 h-5" />
                </button>
            </div>
            <div class="p-6 max-h-[60vh] overflow-y-auto">
                <div v-if="tagsList.length > 0" class="flex flex-wrap gap-2">
                    <span v-for="tag in tagsList" :key="tag" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-orange-50 text-orange-700 font-medium text-sm border border-orange-100">
                        <HashtagIcon class="w-4 h-4" />
                        {{ tag }}
                    </span>
                </div>
                <p v-else class="text-center text-gray-500 py-4">Belum ada tags yang digunakan.</p>
            </div>
        </div>
    </div>

</div>
</template>