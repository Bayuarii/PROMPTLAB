<script setup lang="ts">
import AppSidebar from './AppSidebar.vue';
import AppFooter from './AppFooter.vue';
</script>

<template>
    <div class="min-h-screen bg-slate-50">
        <AppSidebar/>

        <main class="ml-64 min-h-screen px-6 py-5">
            <div class="flex-1 px-8 pb-8">
                <router-view />
            </div>

            <footer class="px-8 py-4 text-sm text-gray-400 border-t border-border">  
                © 2026 PromptLab.  || Byu
            </footer>
        </main>

    </div>
</template>