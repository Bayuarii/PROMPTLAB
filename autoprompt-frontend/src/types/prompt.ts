export interface Prompt {
    id: number
    title: string
    content: string
    kategori: string
    tags: string[]
    is_favorite: boolean
    usage_count?: number
    created_at?: string
}