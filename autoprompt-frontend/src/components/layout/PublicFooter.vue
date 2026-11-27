<script setup lang="ts">
import { useRouter } from 'vue-router';
const router = useRouter()
const goTo = (id: string) => {
    const el = document.getElementById(id)
    if (el) {
        el.scrollIntoView({behavior: 'smooth'})
    }
}
</script>


<template>
    <footer>
        <!-- CTA -->
        <div class="bg-linear-to-br from-primary-dark via-primary-light to-primary-dark text-white py-20 rounded-t-[48px] shadow-[inset_0_1px_0_rgba(255,255,255,0.2)]">
            <div class="max-w-4xl mx-auto px-6 text-center">
                <h2 class="text-3xl md:text-4xl font-semibold text-black">
                    Ready to boost your AI workflow?
                </h2>
                <p class="mt-4 text-black/70">
                    Save, organize, and reuse your prompts instantly with PromptLab.
                </p>
                <button class="mt-8 px-6 py-3 bg-black text-white rounded-full hover:scale-105 hover:bg-white hover:text-black transition"
                        @click="router.push('/register')">
                    Get Started
                </button>
            </div>
        </div>

        <!-- main footer -->
        <div class="bg-gray-50 py-16">
            <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-3 gap-10">
                <!-- brand -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">
                        PromptLab
                    </h3>
                    <p class="text-sm text-gray-500 mt-3 max-w-xs">
                        Orginize and reuse your AI prompts to boots productivity and workflow efficiency.
                    </p>
                </div>
                <!-- produk -->
                <div>
                    <h4 class="font-semibold text-gray-900 mb-3">Product</h4>
                    <ul class="space-y-2 text-sm text-gray-500">
                        <li class="hover:text-primary cursor-pointer" @click="goTo('hero')">Home</li>
                        <li class="hover:text-primary cursor-pointer" @click="goTo('features')">Features</li>
                        <li class="hover:text-primary cursor-pointer" @click="goTo('how-it-works')">How It Works</li>
                    </ul>
                </div>
                <!-- account -->
                <div>
                    <h4 class="font-semibold text-gray-900 mb-3">Account</h4>
                    <ul class="space-y-2 text-sm text-gray-500">
                        <li class="hover:text-primary cursor-pointer" @click="router.push('/login')">Login</li>
                        <li class="hover:text-primary cursor-pointer" @clik="router.push('/register')">Register</li>
                    </ul>
                </div>
            </div>

            <!-- bottom -->
            <div class="max-w-6xl mx-auto px-6 mt-12 border-t border-gray-200 pt-6 flex flex-col md:flex-row justify-between items-center text-sm text-gray-400">
                <p>
                    © 2026 PromptLab. Created by Bayu Ari.
                </p>
            </div>
        </div>
    </footer>
</template>