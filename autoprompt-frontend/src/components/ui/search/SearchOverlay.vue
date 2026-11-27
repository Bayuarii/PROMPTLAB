<script setup lang="ts">
import { ref, nextTick, watch } from 'vue'
import { MagnifyingGlassIcon, XMarkIcon} from '@heroicons/vue/24/outline'

const showSearch = ref(false)
const keyword = ref('')
const inputRef = ref<HTMLInputElement | null>(null)

watch(showSearch, async (val) => {
    if (val) {
        await nextTick()
        inputRef.value?.focus()
    }
})
</script>

<template>
    <div class="flex items-center">
        <!-- icon -->
        <MagnifyingGlassIcon v-if="!showSearch" class="w-5 h-5 text-gray-500 cursor-pointer hover:text-black transition" @click="showSearch = true"/>

        <!-- input -->
        <div v-else class="flex items-center bg-gray-100 rounded-full px-3 py-1.5 w-64 transition-all duration-300">
            <input ref="inputRef" v-model="keyword" type="text" placeholder="Search prompts..." class="bg-transparent outline-none text-sm w-full"/>
            <XMarkIcon class="w-4 h-4 text-gray-500 cursor-pointer hover:text-black" @click="showSearch = false"/>
        </div>
    </div>
</template>