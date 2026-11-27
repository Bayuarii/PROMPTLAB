<script setup lang="ts">
import { computed, ref, watch } from 'vue'
import { useRouter } from 'vue-router'
import { onClickOutside, watchDebounced } from '@vueuse/core'
import { MagnifyingGlassIcon, XMarkIcon, ArrowLeftIcon } from '@heroicons/vue/24/outline'
import { usePromptStore } from '@/stores/prompt'

const promptStore = usePromptStore()
const router = useRouter()

const showSearch = ref(false)
const search = ref('')

const searchRef = ref(null)

const resetSearch = async () => {
    search.value = ""
    await promptStore.fetchPrompts()
    showSearch.value = false
}

onClickOutside(searchRef, () => {
    showSearch.value = false
})

watch(showSearch, (val) => {
    if (!val) {
        search.value = ''
    }
})

watchDebounced(
    search,
    async (value) => {
        if (showSearch.value) {
            await promptStore.fetchPrompts(value)
        }
    },
    {
        debounce: 300,
        maxWait: 1000,
    }
)

const goToPrompt = (title: string) => {
    showSearch.value = false
    router.push({ path: '/app/prompts', query: { search: title } })
}
</script>

<template>

    <!-- BUTTON -->
    <button
        @click="showSearch = true"
        class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl text-white/90 hover:bg-white/15 transition"
    >
        <MagnifyingGlassIcon class="w-5 h-5" />

        <span class="font-medium">
            Search
        </span>
    </button>

    <!-- OVERLAY -->
    <Teleport to="body">
        <div
            v-if="showSearch"
            class="fixed inset-0 bg-black/40 backdrop-blur-sm z-999 flex items-start justify-center pt-24"
        >
            <!-- SEARCH BOX -->
            <div ref="searchRef" class=" relative w-full max-w-2xl bg-white rounded-3xl shadow-2xl overflow-hidden">
                <button @click="showSearch = false" class="absolute top-5 right-5 text-gray-400 hover:text-black transition">
                    <XMarkIcon class="w-6 h-6" />
                </button>

                <div class="border-b border-border px-5 py-4 flex items-center gap-3">

    <!-- BACK -->
    <button
        @click="resetSearch"
        class="
            text-gray-400
            hover:text-black
            transition
        "
    >

        <ArrowLeftIcon class="w-5 h-5" />

    </button>

    <!-- INPUT -->
    <input
        v-model="search"
        type="text"
        placeholder="Search prompts..."
        class="
            w-full
            outline-none
            text-lg
            placeholder:text-gray-400
        "
    />

</div>

                <!-- RESULTS -->
                <div class="max-h-100 overflow-y-auto p-3">
                    <div
                        v-for="prompt in promptStore.prompts"
                        :key="prompt.id"
                        @click="goToPrompt(prompt.title)"
                        class="p-4 rounded-2xl hover:bg-gray-100 cursor-pointer transition"
                    >

                        <h3 class="font-medium text-gray-900">
                            {{ prompt.title }}
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            {{ prompt.kategori }}
                        </p>

                    </div>

                    <!-- EMPTY -->
                    <div
                        v-if="promptStore.prompts.length === 0"
                        class="text-center text-gray-400 py-10"
                    >
                        Prompt tidak ditemukan
                    </div>

                </div>

            </div>

        </div>

    </Teleport>

</template>