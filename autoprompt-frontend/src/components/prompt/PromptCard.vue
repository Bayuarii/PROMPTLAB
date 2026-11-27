<script setup lang="ts">
import { ref } from 'vue'
import AIDropdown from '../ui/dropdown/AIDropdown.vue'
import PromptDetailModal from './PromptDetailModal.vue'
import { PencilSquareIcon, TrashIcon, ArrowRightIcon, StarIcon} from '@heroicons/vue/24/outline'
import type { Prompt } from '@/types/prompt'
import { onClickOutside } from '@vueuse/core'
import Swal from 'sweetalert2'
import { usePromptStore } from '@/stores/prompt'
import { useRouter, useRoute } from 'vue-router'

const promptStore = usePromptStore()
const router = useRouter()
const route = useRoute()

const toggleFavorite = async () => {
    await promptStore.toggleFavorite(props.prompt.id)

    if (promptStore.pagination?.current_page > 1) {
        const urlParams = new URLSearchParams(window.location.search);
        const search = urlParams.get('search') || '';
        await promptStore.fetchPrompts(search, route.query.category as string || '', 1);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
}

const recordUsage = async () => {
    await promptStore.recordUsage(props.prompt.id)
}

const props = defineProps<{
    prompt: Prompt
}>()

const emit = defineEmits<{
    (e: 'delete', id: number): void
}>()

const showAI = ref(false)
const aiRef = ref(null)

const toggleAI = () => {
    showAI.value = !showAI.value
}

onClickOutside(aiRef, () => {
    showAI.value = false
})

const handleDelete = async () => {
    const result = await Swal.fire({
        title: 'Hapus Prompt?',
        text: 'Prompt yang dihapus tidak bisa dikembalikan',
        icon: 'warning',

        showCancelButton: true,

        confirmButtonText: 'Ya, hapus',
        cancelButtonText: 'Batal',

        customClass: {
            popup: 'rounded-3xl',
            title: 'text-gray-900 font-semibold',
            htmlContainer: 'text-gray-500',

            confirmButton: 'bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-xl mr-3',
            cancelButton: 'bg-gray-200 hover:bg-gray-300 text-gray-700 px-5 py-2 rounded-xl',
        },
        buttonsStyling: false,
    })

    if(result.isConfirmed){
        emit('delete', props.prompt.id)

        Swal.fire({
            title:'Berhasil',
            text:'Prompt Berhasil dihapus',
            icon: 'success',

            timer: 1500,
            showConfirmButton: false,
            customClass: {
                popup: 'rounded-3xl',
            }
        })
    }
}
const showDetail = ref(false)

</script>

<template>
    <div :id="`prompt-${props.prompt.id}`" @click="showDetail=true" class="bg-white border border-gray-100 rounded-3xl p-5 relative shadow-sm hover:shadow-xl hover:border-orange-400 hover:ring-2 hover:ring-orange-400 hover:-translate-y-1 transition-all duration-300 min-h-55 flex flex-col justify-between cursor-pointer group" :class="showAI ? 'z-50' : 'z-10 hover:z-30'">
        
        <div>
            <div class="mb-4">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-orange-50 text-orange-700 border border-orange-100">
                    {{ props.prompt.kategori }}
                </span>
            </div>

            <h2 class="text-lg font-bold text-gray-900 leading-snug mb-3 transition-all duration-300">
                {{ props.prompt.title }}
            </h2>

            <p class="text-sm text-gray-600 leading-relaxed line-clamp-4">
                {{ props.prompt.content }}
            </p>
        </div>

        <div class="flex items-center justify-between mt-6">
            <div class="flex items-center gap-3">

                <button @click.stop="router.push(`/app/prompts/${props.prompt.id}/edit`)"
                class="w-9 h-9 rounded-xl border border-gray-200 text-gray-500 flex items-center justify-center transition-all duration-300 hover:bg-blue-600 hover:text-white hover:border-blue-600 hover:shadow-md hover:shadow-blue-200 hover:-translate-y-0.5">
                    <PencilSquareIcon class="w-4 h-4" />
                </button>

                <button @click.stop="handleDelete" 
                class="w-9 h-9 rounded-xl border border-gray-200 text-gray-500 flex items-center justify-center transition-all duration-300 hover:bg-red-600 hover:text-white hover:border-red-600 hover:shadow-md hover:shadow-red-200 hover:-translate-y-0.5">
                    <TrashIcon class="w-4 h-4" />
                </button>

                <button @click.stop="toggleFavorite" class="w-9 h-9 rounded-xl flex items-center justify-center transition-all cursor-pointer" 
                        :class="
                        props.prompt.is_favorite
                        ? 'bg-amber-400 text-white shadow-md shadow-amber-200 border-transparent scale-110'
                        : 'border border-gray-200 text-gray-500 hover:bg-amber-50 hover:text-amber-500 hover:border-amber-200'
                        ">
                        <StarIcon class="w-4 h-4" :class="props.prompt.is_favorite ? 'fill-current' : ''" />
                </button>
            </div>
            
            <div class="relative" ref="aiRef">
                <button @click.stop="toggleAI" class="group w-10 h-10 rounded-2xl text-white flex items-center justify-center transition-all duration-300 bg-linear-to-br from-orange-500 to-orange-400         
                        shadow-md shadow-orange-500/30                       
                        hover:from-orange-600 hover:to-orange-500              
                        hover:shadow-lg hover:shadow-orange-500/50           
                        hover:scale-105 hover:-translate-y-0.5">              
                    <ArrowRightIcon class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-1" stroke-width="2.5" />
                </button>

                <AIDropdown
                v-if="showAI"
                :prompt="props.prompt.content"
                @use="recordUsage"
                />
            </div>
        </div>
    </div>
    <PromptDetailModal
    :show="showDetail"
    :prompt="props.prompt"
    @close="showDetail = false"
    @edit="router.push(`/app/prompts/${props.prompt.id}/edit`)"
    @delete="handleDelete"
    />
</template>