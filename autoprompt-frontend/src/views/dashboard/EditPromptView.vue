<script setup lang="ts">
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { usePromptStore } from '@/stores/prompt';
import { categories } from '@/constants/categories';
import { onMounted } from 'vue';
import {useRoute} from 'vue-router'

const router = useRouter()
const promptStore = usePromptStore()
const route = useRoute()
const promptId = Number(route.params.id)

const form = ref ({
    title: '',
    content: '',
    kategori: '',
    tags: [] as string [],
    is_favorite: false
})

const newTag = ref('')
const loading = ref(false)
const errorMsg = ref ('')

const addTag = () => {  
    if (!newTag.value.trim()) return
    form.value.tags.push(newTag.value)
    newTag.value = ''
}

const removeTag = (index: number) => {
    form.value.tags.splice(index, 1)
}

const handleSubmit = async () => {
    console.log('SUBMIT JALAN')
    errorMsg.value = ''

    if (
        !form.value.title ||    
        !form.value.content||
        !form.value.kategori
    ){
        errorMsg.value = 'Semua field wajib diisi'
        return
    }
    loading.value = true

    try {
        await promptStore.updatePrompt(
            promptId,
            {
                ...form.value
            }
        )

        router.push('/app/prompts')
    } catch (error) {
        errorMsg.value = 'Gagal update prompt'
        console.error(error)
    } finally {
        loading.value = false
    }
}

onMounted (async() => {
    if (!promptStore.prompts.length){
        await promptStore.fetchPrompts()
    }
    const prompt = promptStore.prompts.find(
        (p) => Number(p.id) === Number(promptId)
    )
    if (prompt) {
        let parsedTags: string[] = []
        if (typeof prompt.tags === 'string') {
            try {
                parsedTags = JSON.parse(prompt.tags)
            } catch(e) {
                parsedTags = (prompt.tags as string).split(',').map(t => t.trim()).filter(t => t)
            }
        } else if (Array.isArray(prompt.tags)) {
            parsedTags = [...prompt.tags]
        }

        form.value = {
            title: prompt.title,
            content: prompt.content,
            kategori: prompt.kategori,
            tags: parsedTags,
            is_favorite: prompt.is_favorite || false
        }
    }
})
</script>

<template>
    <div class="min-h-screen bg-background px-8 py-8">
        <div class="max-w-3xl mx-auto bg-white border border-border rounded-3xl p-8 shadow-sm">

            <div class="mb-8">
                <h1 class="text-2xl font-semibold text-gray-900">
                    Edit Prompt
                </h1>
                <p class="text-gray-500 mt-1">
                    Edit prompt yang sudah ada
                </p>
            </div>

            <div class="mb-4 text-sm text-red-500" v-if="errorMsg">
                {{ errorMsg }}
            </div>

            <form action="" class="space-y-6" @submit.prevent="handleSubmit">

                <div>
                    <label for="" class="text-sm text-gray-600">
                        Title
                    </label>
                    <input type="text" v-model="form.title" placeholder="Judul Prompt" class="w-full mt-1 border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-primary"/>
                </div>

                <div>
                    <label for="" class="text-sm text-gray-600">
                        Kategori
                    </label>
                    <select name="" id="" v-model="form.kategori" class="w-full mt-1 border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-primary">
                        <option disabled value="">
                            Pilih Kategori
                        </option>
                        <option v-for="category in categories" :key="category" :value="category">
                            {{ category }}
                        </option>
                    </select>
                </div>

                <div>
                    <label for="" class="text-sm text-gray-600">
                        Content
                    </label>

                    <textarea name="" id="" v-model="form.content" rows="8" placeholder="Isi prompt..." class="w-full mt-1 border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-primary">
                    </textarea>
                </div>

                <div>
                    <label for="" class="text-sm text-gray-600">
                        Tags
                    </label>
                    <div class="flex gap-2 mt-1">
                        <input type="text" v-model="newTag" placeholder="Tambah tag" class="flex-1 border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-primary"/>
                        <button type="button" @click="addTag" class="px-4 py-2 bg-orange-100 text-orange-700 font-medium hover:bg-orange-200 rounded-lg transition cursor-pointer">
                            Add
                        </button>
                    </div>

                    <div class="flex flex-wrap gap-2 mt-3">
                        <span v-for="(tag, index) in form.tags" :key="index" class="bg-gray-100 text-sm px-3 py-1 rounded-full flex items-center gap-2">
                            {{ tag }}
                            <button type="button" @click="removeTag(index)" class="text-gray-500 hover:text-red-500 transition cursor-pointer">
                                ✕
                            </button>
                        </span>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <button type="button" @click="router.push('/app/prompts')" class="px-4 py-2 border border-red-200 text-red-500 rounded-lg hover:bg-red-500 hover:text-white transition cursor-pointer">
                        Cancel
                    </button>
                    <button type="submit" :disabled="loading" class="px-4 py-2 bg-linear-to-r from-orange-500 to-orange-400 text-white rounded-lg hover:from-orange-600 hover:to-orange-500 shadow-md shadow-orange-500/20 transition cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                        {{ loading ? 'Saving...':'Update Prompt'}}
                    </button>
                </div>

            </form>
        </div>
        
    </div>
</template>