<script setup lang="ts">
import {
    PlusIcon,
    CpuChipIcon,
    ArrowTopRightOnSquareIcon,
    ClipboardDocumentIcon
} from '@heroicons/vue/24/outline'
</script>

<template>
    <section class="py-32 bg-white" id="how-it-works">
        <div class="max-w-5xl mx-auto px-6">

            <div class="text-center mb-24">
                <h2 class="text-4xl md:tet-5xl font-semibold text-gray-900 leading-tight">
                    How Promptlab Works
                </h2>
                <p>
                    Save once, reuse instantly, and go directly to your favorite AI tools - without friction.
                </p>
            </div>

            <div class="space-y-6">
                <!-- step 1 -->
                <div class="group flex item-center justify-between p-8 rounded-3xl 
                            bg-linear-to-r from-primary/15 via-orange-100 to-orange-300
                            border border-transparent transition-all duration-300 hover:shadow-lg hover:-translate-y-1 hover:border-primary/20">
                    <div class="flex item-start gap-6">
                        <div class="w-11 h-11 flex items-center justify-center rounded-full bg-white text-primary font-semibold shodow-sm"> 
                            1 
                        </div>
                        <div class="">
                            <h3 class="text-xl font-semibold text-gray-900">
                                Create Prompts
                            </h3>
                            <p class="text-sm mt-2 text-gray-500 max-w-md leading-relaxed">
                                Save your prompt once and build your personal prompt library
                            </p>
                        </div>
                    </div>
                    <div class="w-16 h-16 flex items-center justify-center rounded-2xl bg-white/70 backdrop-blur text-primary 
                                transition-all duration-300 group-hover:scale-110 group-hover:rotate-3">
                        <PlusIcon class="w-7 h-7"/>
                    </div>
                </div>

                <!-- step 2 -->
                <div class="group flex item-center justify-between p-8 rounded-3xl 
                            bg-linear-to-r from-primary/15 via-orange-200/70 to-orange-300
                            border border-transparent transition-all duration-300 hover:shadow-lg hover:-translate-y-1 hover:border-primary/20">
                    <div class="flex item-start gap-6">
                        <div class="w-11 h-11 flex items-center justify-center rounded-full bg-white text-primary font-semibold shodow-sm"> 
                            2 
                        </div>
                        <div class="">
                            <h3 class="text-xl font-semibold text-gray-900">
                                Choose Your AI
                            </h3>
                            <p class="text-sm mt-2 text-gray-500 max-w-md leading-relaxed">
                                Pick your favorite AI like ChatGPT, Gemini, or others.
                            </p>
                        </div>
                    </div>
                    <div class="w-16 h-16 flex items-center justify-center rounded-2xl bg-white/70 backdrop-blur text-primary 
                                transition-all duration-300 group-hover:scale-110 group-hover:rotate-3">
                        <CpuChipIcon class="w-7 h-7"/>
                    </div>
                </div>

                <!-- step 3 -->
                <div class="group flex item-center justify-between p-8 rounded-3xl 
                            bg-linear-to-r from-primary/15 via-orange-200 to-orange-300
                            border border-transparent transition-all duration-300 hover:shadow-lg hover:-translate-y-1 hover:border-primary/20">
                    <div class="flex item-start gap-6">
                        <div class="w-11 h-11 flex items-center justify-center rounded-full bg-white text-primary font-semibold shodow-sm"> 
                            3
                        </div>
                        <div class="">
                            <h3 class="text-xl font-semibold text-gray-900">
                                Direct to AI
                            </h3>
                            <p class="text-sm mt-2 text-gray-500 max-w-md leading-relaxed">
                                Jump instantly to your selected AI with your prompt ready.
                            </p>
                        </div>
                    </div>
                    <div class="w-16 h-16 flex items-center justify-center rounded-2xl bg-white/70 backdrop-blur text-primary 
                                transition-all duration-300 group-hover:scale-110 group-hover:rotate-3">
                        <ArrowTopRightOnSquareIcon class="w-7 h-7"/>
                    </div>
                </div>

                <!-- step 4 -->
                <div class="group flex item-center justify-between p-8 rounded-3xl 
                            bg-linear-to-r from-primary/30 via-orange-200 to-orange-300
                            border border-transparent transition-all duration-300 hover:shadow-lg hover:-translate-y-1 hover:border-primary/20">
                    <div class="flex item-start gap-6">
                        <div class="w-11 h-11 flex items-center justify-center rounded-full bg-white text-primary font-semibold shodow-sm"> 
                            4
                        </div>
                        <div class="">
                            <h3 class="text-xl font-semibold text-gray-900">
                                Paste and Use
                            </h3>
                            <p class="text-sm mt-2 text-gray-500 max-w-md leading-relaxed">
                                Paste into your AI and get results instantly
                            </p>
                        </div>
                    </div>
                    <div class="w-16 h-16 flex items-center justify-center rounded-2xl bg-white/70 backdrop-blur text-primary 
                                transition-all duration-300 group-hover:scale-110 group-hover:rotate-3">
                        <ClipboardDocumentIcon class="w-7 h-7"/>
                    </div>
                </div>

            </div>

        </div>

    </section>
</template>