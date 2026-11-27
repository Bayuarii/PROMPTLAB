<script setup lang="ts">
import { ref } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { onClickOutside } from '@vueuse/core'
import CategoryDropdown from '../ui/dropdown/CategoryDropdown.vue'
import SearchOverlay from '../search/SearchOverlay.vue'
import { useAuthStore } from '@/stores/auth'
import Swal from 'sweetalert2'

import {
    HomeIcon,
    Squares2X2Icon,
    ClipboardDocumentListIcon,
    PlusCircleIcon,
    MagnifyingGlassIcon,
    UserCircleIcon,
    ArrowRightEndOnRectangleIcon,
    ChevronDownIcon,
} from '@heroicons/vue/24/outline'

const router = useRouter()
const route = useRoute()
const authStore = useAuthStore()

const showCategory = ref(false)
const showProfile = ref(false)

const categoryRef = ref(null)
const profileRef = ref(null)

onClickOutside(categoryRef, () => {
    showCategory.value = false
})

onClickOutside(profileRef, () => {
    showProfile.value = false
})

const isActive = (path: string) => {
    return route.path === path
}

const handleLogout = async () => {
    const result = await Swal.fire({
        title: 'Keluar Akun?',
        text: 'Kamu harus login kembali untuk mengakses prompt kamu.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Keluar',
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
        await authStore.logout()
        router.push('/')
    }
}
</script>

<template>
    <aside class="fixed top-0 left-0 h-screen w-64 bg-[#280905] px-5 py-6 flex flex-col justify-between z-50 shadow-2xl border-r border-white/5">
        <div>
            <div class="mb-10 cursor-pointer group" @click="router.push('/app')">
                <h1 class="text-2xl font-bold text-white tracking-wide group-hover:text-orange-400 transition-colors">
                    PromptLab
                </h1>
                <p class="text-sm text-white/60 mt-1 font-medium">
                    AI Prompt Workspace
                </p>
            </div>

            <nav class="space-y-2">
                <button @click="router.push('/app')" 
                        :class="['w-full flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-300', 
                        isActive('/app') ? 'bg-white/20 text-white font-semibold border border-white/10 shadow-sm' : 'text-white/70 hover:bg-white/10 hover:text-white hover:translate-x-1']">
                    <HomeIcon class="w-5 h-5" :stroke-width="isActive('/app') ? '2' : '1.5'" />
                    <span>Home</span>
                </button>

                <div class="relative" ref="categoryRef">
                    <button @click="showCategory = !showCategory" class="w-full flex items-center justify-between px-4 py-3 rounded-2xl text-white/70 hover:bg-white/10 hover:text-white hover:translate-x-1 transition-all duration-300">
                        <div class="flex items-center gap-3">
                            <Squares2X2Icon class="w-5 h-5" stroke-width="1.5" />
                            <span>Kategori</span>
                        </div>
                        <ChevronDownIcon class="w-4 h-4 transition-transform duration-300" :class="showCategory ? 'rotate-180' : ''" />
                    </button>
                    <CategoryDropdown v-if="showCategory" />
                </div>

                <button @click="router.push('/app/prompts')" 
                        :class="['w-full flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-300', 
                        isActive('/app/prompts') ? 'bg-white/20 text-white font-semibold border border-white/10 shadow-sm': 'text-white/70 hover:bg-white/10 hover:text-white hover:translate-x-1']">
                    <ClipboardDocumentListIcon class="w-5 h-5" :stroke-width="isActive('/app/prompts') ? '2' : '1.5'" />
                    <span>List Prompt</span>
                </button>

                <button @click="router.push('/app/create')" class="w-full flex items-center gap-3 px-4 py-3 mt-4 rounded-2xl bg-linear-to-r from-orange-500 to-orange-400 text-white font-semibold shadow-md shadow-orange-500/20 hover:shadow-lg hover:shadow-orange-500/40 hover:-translate-y-0.5 transition-all duration-300">
                    <PlusCircleIcon class="w-5 h-5" stroke-width="2" />
                    <span>Tambah Prompt</span>
                </button>
            </nav>
        </div>

        <div class="space-y-3">
            <SearchOverlay />

            <div class="relative" ref="profileRef">
                <button @click="showProfile = !showProfile" class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl text-white/70 hover:bg-white/10 hover:text-white transition-all duration-300">
                    <UserCircleIcon class="w-6 h-6" stroke-width="1.5" />
                    <span class="font-medium">Account</span>
                </button>

                <div v-if="showProfile" class="absolute bottom-16 left-0 w-full bg-[#3b0d07] border border-white/10 rounded-2xl shadow-2xl overflow-hidden origin-bottom transition-all">
                    <div @click="router.push('/app/account')" class="px-4 py-3.5 text-white/80 font-medium hover:bg-white/10 hover:text-white cursor-pointer transition-all">
                        Profile
                    </div>

                    <div @click="handleLogout" class="px-4 py-3.5 flex items-center gap-3 text-white font-medium hover:bg-red-500  cursor-pointer transition-all border-t border-white/5">
                        <ArrowRightEndOnRectangleIcon class="w-4 h-4" stroke-width="2" />
                        Logout
                    </div>
                </div>
            </div>
        </div>
    </aside>
</template>