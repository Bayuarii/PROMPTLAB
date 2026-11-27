<script setup lang = "ts">

import PublicNavbar from '@/components/layout/PublicNavbar.vue';
import HeroSection from '@/components/landing/HeroSection.vue';
import HowItWorks from '@/components/landing/HowItWorks.vue';
import Features from '@/components/landing/Features.vue';
import PublicFooter from '@/components/layout/PublicFooter.vue';
</script>

<template>
<div class="min-h-screen bg-white">
    <PublicNavbar/>
    <HeroSection />
    <Features />
    <HowItWorks />
    <PublicFooter />
</div>
</template>