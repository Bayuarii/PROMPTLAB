<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { EyeIcon, EyeSlashIcon, ArrowRightIcon, ArrowLeftIcon } from '@heroicons/vue/24/outline'

const email = ref('')
const password = ref('')
const passwordConfirmation = ref('')

const loading = ref(false)
const errorMessage = ref('')
const successMessage = ref('')
const showPassword = ref(false)
const showPasswordConfirm = ref(false)

const router = useRouter()
const auth = useAuthStore()

const handleDirectReset = async () => {
    if (password.value !== passwordConfirmation.value) {
        errorMessage.value = 'Password konfirmasi tidak cocok.'
        return
    }

    try {
        loading.value = true
        errorMessage.value = ''
        successMessage.value = ''

        const res = await auth.resetPassword({
            email: email.value,
            password: password.value,
            password_confirmation: passwordConfirmation.value
        })
        
        successMessage.value = res.message || 'Password berhasil diperbarui. Silakan masuk.'
        
        setTimeout(() => {
            router.push('/login')
        }, 2000)
        
    } catch (error: any) {
        errorMessage.value = error.response?.data?.message || 'Gagal memperbarui password.'
    } finally {
        loading.value = false
    }
}
</script>

<template>
    <div class="min-h-screen bg-background flex items-center justify-center px-6">
        
        <div class="w-full max-w-md bg-white rounded-[2.5rem] shadow-xl border border-border px-8 py-10">

            <!-- kembali -->
            <button @click="router.push('/login')" class="flex items-center gap-2 text-gray-400 hover:text-primary transition mb-6 cursor-pointer">
                <ArrowLeftIcon class="w-6 h-6" />
            </button>
            
            <!-- judul -->
            <div class="text-center mb-8 mt-2">
                <h1 class="text-4xl font-bold text-gray-900 mb-3">
                    Reset Password
                </h1>
                <p class="text-gray-500 leading-relaxed text-sm">
                    Masukkan email Anda dan password baru.
                </p>
            </div>

            <div v-if="errorMessage" class="mb-5 p-3 rounded-2xl bg-red-50 text-red-500 text-sm">
                {{ errorMessage }}
            </div>
            
            <div v-if="successMessage" class="mb-5 p-3 rounded-2xl bg-green-50 text-green-500 text-sm">
                {{ successMessage }}
            </div>

            <!-- form -->
            <form @submit.prevent="handleDirectReset" class="space-y-5">
                <div>
                    <label class="text-xs font-semibold tracking-[0.2em] text-gray-400 uppercase block mb-2">
                        Email
                    </label>
                    <input
                        v-model="email"
                        type="email"
                        placeholder="Masukkan email terdaftar"
                        required
                        class="w-full bg-gray-50 border border-border rounded-2xl px-4 py-4 outline-none focus:ring-2 focus:ring-primary/30 transition"
                    />
                </div>

                <div>
                    <label class="text-xs font-semibold tracking-[0.2em] text-gray-400 uppercase block mb-2">
                        Password Baru
                    </label>
                    <div class="relative">
                        <input
                            v-model="password"
                            :type="showPassword ? 'text' : 'password'"
                            placeholder="Masukkan password baru"
                            required
                            minlength="6"
                            class="w-full bg-gray-50 border border-border rounded-2xl px-4 py-4 pr-12 outline-none focus:ring-2 focus:ring-primary/30 transition"
                        />
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-700 transition"
                        >
                            <EyeIcon v-if="!showPassword" class="w-5 h-5" />
                            <EyeSlashIcon v-else class="w-5 h-5" />
                        </button>
                    </div>
                </div>

                <div>
                    <label class="text-xs font-semibold tracking-[0.2em] text-gray-400 uppercase block mb-2">
                        Konfirmasi Password
                    </label>
                    <div class="relative">
                        <input
                            v-model="passwordConfirmation"
                            :type="showPasswordConfirm ? 'text' : 'password'"
                            placeholder="Ulangi password baru"
                            required
                            minlength="6"
                            class="w-full bg-gray-50 border border-border rounded-2xl px-4 py-4 pr-12 outline-none focus:ring-2 focus:ring-primary/30 transition"
                        />
                        <button
                            type="button"
                            @click="showPasswordConfirm = !showPasswordConfirm"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-700 transition"
                        >
                            <EyeIcon v-if="!showPasswordConfirm" class="w-5 h-5" />
                            <EyeSlashIcon v-else class="w-5 h-5" />
                        </button>
                    </div>
                </div>

                <button
                    type="submit"
                    :disabled="loading"
                    class="w-full bg-primary hover:bg-primary-dark text-white py-4 rounded-2xl font-semibold flex items-center justify-center gap-2 transition shadow-lg shadow-primary/20"
                >
                    {{ loading ? 'Menyimpan...' : 'Update Password' }}
                    <ArrowRightIcon v-if="!loading" class="w-5 h-5" />
                </button>
            </form>

        </div>
    </div>
</template>
