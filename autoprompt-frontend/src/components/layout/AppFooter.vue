<script setup lang="ts">
import { useRouter } from 'vue-router';

const router = useRouter()
</script>

<template>
    <footer class="w-full">
        <div class="w-full mx-auto bg-white px-10 py-12 text-black">
            <div class="max-w-7xl max-auto grid md:grid-cols-2 gap-10 items-start">
                <!-- left-->
                <div class="">
                    <h2 class="text-xl font-semibold">
                        PromptLab
                    </h2>
                    <p class="mt-4 text-gray-600p max-w-md text-sm leading-relaxed">
                        Orginize, reuse, and streamline your AI prompts to boost productivity and workflow efficiency.
                    </p>
                </div>
                <!-- right -->
                <div class="flex flex-col gap-3 md:items-end text-gray-600">
                    <span class="cursor-pointer hover:text-primary transition" @click="router.push('/')">
                        Home
                    </span>
                    <span class="cursor-pointer hover:text-primary transition" @click="router.push('/app/prompts')">
                        List Prompt
                    </span>
                    <span class="cursor-pointer hover:text-primary transition" @click="router.push('/app/create')">
                        Tambah Prompt
                    </span>
                </div>
            </div>

            <div class="border-t border-gray-200 mt-10 pt-6 flex flex-col md:flex-row justify-between text-sm text-gray-400">
                <span>
                    © 2026 PromptLab. Created by Bayu Ari.
                </span>
            </div>
        </div>

    </footer>
</template>