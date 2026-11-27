<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useRouter } from 'vue-router'
import { EyeIcon, EyeSlashIcon } from '@heroicons/vue/24/outline'

const authStore = useAuthStore()
const router = useRouter()

// Profile State
const isUpdatingProfile = ref(false)
const profileSuccess = ref(false)
const profileErrors = ref<Record<string, string[]>>({})
const profileForm = ref({
    name: '',
    email: ''
    })

// Password State
const isUpdatingPassword = ref(false)
const passwordSuccess = ref(false)
const isForgotMode = ref(false)
const showCurrentPassword = ref(false)
const showPassword = ref(false)
const showPasswordConfirm = ref(false)
const passwordErrors = ref<Record<string, string[]>>({})
const passwordForm = ref({
    current_password: '',
    password: '',
    password_confirmation: ''
})

onMounted(async () => {
    if (!authStore.user) {
        await authStore.fetchUser()
    }
    if (authStore.user) {
        profileForm.value.name = authStore.user.name
        profileForm.value.email = authStore.user.email
    }
    })

const updateProfile = async () => {
    isUpdatingProfile.value = true
    profileSuccess.value = false
    profileErrors.value = {}

    try {
        const res = await authStore.updateProfile(profileForm.value)
        if (res.status === 'success') {
            profileSuccess.value = true
            setTimeout(() => { profileSuccess.value = false }, 3000)
        }
    } catch (error: any) {
        if (error.response?.status === 422) {
        profileErrors.value = error.response.data.errors
        } else {
        console.error('Failed to update profile:', error)
        }
    } finally {
        isUpdatingProfile.value = false
    }
}

const handlePasswordSubmit = async () => {
    isUpdatingPassword.value = true
    passwordSuccess.value = false
    passwordErrors.value = {}

    try {
        if (isForgotMode.value) {
            const res = await authStore.resetPassword({
                email: authStore.user?.email,
                password: passwordForm.value.password,
                password_confirmation: passwordForm.value.password_confirmation
            })
            passwordSuccess.value = true
            passwordForm.value = {
                current_password: '',
                password: '',
                password_confirmation: ''
            }
            isForgotMode.value = false
            setTimeout(() => { passwordSuccess.value = false }, 3000)
        } else {
            const res = await authStore.updatePassword(passwordForm.value)
            if (res.status === 'success') {
                passwordSuccess.value = true
                passwordForm.value = {
                    current_password: '',
                    password: '',
                    password_confirmation: ''
                }
                setTimeout(() => { passwordSuccess.value = false }, 3000)
            }
        }
    } catch (error: any) {
        if (error.response?.status === 422) {
            passwordErrors.value = error.response.data.errors
        } else if (error.response?.status === 400) {
            passwordErrors.value = { password: [error.response.data.message] }
        } else {
            console.error('Failed to process password:', error)
        }
    } finally {
        isUpdatingPassword.value = false
    }
}
</script>

