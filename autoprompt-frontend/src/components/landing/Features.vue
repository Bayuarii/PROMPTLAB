<script setup lang="ts">
import {
    BookOpenIcon,
    BoltIcon,
    FolderIcon,
    RocketLaunchIcon,
    MagnifyingGlassIcon,
    StarIcon,
    LinkIcon,
    LightBulbIcon
} from '@heroicons/vue/24/outline'
</script>

<template>
    <section id="features" class="py-24 bg-white">
        <div class="max-7-xl mx-auto px-6 text-center">
            <!-- bagde -->
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary/10 text-primary text-sm font-medium mb-4 ">
                Our Features
            </div>
            <!-- title -->
            <div class="text-3xl md:text-4xl font-semibold text-gray-900 max-w-3xl mx-auto">
                Stop Rewriting Prompts. Start Working Faster.
            </div>
            <!-- sub -->
            <p class="mt-4 text-gray-500 max-w-2xl mx-auto">
                Save, organize, and instantly reuse your prompts.
                Focus on your work, not on typing the same thing over and over again.
            </p>

            <!-- grid -->
            <div class="mt-16 grid md:grid-cols-2 lg:grid-cols-4 gap-6 text-left">

                <!-- promptlab -->
                <div class="p-5 rounded-2xl border border-gray-200/80 transition-all duration-300 hover:shadow-lg hover:-translate-y-1 hover:border-gray-20">
                    <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-primary/10 text-primary mb-4">
                        <BookOpenIcon class="w-5 h-5" />
                    </div>
                    <h3 class="font-semibold text-gray-900">Prompt Library</h3>
                    <p class="text-sm text-gray-500 mt-2">
                        Store and manage all your prompts in one place.
                    </p>
                </div>

                <!-- Instant reuse -->
                <div class="p-5 rounded-2xl border border-gray-200/80 transition-all duration-300 hover:shadow-lg hover:-translate-y-1 hover:border-gray-20">
                    <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-orange-100 text-orange-500 mb-4">
                        <BoltIcon class="w-5 h-5" />
                    </div>
                    <h3 class="font-semibold text-gray-900 mt-2">Instant Reuse</h3>
                    <p class="text-sm text-gray-500 mt-2">
                        Use and saved prompts instantly without rewriting
                    </p>
                </div>

                <!-- Organization -->
                <div class="p-5 rounded-2xl border border-gray-200/80 transition-all duration-300 hover:shadow-lg hover:-translate-y-1 hover:border-gray-20">
                    <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-yellow-100 text-yellow-600 mb-4">
                        <FolderIcon class="w-5 h-5" />
                    </div>
                    <h3 class="font-semibold text-gray-900 mt-2"> Smart Organization </h3>
                    <p class="text-sm text-gray-500 mt-2">
                        Categorize and structure prompts for easy access.
                    </p>
                </div>

                <!-- Productivity -->
                <div class="p-5 rounded-2xl border border-gray-200/80 transition-all duration-300 hover:shadow-lg hover:-translate-y-1 hover:border-gray-20">
                    <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-red-100 text-red-500 mb-4">
                        <RocketLaunchIcon class="w-5 h-5" />
                    </div>
                    <h3 class="font-semibold text-gray-900 mt-2"> Boost Productivity </h3>
                    <p class="text-sm text-gray-500 mt-2">
                        Save time and focus on results instead of typing.
                    </p>
                </div>

                <!-- Search -->
                <div class="p-5 rounded-2xl border border-gray-200/80 transition-all duration-300 hover:shadow-lg hover:-translate-y-1 hover:border-gray-20">
                    <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-primary/10 text-primary mb-4">
                        <MagnifyingGlassIcon class="w-5 h-5" />
                    </div>
                    <h3 class="font-semibold text-gray-900 mt-2"> Quick Search </h3>
                    <p class="text-sm text-gray-500 mt-2">
                        Find your prompts instantly with powerful search.
                    </p>
                </div>

                <!-- Fav-->
                <div class="p-5 rounded-2xl border border-gray-200/80 transition-all duration-300 hover:shadow-lg hover:-translate-y-1 hover:border-gray-20">
                    <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-orange-100 text-orange-500 mb-4">
                        <StarIcon class="w-5 h-5" />
                    </div>
                    <h3 class="font-semibold text-gray-900 mt-2"> Favorites </h3>
                    <p class="text-sm text-gray-500 mt-2">
                        Mark your best prompts for quick acess anytime.
                    </p>
                </div>

                <!-- Direct  -->
                <div class="p-5 rounded-2xl border border-gray-200/80 transition-all duration-300 hover:shadow-lg hover:-translate-y-1 hover:border-gray-20">
                    <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-yellow-100 text-yellow-600 mb-4">
                        <LinkIcon class="w-5 h-5" />
                    </div>
                    <h3 class="font-semibold text-gray-900 mt-2"> Direct to AI </h3>
                    <p class="text-sm text-gray-500 mt-2">
                        Copy and use prompts instantly in your favorite AI tools.
                    </p>
                </div>

                <!-- workflow -->
                <div class="p-5 rounded-2xl border border-gray-200/80 transition-all duration-300 hover:shadow-lg hover:-translate-y-1 hover:border-gray-20 ">
                    <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-red-100 text-red-500 mb-4">
                        <LightBulbIcon class="w-5 h-5" />
                    </div>
                    <h3 class="font-semibold text-gray-900 mt-2"> Better Workflow </h3>
                    <p class="text-sm text-gray-500 mt-2">
                        Build a smarter and more efficient AI workflow.
                    </p>
                </div>

            </div>

        </div>

    </section>
</template>