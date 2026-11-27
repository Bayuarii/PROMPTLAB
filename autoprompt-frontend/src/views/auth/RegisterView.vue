<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { EyeIcon, EyeSlashIcon, ArrowRightIcon, ArrowLeftIcon } from '@heroicons/vue/24/outline'

const name = ref('')
const email = ref('')
const password = ref('')
const passwordConfirmation = ref('')

const showPassword = ref(false)
const showPasswordConfirmation = ref(false)

const loading = ref(false)
const errorMessage = ref('')

const router = useRouter()
const auth = useAuthStore()

const handleRegister = async () => {
    if (password.value !== passwordConfirmation.value) {
        errorMessage.value = 'Password tidak cocok'
        return
    }

    try {
        loading.value = true
        errorMessage.value = ''

        await auth.register(
            name.value,
            email.value,
            password.value,
            passwordConfirmation.value
        )

        router.push('/app')
    } catch (error) {
        errorMessage.value = 'Register gagal'
    } finally {
        loading.value = false
    }
}
</script>

<template>
    <div class="min-h-screen bg-background flex items-center justify-center px-6">
        
        <div class="w-full max-w-md bg-white rounded-[2.5rem] shadow-xl border border-border px-8 py-10">

            <!-- back to landing page -->
            <button @click="router.push('/')" class="flex items-center gap-2 text-gray-400 hover:text-primary transition mb-6 cursor-pointer">
                <ArrowLeftIcon class="w-5 h-5" />
            </button>

            <!-- judul -->
            <div class="text-center mb-8 mt-2">
                <h1 class="text-4xl font-bold text-gray-900 mb-3">
                    Create Account
                </h1>
                <p class="text-gray-500 leading-relaxed">
                    Mulai gunakan PromptLab <br>
                    dan simpan prompt terbaikmu.
                </p>
            </div>

            <div v-if="errorMessage" class="mb-5 p-3 rounded-2xl bg-red-50 text-red-500 text-sm">
                {{ errorMessage }}
            </div>

            <!-- form register -->
            <form @submit.prevent="handleRegister" class="space-y-5">

                <div>
                    <label class="text-xs font-semibold tracking-[0.2em] text-gray-400 uppercase block mb-2">
                        Full Name
                    </label>
                    <input
                        v-model="name"
                        type="text"
                        placeholder="Masukkan nama"
                        required
                        class="w-full bg-gray-50 border border-border rounded-2xl px-4 py-4 outline-none focus:ring-2 focus:ring-primary/30 transition"
                    />
                </div>

                <div>
                    <label class="text-xs font-semibold tracking-[0.2em] text-gray-400 uppercase block mb-2">
                        Email
                    </label>
                    <input
                        v-model="email"
                        type="email"
                        placeholder="Masukkan email"
                        required
                        class="w-full bg-gray-50 border border-border rounded-2xl px-4 py-4 outline-none focus:ring-2 focus:ring-primary/30 transition"
                    />
                </div>

                <div>
                    <label class="text-xs font-semibold tracking-[0.2em] text-gray-400 uppercase block mb-2">
                        Password
                    </label>
                    <div class="relative">
                        <input
                            v-model="password"
                            :type="showPassword ? 'text' : 'password'"
                            placeholder="Masukkan password"
                            required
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
                        Confirm Password
                    </label>
                    <div class="relative">
                        <input
                            v-model="passwordConfirmation"
                            :type="showPasswordConfirmation ? 'text' : 'password'"
                            placeholder="Konfirmasi password"
                            required
                            class="w-full bg-gray-50 border border-border rounded-2xl px-4 py-4 pr-12 outline-none focus:ring-2 focus:ring-primary/30 transition"
                        />
                        <button
                            type="button"
                            @click="showPasswordConfirmation = !showPasswordConfirmation"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-700 transition"
                        >
                            <EyeIcon v-if="!showPasswordConfirmation" class="w-5 h-5" />
                            <EyeSlashIcon v-else class="w-5 h-5" />
                        </button>
                    </div>
                </div>

                <button
                    type="submit"
                    :disabled="loading"
                    class="w-full bg-primary hover:bg-primary-dark text-white py-4 rounded-2xl font-semibold flex items-center justify-center gap-2 transition shadow-lg shadow-primary/20"
                >
                    <ArrowRightIcon class="w-5 h-5" />
                    {{ loading ? 'Mendaftar...' : 'Buat Akun' }}
                </button>

            </form>

            <!-- direct login -->
            <div class="text-center mt-8 text-sm text-gray-400">
                Sudah punya akun?
                <span @click="router.push('/login')" class="text-primary font-semibold cursor-pointer hover:text-primary-dark transition">
                    Login
                </span>
            </div>

        </div>
    </div>
</template>