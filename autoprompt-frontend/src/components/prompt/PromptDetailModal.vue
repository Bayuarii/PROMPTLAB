<script setup lang="ts">
import { computed } from 'vue'

import {
    XMarkIcon,
    PencilSquareIcon,
    TrashIcon
} from '@heroicons/vue/24/outline'

const props = defineProps<{
    show: boolean
    prompt: any
}>()

const emit = defineEmits([
    'close',
    'edit',
    'delete'
])

const showCategory = computed(() => {
    return props.prompt?.kategori || 'No Category'
})
</script>

<template>
    <Teleport to="body">
        <div v-if="show" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-9999 flex items-center justify-center p-6">
            <div class="relative w-full max-w-3xl bg-white rounded-4xl shadow-2xl border border-gray-200 overflow-hidden">
                
                <button @click="emit('close')" class="absolute top-6 right-6 w-10 h-10 flex items-center justify-center rounded-full text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition-all duration-300">
                    <XMarkIcon class="w-6 h-6" stroke-width="2" />
                </button>

                <div class="p-8">
                    <div class="flex items-start justify-between gap-6 pb-5 pr-16 border-b border-gray-200">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900 leading-tight">
                                {{ props.prompt.title }}
                            </h1>
                        </div>
                        <div class="shrink-0 mt-1">
                            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-orange-50 text-orange-700 border border-orange-100 shadow-sm">
                                {{ showCategory }}
                            </span>
                        </div>
                    </div>

                    <div class="py-8 text-gray-700 leading-relaxed whitespace-pre-line min-h-75 text-lg">
                        {{ props.prompt.content }}
                    </div>

                    <div class="flex justify-end items-center gap-4 pt-4 border-t border-gray-100 mt-2">
                        <button @click="emit('edit')" class="w-11 h-11 rounded-2xl border border-gray-200 text-gray-500 flex items-center justify-center transition-all duration-300 hover:bg-blue-600 hover:text-white hover:border-blue-600 hover:shadow-lg hover:shadow-blue-200 hover:-translate-y-0.5">
                            <PencilSquareIcon class="w-5 h-5" />
                        </button>

                        <button @click="emit('delete')" class="w-11 h-11 rounded-2xl border border-gray-200 text-gray-500 flex items-center justify-center transition-all duration-300 hover:bg-red-600 hover:text-white hover:border-red-600 hover:shadow-lg hover:shadow-red-200 hover:-translate-y-0.5">
                            <TrashIcon class="w-5 h-5" />
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </Teleport>
</template>