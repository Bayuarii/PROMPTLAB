<script setup lang="ts">
import {ref} from 'vue'

const copied = ref(false)

const props = defineProps <{
    prompt: string
}>()

const emit = defineEmits<{
    (e: 'use'): void
}>()

const openAI = async (type: 'chatgpt' | 'claude' | 'gemini' ) => {
    try {
        await navigator.clipboard.writeText(props.prompt)
        emit('use')
        // copied.value = true
        // setTimeout(() => {
        //     copied.value = false
        // }, 2000)
        
        let url = ''

        switch (type) {
            case 'chatgpt':
                url = 'https://chat.openai.com/'
                break
            case 'claude':
                url = 'https://claude.ai/'
                break
            case 'gemini':
                url = 'https://gemini.google.com/app'
                break
        }

        window.open(url, '_blank')
    } catch (error) {
        console.error('Clipboard gagal:', error)
    }
}
</script>

<template>
    <div class="absolute right-full top-1/2 -translate-y-1/2 mr-3 bg-[#280905] border border-white/10 rounded-2xl shadow-2xl p-2 w-44 z-50 origin-right transition-all">
        
        <p class="text-[11px] font-bold text-white/60 uppercase tracking-wider mb-1 px-3 mt-1">
            Buka dengan AI
        </p>

        <ul class="space-y-1 text-sm">
            <li @click.stop="openAI('chatgpt')" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-white font-semibold cursor-pointer hover:bg-white/10 transition-all duration-200">
                <img src="../../../assets/ChatGPT-Logo.svg" alt="" class="w-5 h-5 invert brightness-200" />
                ChatGPT
            </li>

            <li @click.stop="openAI('gemini')" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-white font-semibold cursor-pointer hover:bg-white/10 transition-all duration-200">
                <img src="../../../assets/ai/googlegemini.svg" alt="" class="w-5 h-5 invert brightness-200" />
                Gemini
            </li>

            <li @click.stop="openAI('claude')" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-white font-semibold cursor-pointer hover:bg-white/10 transition-all duration-200">
                <img src="../../../assets/ai/claude.svg" alt="" class="w-5 h-5 invert brightness-200" />
                Claude
            </li>
        </ul>
    </div>
</template>