<template>
    <div class="min-h-screen pb-12">
        <div class="mb-10">
            <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight mb-2">
                Pengaturan Akun
            </h1>
            <p class="text-base font-medium text-gray-500">
                Kelola informasi profil dan kata sandi akunmu.
            </p>
        </div>

        <div class="max-w-3xl space-y-8">
            
            <div class="bg-white p-8 rounded-3xl border border-gray-200 shadow-sm">
                <h2 class="text-xl font-bold mb-6 text-gray-900">
                    Informasi Profil
                </h2>

                <form @submit.prevent="updateProfile" class="space-y-5">
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Nama Lengkap
                        </label>
                        <input type="text" id="name" v-model="profileForm.name" class="block w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-900 transition-all outline-none focus:bg-white focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10" required>
                        <span v-if="profileErrors.name" class="text-red-500 text-xs mt-1.5 block font-medium">
                            {{ profileErrors.name[0] }}
                        </span>
                    </div>
                    
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Alamat Email
                        </label>
                        <input type="email" id="email" v-model="profileForm.email" class="block w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-900 transition-all outline-none focus:bg-white focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10" required>
                        <span v-if="profileErrors.email" class="text-red-500 text-xs mt-1.5 block font-medium">
                            {{ profileErrors.email[0] }}
                        </span>
                    </div>

                    <div class="flex items-center gap-4 mt-8 pt-5 border-t border-gray-100">
                        <button type="submit" 
                                class="inline-flex justify-center rounded-xl bg-linear-to-r from-orange-500 to-orange-400 px-6 py-2.5 text-sm font-bold text-white shadow-md shadow-orange-500/20 transition-all hover:shadow-lg hover:shadow-orange-500/40 hover:-translate-y-0.5 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:translate-y-0"
                                :disabled="isUpdatingProfile">
                            {{ isUpdatingProfile ? 'Menyimpan...' : 'Simpan Perubahan' }}
                        </button>
                        <p v-if="profileSuccess" class="text-green-600 text-sm font-semibold bg-green-50 px-3 py-1.5 rounded-lg border border-green-100">
                            Profil berhasil diperbarui!
                        </p>
                    </div>
                </form>
            </div>

            <div class="bg-white p-8 rounded-3xl border border-gray-200 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-900">
                        {{ isForgotMode ? 'Reset Kata Sandi' : 'Ubah Kata Sandi' }}
                    </h2>
                    <span @click="isForgotMode = !isForgotMode" class="text-sm font-semibold text-orange-500 cursor-pointer hover:text-orange-600 hover:underline transition-all">
                        {{ isForgotMode ? 'Batal Reset' : 'Lupa Kata Sandi?' }}
                    </span>
                </div>
                
                <form @submit.prevent="handlePasswordSubmit" class="space-y-5">
                    <div v-if="!isForgotMode">
                        <label for="current_password" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Kata Sandi Saat Ini
                        </label>
                        <div class="relative">
                            <input :type="showCurrentPassword ? 'text' : 'password'" id="current_password" v-model="passwordForm.current_password" class="block w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 pr-12 text-sm text-gray-900 transition-all outline-none focus:bg-white focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10" required>
                            <button type="button" @click="showCurrentPassword = !showCurrentPassword" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-700 transition">
                                <EyeIcon v-if="!showCurrentPassword" class="w-5 h-5" />
                                <EyeSlashIcon v-else class="w-5 h-5" />
                            </button>
                        </div>
                        <span v-if="passwordErrors.current_password" class="text-red-500 text-xs mt-1.5 block font-medium">
                            {{ passwordErrors.current_password[0] }}
                        </span>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label for="password" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Kata Sandi Baru
                            </label>
                            <div class="relative">
                                <input :type="showPassword ? 'text' : 'password'" id="password" v-model="passwordForm.password" class="block w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 pr-12 text-sm text-gray-900 transition-all outline-none focus:bg-white focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10" required>
                                <button type="button" @click="showPassword = !showPassword" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-700 transition">
                                    <EyeIcon v-if="!showPassword" class="w-5 h-5" />
                                    <EyeSlashIcon v-else class="w-5 h-5" />
                                </button>
                            </div>
                            <span v-if="passwordErrors.password" class="text-red-500 text-xs mt-1.5 block font-medium">
                                {{ passwordErrors.password[0] }}
                            </span>
                        </div>
                        
                        <div>
                            <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Konfirmasi Sandi Baru
                            </label>
                            <div class="relative">
                                <input :type="showPasswordConfirm ? 'text' : 'password'" id="password_confirmation" v-model="passwordForm.password_confirmation" class="block w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 pr-12 text-sm text-gray-900 transition-all outline-none focus:bg-white focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10" required>
                                <button type="button" @click="showPasswordConfirm = !showPasswordConfirm" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-700 transition">
                                    <EyeIcon v-if="!showPasswordConfirm" class="w-5 h-5" />
                                    <EyeSlashIcon v-else class="w-5 h-5" />
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 mt-8 pt-5 border-t border-gray-100">
                        <button type="submit" 
                                class="inline-flex justify-center rounded-xl bg-linear-to-r from-orange-500 to-orange-400 px-6 py-2.5 text-sm font-bold text-white shadow-md shadow-orange-500/20 transition-all hover:shadow-lg hover:shadow-orange-500/40 hover:-translate-y-0.5 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:translate-y-0"
                                :disabled="isUpdatingPassword">
                            {{ isUpdatingPassword ? 'Menyimpan...' : (isForgotMode ? 'Reset Kata Sandi' : 'Ubah Kata Sandi') }}
                        </button>
                        <p v-if="passwordSuccess" class="text-green-600 text-sm font-semibold bg-green-50 px-3 py-1.5 rounded-lg border border-green-100">
                            Kata sandi berhasil diperbarui!
                        </p>
                    </div>
                </form>
            </div>
            
        </div>
    </div>
</template>