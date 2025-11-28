<script setup>
    import { Link } from '@inertiajs/vue3';
    import { usePage } from '@inertiajs/vue3'
    import { Toaster } from 'vue-sonner'
    import 'vue-sonner/style.css'
</script>

<template>
    <main>
        <header class="bg-white border-b border-gray-200 p-6 shadow-md fixed top-0 right-0 left-0 z-10">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8 flex">
                <Link href="/" class="font-bold">
                    <img class="h-8" alt="nina care logo" :src="usePage().props.logo_url" />
                </Link>
            </div>
        </header>

        <div class="bg-nina-secondary pt-20">
            <Toaster richColors position="top-right" />

            <slot ></slot>
        </div>
    </main>
</template>
