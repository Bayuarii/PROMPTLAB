import { defineStore } from "pinia";
import api from "@/services/api";
import type { Prompt } from "@/types/prompt";

export const usePromptStore = defineStore ('prompt', {
    state: () => ({
        prompts: [] as Prompt[],
        loading:false,
        isSearching: false,
        pagination: {
            current_page: 1,
            last_page: 1,
            total: 0
        }
    }),

    actions: {
        async fetchPrompts(search = '', kategori = '', page = 1) {
            this.isSearching = !!search
            this.loading = true
        try {
                const res = await api.get('/prompts', {
                    params: {
                        search,
                        kategori,
                        page
                    }
                })
                this.prompts = res.data.data
                if (res.data.meta) {
                    this.pagination = {
                        current_page: res.data.meta.current_page,
                        last_page: res.data.meta.last_page,
                        total: res.data.meta.total
                    }
                }
            } catch (error) {
                console.error('Error fetch prompts:', error)
            } finally {
                this.loading = false
            }
        },

        async createPrompt(payload: {
            title: string
            content: string
            kategori: string
            tags: string []
            is_favorite: boolean
        }) {
            try {
                const res = await api.post('/prompts', payload)
                this.prompts.unshift(res.data.data)
            } catch (error) {
                console.error ('Create error:', error)
                throw error
            }
        },

        async deletePrompt (id: number) {
            try {
                await api.delete(`/prompts/${id}`)
                this.prompts = this.prompts.filter(p => Number(p.id) !== Number(id))
            } catch (error) {
                console.error('Delete error:', error)
            }
        },

        async toggleFavorite(id: number) {
            try {
                const res = await api.patch(
                    `/prompts/${id}/toggleFavorite`
                )
                const updatedPrompt =
                    res.data.is_favorite
                this.prompts = this.prompts.map((prompt) =>
                    Number(prompt.id) === Number(id)
                        ? {
                            ...prompt,
                            is_favorite:
                                updatedPrompt.is_favorite
                        }
                        : prompt
                )
            } catch (error) {
                console.error('Favorite error:', error)
            }
        },

        async recordUsage(id: number) {
            try {
                const res = await api.post(`/prompts/${id}/use`)
                const usageCount = res.data.usage_count
                this.prompts = this.prompts.map((prompt) => 
                    Number(prompt.id) === Number(id) 
                        ? { ...prompt, usage_count: usageCount } 
                        : prompt
                )
            } catch (error) {
                console.error('Usage record error:', error)
            }
        },

        async updatePrompt (id: number, payload: {
            
            title: string
            content: string
            kategori: string
            tags: string []
            is_favorite?: boolean
        }) { 
            try {
                console.log(`/prompts/${id}`)
                const res = await api.put(
                    `/prompts/${id}`, payload
                )
                const index = this.prompts.findIndex(
                    (p: any) => Number(p.id) === Number(id)
                )
                if(index !== -1){
                    this.prompts[index] = res.data.data
                }
            } catch (error) {
                console.error('Update error:', error)
                throw error
            }
        },
    },
})